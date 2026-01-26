<?php

namespace App\Infrastructure;

use App\Domain\Booking;
use App\Domain\BookingRepository;

final class InMemoryBookingRepository implements BookingRepository
{
    private array $items = [];
    private int $autoIncrement = 0;

    public function nextId(): int
    {
        return ++$this->autoIncrement;
    }

    public function save(Booking $booking): void
    {
        $this->items[] = $booking;
    }

    /**
     * @inheritDoc
     */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * @inheritDoc
     */
    public function findByResource(string $resource): array
    {
        $bookings = [];

        foreach($this->items as $booking) {
            if($booking->resource() === $resource) {
                $bookings[] = $booking;
            }
        }

        return $bookings;
    }
}