<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingState;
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
        Booking::truncate();
        BookingStatus::truncate();

        for ($days = 0; $days >= 0; $days--) {
            $date = new Carbon();
            if ($days > 0) {
                $date = $date->subDays($days);
            }

            $this->createRecords($date->timezone('Asia/Karachi')->toDateString());
        }
    }

    public function createRecords($date)
    {
        $c = BookingState::SCHEDULED;

        (Booking::create($this->getBooking(1, $date, '01:00:00', '01:30:00', 30, $c, 'UNPAID', 1, 1)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(1, $date, '01:15:00', '01:30:00', 15, $c, 'UNPAID', 2, 2)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(1, $date, '01:35:00', '02:15:00', 40, $c, 'UNPAID', 1, 3)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        (Booking::create($this->getBooking(2, $date, '01:00:00', '01:30:00', 30, $c, 'UNPAID', 3, 2)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(2, $date, '01:45:00', '03:00:00', 15, $c, 'UNPAID', 3, 4)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        (Booking::create($this->getBooking(3, $date, '02:00:00', '02:45:00', 45, $c, 'UNPAID', 2, 3)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(3, $date, '02:45:00', '03:15:00', 30, $c, 'UNPAID', 3, 1)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(3, $date, '03:15:00', '04:00:00', 45, $c, 'UNPAID', 1, 5)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        (Booking::create($this->getBooking(4, $date, '04:00:00', '04:30:00', 30, $c, 'UNPAID', 1, 1)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(4, $date, '04:15:00', '04:45:00', 15, $c, 'UNPAID', 2, 2)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(4, $date, '04:30:00', '04:45:00', 40, $c, 'UNPAID', 3, 3)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        (Booking::create($this->getBooking(5, $date, '05:00:00', '05:30:00', 30, $c, 'UNPAID', 3, 1)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
    }

    private function getBooking(
        int $cid,
        string $adate,
        string $st,
        string $et,
        int $d,
        string $s,
        string $p,
        int $eid,
        int $sid
    ): array {
        $customer = Customer::find($cid);

        return [
            'customer_name' => $customer->name,
            'contact_number' => $customer->contact_number,
            'agenda_date' => $adate,
            'walked_in' => $cid % 2 === 1,
            'employee_preferred' => ($cid * 3) % 2 === 1,
            'start_time' => $st,
            'end_time' => $et,
            'reserved_duration' => $d,
            'current_state' => $s,
            'payment_status' => $p,
            'employee_id' => $eid,
            'service_id' => $sid,
            'customer_id' => $customer->id,
            'user_id' => 4,
            'client_id' => 1,
        ];
    }
}
