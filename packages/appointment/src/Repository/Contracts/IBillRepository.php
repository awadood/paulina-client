<?php
declare(strict_types=1);

namespace Paulina\Appointment\Repository\Contracts;

use App\Models\Appointment;
use App\Models\User;

/**
 * Class IBillRepository
 * @package Paulina\Appointment\Repository\Contracts
 * @author Abdul Wadood
 */
interface IBillRepository
{
    /**
     * @param int $clientId
     * @param \App\Models\Appointment $appointment
     * @param array $data
     */
    public function createBill(int $clientId, User $user, Appointment $appointment, array $data): void;
}
