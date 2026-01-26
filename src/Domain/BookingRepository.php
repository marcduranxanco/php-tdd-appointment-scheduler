<?php

namespace App\Domain;

interface BookingRepository
{
    public function nextId(): int;
    public function save(Booking $booking): void;
    /** @return Booking[] */
    public function all(): array;
    /** @return Booking[] */
    public function findByResource(string $resource): array;
}