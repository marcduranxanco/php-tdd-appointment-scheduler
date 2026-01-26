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

        if($this->isResourceAllocated($resource, $start, $end)){
            throw new \InvalidArgumentException('Overlapping booking for resource: ' . $resource);
        };

        $booking = new Booking($id, $resource, $customer, $start, $end);

        $this->bookingRepository->save($booking);

        return $booking;
    }

    private function areDatesValid(\DateTimeImmutable $start, \DateTimeImmutable $end): bool
    {
        return $start < $end;
    }

    private function isResourceAllocated(string $resource, \DateTimeImmutable $start, \DateTimeImmutable $end): bool
    {
        $bookings = $this->bookingRepository->all();

        foreach($bookings as $booking){
            if($booking->resource() !== $resource){
                continue;
            }

            if($start < $booking->end() && $end > $booking->start()){
                return true;
            }
        }

        return false;
    }

}