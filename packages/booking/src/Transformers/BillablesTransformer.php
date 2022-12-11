<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use Illuminate\Database\Eloquent\Collection;
use League\Fractal\TransformerAbstract;

/**
 * Class BillablesTransformer
 * @package Paulina\Booking\Transformers
 * @author Abdul Wadood
 */
class BillablesTransformer extends TransformerAbstract
{
    /**
     * @param array $bookings
     * @return array
     */
    public function transform(Collection $bookings): array
    {
        $billables = [];
        foreach ($bookings as $booking) {
            $billables[] = [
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
                'employee_id' => $booking->employee_id,
                'service_id' => $booking->service_id,
                'service_name' => $booking->service->name,
                'income_source_code' => $booking->service->income_source_code,
                'retail_price' => $booking->service->retail_price,
                'new_price' => null,
                'final_price' => $booking->service->retail_price,
                'customer_id' => $booking->customer_id,
                'customer_name' => $booking->customer_name,
                'contact_number' => $booking->contact_number,
            ];
        }

        return $billables;
    }
}
