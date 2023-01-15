<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use App\Models\Tax;
use Illuminate\Database\Eloquent\Collection;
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
     * @param float $gst
     * @param float $vat
     * @param array $otherTaxesToApply
     * @return \Illuminate\Database\Eloquent\Collection<Tax>|null the other
     * taxes if applied otherwise null.
     */
    public function verify(float $gst, float $vat, array $otherTaxesToApply): ?Collection
    {
        return null;
    }
}
