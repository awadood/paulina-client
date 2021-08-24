<?php
declare(strict_types=1);

namespace Paulina\Appointment\Repository\Contracts;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IAppointmentRepository
 * @package Paulina\Appointment\Repository\Contracts
 * @author Abdul Wadood
 */
interface IAppointmentRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listAppointments(int $clientId, string $date): Collection|static;

    /**
     * @param array $data
     * @return \App\Models\Appointment
     */
    public function create(array $data): Appointment;

    /**
     * It adds a new record for status changed.
     *
     * @param int $appointmentServiceId
     * @param string $status
     * @param string|null $notes
     * @param int $modifier
     */
    public function changeServiceStatus(int $appointmentServiceId, string $status, ?string $notes, int $modifier): void;

    /**
     * @param \App\Models\Appointment $appointment
     * @param array $data
     */
    public function update(Appointment $appointment, array $data): void;
}
