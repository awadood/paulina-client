<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository;

use App\Models\Booking;
use App\Models\BookingState;
use App\Models\Customer;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Paulina\Booking\Repository\Contracts\IBookingRepository;

/**
 * Class BookingRepository
 * @package Paulina\Booking\Repository
 * @author Abdul Wadood
 */
class BookingRepository extends BaseRepository implements IBookingRepository
{
    /**
     * @inheritDoc
     */
    public function find($id): ?Booking
    {
        return Booking::find($id);
    }

    /**
     * @inheritDoc
     */
    public function listBookings(int $clientId, string $date): Collection|static
    {
        return Booking::with(['service', 'employee', 'customer'])
            ->where('client_id', $clientId)
            ->where('agenda_date', $date)
            ->orderBy('id')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function create(array $data): Booking
    {
        DB::beginTransaction();
        $booking = Booking::create($data);
        $booking->statuses()->create([
            'state_code' => BookingState::SCHEDULED,
            'modified_by' => $data['user_id']
        ]);
        DB::commit();

        return $booking;
    }

    /**
     * @inheritDoc
     */
    public function update(Booking $booking, array $data): void
    {
        DB::beginTransaction();
        if (Arr::has($data, 'conditions')) {
            Customer::where('id', $data['customer_id'])->update(['conditions' => $data['conditions']]);
        }
        $booking->update($data);
        DB::commit();
    }

    /**
     * @inheritDoc
     */
    public function updateBookingState(Booking $booking, array $data): void
    {
        DB::beginTransaction();

        $booking->update(['current_state' => $data['state_code']]);

        $booking->statuses()->create($data);

        DB::commit();
    }
}
