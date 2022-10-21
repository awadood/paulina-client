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
    private BookingServiceTransformer $bookingServiceTransformer;

    public function __construct()
    {
        $this->bookingServiceTransformer = new BookingServiceTransformer();
    }

    /**
     * @param \App\Models\Booking $booking
     * @return array
     */
    public function transform(Booking $booking): array
    {
        $transformedBooking = [
            'id' => $booking->id,
            'booking_date' => $booking->booking_date,
            'walked_in' => $booking->walked_in,
            'customer_name' => $booking->customer_name,
            'contact_number' => $booking->contact_number,
            'customer' => [
                'id' => $booking->customer->id,
                'name' => $booking->customer->name,
                'contact_number' => $booking->customer->contact_number,
            ],
            'user' => [
                'id' => $booking->user->id,
                'name' => $booking->user->name,
            ],
            'created_at' => $booking->created_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
            'updated_at' => $booking->updated_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s'),
        ];

        foreach ($booking->services as $service) {
            $transformedBooking['services'][] = $this->bookingServiceTransformer->transform($service);
        }

        return $transformedBooking;
    }
}
