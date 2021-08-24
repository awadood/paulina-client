<?php
declare(strict_types=1);

namespace Paulina\Appointment\Transformers;

use App\Models\Appointment;
use League\Fractal\TransformerAbstract;

/**
 * Class AppointmentTransformer
 * @package Paulina\Appointment\Transformers
 * @author Abdul Wadood
 */
class AppointmentTransformer extends TransformerAbstract
{
    private AppointmentServiceTransformer $appointmentServiceTransformer;

    public function __construct()
    {
        $this->appointmentServiceTransformer = new AppointmentServiceTransformer();
    }

    /**
     * @param \App\Models\Appointment $appointment
     * @return array
     */
    public function transform(Appointment $appointment): array
    {
        $transformedAppointment = [
            'id' => $appointment->id,
            'appointment_date' => $appointment->appointment_date,
            'walked_in' => $appointment->walked_in,
            'customer_name' => $appointment->customer_name,
            'contact_number' => $appointment->contact_number,
            'customer' => [
                'id' => $appointment->customer->id,
                'name' => $appointment->customer->name,
                'contact_number' => $appointment->customer->contact_number,
            ],
            'user' => [
                'id' => $appointment->user->id,
                'name' => $appointment->user->name,
            ],
            'created_at' => $appointment->created_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
            'updated_at' => $appointment->updated_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
        ];

        foreach ($appointment->services as $service) {
            $transformedAppointment['services'][] = $this->appointmentServiceTransformer->transform($service);
        }

        return $transformedAppointment;
    }
}
