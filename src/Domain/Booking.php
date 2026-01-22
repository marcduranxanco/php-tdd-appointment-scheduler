<?php

namespace App\Domain;

final class Booking
{
    public function __construct(
        private int $id,
        private string $resource,
        private string $customer,
        private \DateTimeImmutable $start,
        private \DateTimeImmutable $end
    ) {}

    public function id(): int { return $this->id; }
    public function resource(): string { return $this->resource; }
    public function customer(): string { return $this->customer; }
    public function start(): \DateTimeImmutable { return $this->start; }
    public function end(): \DateTimeImmutable { return $this->end; }
}