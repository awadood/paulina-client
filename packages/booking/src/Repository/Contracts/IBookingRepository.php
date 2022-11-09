<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository\Contracts;

use App\Models\Booking;
use App\Models\BookingService;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IBookingRepository
 * @package Paulina\Booking\Repository\Contracts
 * @author Abdul Wadood
 */
interface IBookingRepository
{
    /**
     * @param $id
     * @return \App\Models\Booking|null
     */
    public function findBooking($id): ?Booking;

    /**
     * @param $id
     * @return \App\Models\BookingService|null
     */
    public function findBookingService($id): ?BookingService;

    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listBookingServices(int $clientId, string $date): Collection|static;

    /**
     * @param array $data
     * @return \App\Models\Booking
     */
    public function createBooking(array $data): Booking;

    /**
     * @param array $data
     * @return \App\Models\BookingService
     */
    public function createBookingService(array $data): BookingService;

    /**
     * It updates the payment status of an booking service
     *
     * @param BookingService $bookingService
     * @param string $status
     * @param int $modifier
     */
    public function changePaymentStatus(BookingService $bookingService, string $status, int $modifier): void;

    /**
     * It adds a new the booking status of a booking service
     *
     * @param int $bookingServiceId
     * @param string $statusCode
     * @param string|null $notes
     * @param int $modifier
     */
    public function changeServiceStatus(int $bookingServiceId, string $statusCode, ?string $notes, int $modifier): void;

    /**
     * It updates the employee preferences of an booking service
     *
     * @param BookingService $bookingService
     * @param int $employeeId
     * @param bool $preferred
     * @param int $modifier
     */
    public function changeSpecialist(
        BookingService $bookingService,
        int $employeeId,
        bool $preferred,
        int $modifier
    ): void;

    /**
     * It updates the booking time of an booking service
     *
     * @param BookingService $bookingService
     * @param string $start
     * @param string $end
     * @param int $modifier
     */
    public function changeTime(BookingService $bookingService, string $start, string $end, int $modifier): void;

    /**
     * It updates some fields of booking, service, and customer.
     * 
     * @param array $data
     */
    public function update(BookingService $bookingService, array $data): void;

    /**
     * It updates time slot, duration, and employee.
     * 
     * @param array $data
     */
    public function updateTimeSlotAndEmployee(BookingService $bookingService, array $data): void;
}
