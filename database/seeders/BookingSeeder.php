<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingService;
use App\Models\BookingServiceStatus;
use App\Models\BookingStatus;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BookingServiceStatus::truncate();
        BookingService::truncate();
        Booking::truncate();

        for ($days = 0; $days >= 0; $days--) {
            $date = new Carbon();
            if ($days > 0) {
                $date = $date->subDays($days);
            }

            $this->createRecords($date->toDateString());
        }
    }

    public function createRecords($date)
    {
        $booking1 = Booking::create($this->getBooking($date, 1));
        $booking2 = Booking::create($this->getBooking($date, 2));
        $booking3 = Booking::create($this->getBooking($date, 3));
        $booking4 = Booking::create($this->getBooking($date, 4));
        $booking5 = Booking::create($this->getBooking($date, 5));

        (BookingService::create($this->getBookingService($date, $booking1->id, '01:00:00', '01:30:00', 30, 'UNPAID', 1, 1)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
        (BookingService::create($this->getBookingService($date, $booking1->id, '01:15:00', '01:30:00', 15, 'UNPAID', 2, 2)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
        (BookingService::create($this->getBookingService($date, $booking1->id, '01:35:00', '02:15:00', 40, 'UNPAID', 1, 3)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);

        (BookingService::create($this->getBookingService($date, $booking2->id, '01:00:00', '01:30:00', 30, 'UNPAID', 3, 2)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
        (BookingService::create($this->getBookingService($date, $booking2->id, '01:45:00', '03:00:00', 15, 'UNPAID', 3, 4)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);

        (BookingService::create($this->getBookingService($date, $booking3->id, '02:00:00', '02:45:00', 45, 'UNPAID', 2, 3)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
        (BookingService::create($this->getBookingService($date, $booking3->id, '02:45:00', '03:15:00', 30, 'UNPAID', 3, 1)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
        (BookingService::create($this->getBookingService($date, $booking3->id, '03:15:00', '04:00:00', 45, 'UNPAID', 1, 5)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);

        (BookingService::create($this->getBookingService($date, $booking4->id, '04:00:00', '04:30:00', 30, 'UNPAID', 1, 1)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
        (BookingService::create($this->getBookingService($date, $booking4->id, '04:15:00', '04:45:00', 15, 'UNPAID', 2, 2)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
        (BookingService::create($this->getBookingService($date, $booking4->id, '04:30:00', '04:45:00', 40, 'UNPAID', 3, 3)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);

        (BookingService::create($this->getBookingService($date, $booking5->id, '05:00:00', '05:30:00', 30, 'UNPAID', 3, 1)))->serviceStatuses()->createMany([['code' => BookingStatus::SCHEDULED, 'modified_by' => 4]]);
    }

    private function getBooking(string $date, int $id): array
    {
        $customer = Customer::find($id);
        return [
            'billing_date' => $date,
            'walked_in' => $id % 2 === 1,
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'contact_number' => $customer->contact_number,
            'user_id' => 4,
            'client_id' => 1,
        ];
    }

    private function getBookingService(string $date, int $bookingId, string $st, string $et, int $d, string $p, int $eid, int $sid): array
    {
        return [
            'agenda_date' => $date,
            'employee_preferred' => $bookingId % 2 === 1,
            'start_time' => $st,
            'end_time' => $et,
            'reserved_duration' => $d,
            'payment_status' => $p,
            'employee_id' => $eid,
            'booking_id' => $bookingId,
            'service_id' => $sid,
            'client_id' => 1,
        ];
    }
}
