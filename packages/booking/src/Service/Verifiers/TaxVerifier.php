<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use App\Models\CoreConfig;
use Paulina\Booking\Exceptions\CalcMismatchException;
use Paulina\Booking\Repository\Contracts\IBillRepository;
use Paulina\Booking\Transformers\TaxTransformer;

/**
 * It ensures the taxes GST, VAT and other taxes are calculated correctly. The
 * other taxes must belong to the client.
 * @package Paulina\Booking\Service\Verifiers
 * @author Abdul Wadood
 */
class TaxVerifier
{
    private IBillRepository $billRepository;

    public function __construct(IBillRepository $billRepository)
    {
        $this->billRepository = $billRepository;
    }

    /**
     * It ensures the all the applicable taxes must be applied and the tax in
     * payload must match the calculated tax.
     *
     * @param int $clientId
     * @param array $coreCofig core configuration of the client
     * @param array $data
     * @return \Illuminate\Database\Eloquent\array|null all the taxes if applied otherwise null.
     */
    public function verify(int $clientId, array $coreConfig, array $data): ?array
    {
        $otherTaxes = $this->billRepository->findApplicableOtherTaxes($clientId);

        // do not proceed if there is no tax to apply
        if (!$coreConfig[CoreConfig::GST_RATE] && !$coreConfig[CoreConfig::GST_RATE] && !$otherTaxes->count()) {
            return null;
        }

        // calculate taxable amount
        $discount = $data['discount'] ? $data['discount']['amount'] : 0;
        $promotion = $data['promotion'] ? $data['promotion']['amount'] : 0;
        $taxable = $data['subtotal'] - $discount - $promotion;

        // calculate taxes
        $gst = round($taxable * $coreConfig[CoreConfig::GST_RATE] / 100, 2);
        $vat = round($taxable * $coreConfig[CoreConfig::VAT_RATE] / 100, 2);
        $otherTaxAmount = 0;
        $other = [];
        foreach ($otherTaxes as $tax) {
            $payable = round($tax->is_percentage ? $taxable * $tax->amount / 100 : $tax->amount, 2);
            $otherTaxAmount += $payable;
            $other[] = ['id' => $tax->id, 'amount' => $payable];
        }

        //total tax caculated
        $totalTax = round($gst + $vat + $otherTaxAmount, 2);

        if ($totalTax == 0) {
            return null;
        }

        if (!$data['tax'] || round($data['tax'], 2) != $totalTax) {
            $args = [
                'item' => 'tax',
                'payloadAmount' => $data['tax'],
                'systemAmount' => $totalTax,
            ];
            throw new CalcMismatchException(trans('system.bill.calc_mismatch', $args));
        }

        return [
            'gst' => ['rate' => $coreConfig[CoreConfig::GST_RATE], 'amount' => $gst],
            'vat' => ['rate' => $coreConfig[CoreConfig::VAT_RATE], 'amount' => $vat],
            'other' => $other,
            'models' => fractal($otherTaxes, new TaxTransformer)->toArray(),
            'total_tax' => $totalTax,
        ];
    }
}
