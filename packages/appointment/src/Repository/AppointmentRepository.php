<?php
declare(strict_types=1);

namespace Paulina\Appointment\Repository;

use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\AppointmentServiceStatus;
use App\Models\AppointmentStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Paulina\Appointment\Repository\Contracts\IAppointmentRepository;

/**
 * Class AppointmentRepository
 * @package Paulina\Appointment\Repository
 * @author Abdul Wadood
 */
class AppointmentRepository implements IAppointmentRepository
{
    protected string $model = Appointment::class;

    /**
     * @inheritDoc
     */
    public function listAppointments(int $clientId, string $date): Collection|static
    {
        return AppointmentService::where('client_id', $clientId)
            ->where('agenda_date', $date)
            ->orderBy('id')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function create(array $data): Appointment
    {
        DB::beginTransaction();
        $appointment = Appointment::create($data);
        $appointment->services()->createMany($data['services']);
        foreach ($appointment->services as $service) {
            $service->serviceStatuses()->create([
                'status' => AppointmentStatus::SCHEDULED,
                'modified_by' => $data['user_id']
            ]);
        }
        DB::commit();

        return $appointment;
    }

    /**
     * @inheritDoc
     */
    public function changePaymentStatus(AppointmentService $appointmentService, string $status, int $modifier): void
    {
        $appointmentService->update(['payment_status' => $status]);
    }

    /**
     * @inheritDoc
     */
    public function changeServiceStatus(int $appointmentServiceId, string $status, ?string $notes, int $modifier): void
    {
        AppointmentServiceStatus::create([
            'appointment_service_id' => $appointmentServiceId,
            'status' => $status,
            'notes' => $notes,
            'modified_by' => $modifier,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function changeSpecialist(
        AppointmentService $appointmentService,
        int $employeeId,
        bool $preferred,
        int $modifier
    ): void {
        $appointmentService->update(['employee_id' => $employeeId, 'employee_preferred' => $preferred]);
    }

    /**
     * @inheritDoc
     */
    public function changeTime(AppointmentService $appointmentService, string $start, string $end, int $modifier): void
    {
        $appointmentService->update(['start_time' => $start, 'end_time' => $end]);
    }

    /**
     * @inheritDoc
     */
    public function update(Appointment $appointment, array $data): void
    {
        $appointment->update($data);
    }
}
