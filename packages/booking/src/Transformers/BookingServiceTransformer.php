<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use App\Models\BookingService;
use League\Fractal\TransformerAbstract;

/**
 * Class BookingServiceTransformer
 * @package Paulina\Booking\Transformers
 * @author Abdul Wadood
 */
class BookingServiceTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\BookingService $service
     * @return array
     */
    public function transform(BookingService $service): array
    {
        $transformedService = [
            'id' => $service->id,
            'agenda_date' => $service->agenda_date,
            'employee_preferred' => $service->employee_preferred,
            'start_time' => $service->start_time,
            'end_time' => $service->end_time,
            'duration_calculated' => $service->duration_calculated,
            'duration_reserved' => $service->duration_reserved,
            'payment_status' => $service->payment_status,
            'employee' => [
                'id' => $service->employee->id,
                'name' => $service->employee->calling_name,
            ],
            'service' => [
                'id' => $service->service->id,
                'name' => $service->service->name,
                'duration' => $service->service->duration,
            ],
            'booking_id' => $service->booking_id,
            'created_at' => $service->created_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
            'updated_at' => $service->updated_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
        ];

        foreach ($service->serviceStatuses as $status) {
            $transformedService['status'][] = [
                'id' => $status->id,
                'notes' => $status->notes,
                'status' => $status->status,
                'modifier' => [
                    'id' => $status->modifier->id,
                    'name' => $status->modifier->name,
                ],
                'created_at' => $status->created_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
                'updated_at' => $status->updated_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
            ];
        }

        return $transformedService;
    }
}
