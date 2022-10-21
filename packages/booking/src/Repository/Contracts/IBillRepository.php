<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository\Contracts;

use App\Models\Booking;
use App\Models\User;

/**
 * Class IBillRepository
 * @package Paulina\Booking\Repository\Contracts
 * @author Abdul Wadood
 */
interface IBillRepository
{
    /**
     * @param int $clientId
     * @param \App\Models\Booking $booking
     * @param array $data
     */
    public function createBill(int $clientId, User $user, Booking $booking, array $data): void;
}
