<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use App\Models\CoreConfig;
use App\Models\Tax;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Booking\Exceptions\CalcMismatchException;
use Paulina\Booking\Repository\Contracts\IBillRepository;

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

        // calculate and sum the tax amounts
        $gst = $vat = $other = 0;

        $gst =
            $total = $gst + $vat + $other;

        if (round($taxToApply, 2) != round($total, 2)) {
            $args = [
                'item' => 'discount',
                'payloadAmount' => round($taxToApply, 2),
                'systemAmount' => round($total, 2)
            ];
            throw new CalcMismatchException(trans('system.bill.calc_mismatch', $args));
        }

        $taxes = $this->getTaxArrayStructure();
        // update $taxes

        return $taxes;
    }

    private function getTaxArrayStructure(): array
    {
        return [
            'gst' => ['rate' => null, 'amount' => null],
            'vat' => ['rate' => null, 'amount' => null],
            'other' => [],  // each object inside must contain id and amount keys only
            'models' => [], // transformed other taxes
            'total_tax' => null,    //sum of all tax amounts
        ];
    }
}
