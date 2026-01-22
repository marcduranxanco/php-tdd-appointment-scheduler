<?php

namespace Tests\Booking;

use PHPUnit\Framework\TestCase;

final class CreateBookingTest extends TestCase
{
    /**
     * Minimum happy case: creating a reservation returns an entity with the correct id and data.
     */
    public function test_it_creates_a_booking_with_id(): void
    {
        // Arrange: an in-memory repository (fake) and the domain service
        $repo = new InMemoryBookingRepository();
        $service = new BookingService($repo);

        $resource = 'Sala A';
        $customer = 'Marc';
        $start = new \DateTimeImmutable('2026-01-22 10:00:00');
        $end   = new \DateTimeImmutable('2026-01-22 11:00:00');

        // Act: trying to book
        $booking = $service->reserve($resource, $customer, $start, $end);

        // Asserts
        $this->assertNotNull($booking->id(), 'La reserva debe tener un id asignado');
        $this->assertSame($resource, $booking->resource());
        $this->assertSame($customer, $booking->customer());
        $this->assertEquals($start, $booking->start());
        $this->assertEquals($end, $booking->end());

        // Repo tests
        $this->assertCount(1, $repo->all());
        $this->assertSame($booking->id(), $repo->all()[0]->id());
    }
}

/**
 * --- Test Doubles (in-memory fake) ---
 * Using YAGNI, we declare here the classes we want to exist in production.
 * In the next step, we'll move these definitions to src/ with minimal code
 * to then move to GREEN and finally REFACTOR.
 */

interface BookingRepository
{
    public function nextId(): int;
    public function save(Booking $booking): void;

    /** @return Booking[] */
    public function all(): array;
}

final class InMemoryBookingRepository implements BookingRepository
{
    /** @var Booking[] */
    private array $items = [];
    private int $autoIncrement = 0;

    public function nextId(): int
    {
        $this->autoIncrement++;
        return $this->autoIncrement;
    }

    public function save(Booking $booking): void
    {
        $this->items[] = $booking;
    }

    public function all(): array
    {
        return $this->items;
    }
}

final class BookingService
{
    public function __construct(private BookingRepository $repo)
    {
    }

    public function reserve(string $resource, string $customer, \DateTimeImmutable $start, \DateTimeImmutable $end): Booking
    {
        throw new \RuntimeException('Not implemented');
    }
}

// Minimal entity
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
