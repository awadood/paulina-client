<?php
declare(strict_types=1);

namespace Paulina\Appointment\Repository\Contracts;

use App\Models\Appointment;
use App\Models\AppointmentService;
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
     * It updates the payment status of an appointment service
     *
     * @param AppointmentService $appointmentService
     * @param string $status
     * @param int $modifier
     */
    public function changePaymentStatus(AppointmentService $appointmentService, string $status, int $modifier): void;

    /**
     * It updates the appointment status of an appointment service
     *
     * @param int $appointmentServiceId
     * @param string $status
     * @param string|null $notes
     * @param int $modifier
     */
    public function changeServiceStatus(int $appointmentServiceId, string $status, ?string $notes, int $modifier): void;

    /**
     * It updates the employee preferences of an appointment service
     *
     * @param AppointmentService $appointmentService
     * @param int $employeeId
     * @param bool $preferred
     * @param int $modifier
     */
    public function changeSpecialist(
        AppointmentService $appointmentService,
        int $employeeId,
        bool $preferred,
        int $modifier
    ): void;

    /**
     * It updates the appointment time of an appointment service
     *
     * @param AppointmentService $appointmentService
     * @param string $start
     * @param string $end
     * @param int $modifier
     */
    public function changeTime(AppointmentService $appointmentService, string $start, string $end, int $modifier): void;

    /**
     * @param \App\Models\Appointment $appointment
     * @param array $data
     */
    public function update(Appointment $appointment, array $data): void;
}
