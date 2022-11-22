<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use App\Models\Booking;
use League\Fractal\TransformerAbstract;

/**
 * Class BookingTransformer
 * @package Paulina\Booking\Transformers
 * @author Abdul Wadood
 */
class BookingTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Booking $booking
     * @return array
     */
    public function transform(Booking $booking): array
    {
        $transformedBooking = [
            'id' => $booking->id,
            'tx_date' => $booking->tx_date,
            'voucher_number' => $booking->voucher_number,
            'agenda_date' => $booking->agenda_date,
            'walked_in' => $booking->walked_in,
            'employee_preferred' => $booking->employee_preferred,
            'start_time' => $booking->start_time,
            'end_time' => $booking->end_time,
            'reserved_duration' => $booking->reserved_duration,
            'current_state' => $booking->current_state,
            'payment_status' => $booking->payment_status,
            'employee_id' => $booking->employee->id,
            'employee_name' => $booking->employee->calling_name,
            'service_id' => $booking->service_id,
            'service_name' => $booking->service->name,
            'customer_id' => $booking->customer->id,
            'customer_name' => $booking->customer->name,
            'contact_number' => $booking->customer->contact_number,
            'conditions' => $booking->customer->conditions ?? "",
            'customer_notes' => $booking->customer->notes,
            'user_id' => $booking->user->id,
            'user_name' => $booking->user->name,
        ];

        // we do not need status history. current state is already included.
        return $transformedBooking;
    }
}
