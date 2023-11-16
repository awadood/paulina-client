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
        BookingStatus::truncate();
        Booking::truncate();
        $days = 25;
        $date = (new Carbon())->subDays(2);
        for ($i = 0; $i < $days; $i++) {
            $this->createRecords($date->timezone('Asia/Karachi')->toDateString());
            $date = $date->addDay();
        }
    }

    public function createRecords($date)
    {
        $c = BookingState::SCHEDULED;

        // (Booking::create($this->getBooking(1, $date, '01:00:00', '01:30:00', 30, $c, 'UNPAID', 1, 1)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        // (Booking::create($this->getBooking(1, $date, '01:15:00', '01:30:00', 15, $c, 'UNPAID', 2, 2)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        // (Booking::create($this->getBooking(1, $date, '01:35:00', '02:15:00', 40, $c, 'UNPAID', 1, 3)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        // (Booking::create($this->getBooking(2, $date, '01:00:00', '01:30:00', 30, $c, 'UNPAID', 3, 2)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        // (Booking::create($this->getBooking(2, $date, '01:45:00', '03:00:00', 15, $c, 'UNPAID', 3, 4)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        // (Booking::create($this->getBooking(3, $date, '02:00:00', '02:45:00', 45, $c, 'UNPAID', 2, 3)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        // (Booking::create($this->getBooking(3, $date, '03:00:00', '03:15:00', 30, $c, 'UNPAID', 3, 1)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        // (Booking::create($this->getBooking(3, $date, '03:15:00', '04:00:00', 45, $c, 'UNPAID', 1, 5)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        // (Booking::create($this->getBooking(4, $date, '04:00:00', '04:30:00', 30, $c, 'UNPAID', 1, 1)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        // (Booking::create($this->getBooking(4, $date, '04:15:00', '04:45:00', 15, $c, 'UNPAID', 2, 2)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        // (Booking::create($this->getBooking(4, $date, '04:30:00', '04:45:00', 40, $c, 'UNPAID', 3, 3)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        // (Booking::create($this->getBooking(5, $date, '05:00:00', '05:30:00', 30, $c, 'UNPAID', 3, 1)))
        //     ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        //50% off billiage
        (Booking::create($this->getBooking(1, $date, '06:00:00', '06:30:00', 30, $c, 'UNPAID', 3, 58)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(1, $date, '06:30:00', '07:15:00', 45, $c, 'UNPAID', 3, 35)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        //free hair cut & blowdry with hair color
        (Booking::create($this->getBooking(6, $date, '06:00:00', '07:30:00', 90, $c, 'UNPAID', 1, 112)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(6, $date, '07:30:00', '08:00:00', 30, $c, 'UNPAID', 1, 135)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(6, $date, '08:00:00', '08:45:00', 45, $c, 'UNPAID', 1, 70)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        //20% off services and 5% off products for general customers
        (Booking::create($this->getBooking(11, $date, '06:00:00', '07:30:00', 90, $c, 'UNPAID', 2, 45)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(11, $date, '07:30:00', '08:00:00', 30, $c, 'UNPAID', 2, 95)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        //12 off mani pedi
        (Booking::create($this->getBooking(4, $date, '07:30:00', '08:00:00', 30, $c, 'UNPAID', 3, 255)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(4, $date, '08:00:00', '08:30:00', 30, $c, 'UNPAID', 3, 165)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);
        (Booking::create($this->getBooking(4, $date, '08:00:00', '08:30:00', 30, $c, 'UNPAID', 2, 205)))
            ->statuses()->createMany([['state_code' => BookingState::SCHEDULED, 'modified_by' => 4]]);

        // no promotion available for this
        (Booking::create($this->getBooking(5, $date, '08:30:00', '09:00:00', 30, $c, 'UNPAID', 2, 90)))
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
