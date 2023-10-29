<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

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
     * @param array $data
     * @return array|null all the taxes if applied otherwise null.
     */
    public function verify(int $clientId, array $data): ?array
    {
        $taxes = $this->billRepository->findApplicableTaxRates($clientId);

        // do not proceed if there is no tax to apply
        if ($taxes->count() === 0) {
            return null;
        }

        // calculate taxable amount
        $discount = $data['discount'] ? $data['discount']['amount'] : 0;
        $promotion = $data['promotion'] ? $data['promotion']['total'] : 0;
        $taxable = $data['subtotal'] - $discount - $promotion;

        // calculate total tax
        $totalTax = 0;
        $calculations = [];
        foreach ($taxes as $tax) {
            $payable = round($tax->is_percentage ? $taxable * $tax->amount / 100 : $tax->amount, 2);
            $totalTax += $payable;
            $calculations[] = ['id' => $tax->id, 'code' => $tax->code, 'amount' => $payable];
        }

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
            'calculations' => $calculations,
            'models' => fractal($taxes, new TaxTransformer)->toArray(),
            'total' => $totalTax,
        ];
    }
}
