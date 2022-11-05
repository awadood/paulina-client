<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\BookingService;
use Paulina\Booking\Repository\BookingRepository;

/**
 * Class AgendaService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class AgendaService
{
    private BookingRepository $repository;

    public function __construct(BookingRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * It adds a new booking status of an booking service
     *
     * @param BookingService $bookingService
     * @param string $statusCode
     * @param string|null $notes
     * @param int $modifier
     */
    public function changeServiceStatus(BookingService $bookingService, string $statusCode, ?string $notes, int $modifier): void
    {
        $latestStatus = $bookingService->serviceStatuses()->orderBy('id', 'desc')->first();

        // do not insert a new record into BookingServiceStatus if the latest status code is same as given $statusCode
        if ($latestStatus->code !== $statusCode) {
            $this->repository->changeServiceStatus($bookingService->id, $statusCode, $notes, $modifier);
        }
    }
}
