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
     * @param \App\Models\BookingService $bookingService
     * @return array
     */
    public function transform(BookingService $bookingService): array
    {
        $transformedService = [
            'id' => $bookingService->id,
            'agenda_date' => $bookingService->agenda_date,
            'employee_preferred' => $bookingService->employee_preferred,
            'start_time' => $bookingService->start_time,
            'end_time' => $bookingService->end_time,
            'reserved_duration' => $bookingService->reserved_duration,
            'payment_status' => $bookingService->payment_status,
            'employee_id' => $bookingService->employee->id,
            'employee_name' => $bookingService->employee->calling_name,
            'service_id' => $bookingService->service_id,
            'service_name' => $bookingService->service->service_name,
            'created_at' => $bookingService->created_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'), // fetch user TZ
            'updated_at' => $bookingService->updated_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),

            'booking_id' => $bookingService->booking_id,
            'walked_in' => $bookingService->booking->walked_in,
            'customer_id' => $bookingService->booking->customer->id,
            'customer_name' => $bookingService->booking->customer->name,
            'customer_contact_number' => $bookingService->booking->customer->contact_number,
        ];

        foreach ($bookingService->serviceStatuses as $status) {
            $transformedService['status'][] = [
                'id' => $status->id,
                'notes' => $status->notes,
                'status' => $status->code,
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
