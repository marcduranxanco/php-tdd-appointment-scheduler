<?php

namespace App\Application;

use App\Domain\Booking;
use App\Domain\BookingRepository;

final class BookingService
{
    public function __construct(private BookingRepository $bookingRepository)
    {
    }

    public function reserve(
        string $resource,
        string $customer,
        \DateTimeImmutable $start,
        \DateTimeImmutable $end
    ): Booking
    {
        $id = $this->bookingRepository->nextId();

        if(!$this->areDatesValid($start, $end)){
            throw new \InvalidArgumentException('End time must be after start time');
        };

        $booking = new Booking($id, $resource, $customer, $start, $end);

        $this->bookingRepository->save($booking);

        return $booking;
    }

    private function areDatesValid(\DateTimeImmutable $start, \DateTimeImmutable $end): bool
    {
        return $start < $end;
    }

}