<?php

namespace Tests\Booking;

use App\Application\BookingService;
use App\Infrastructure\InMemoryBookingRepository;
use PHPUnit\Framework\TestCase;

final class CreateBookingTest extends TestCase
{
    /**
     * Minimum happy case: creating a reservation returns an entity with the correct id and data.
     */
    public function test_it_creates_a_booking_with_id(): void
    {
        // Arrange: an in-memory repository (fake) and the domain service
        $inMemoryRepository = new InMemoryBookingRepository();
        $service = new BookingService($inMemoryRepository);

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
        $this->assertCount(1, $inMemoryRepository->all());
        $this->assertSame($booking->id(), $inMemoryRepository->all()[0]->id());
    }

    public function test_it_rejects_booking_when_end_is_not_after_start(): void
    {
        // Arrange: an in-memory repository (fake) and the domain service
        $inMemoryRepository = new InMemoryBookingRepository();
        $service = new BookingService($inMemoryRepository);

        $resource = 'Sala A';
        $customer = 'Marc';
        $start = new \DateTimeImmutable('2026-01-22 10:00:00');
        $end   = new \DateTimeImmutable('2026-01-22 10:00:00');

        // Asserts
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('End time must be after start time');

        // Act: trying to book
        $booking = $service->reserve($resource, $customer, $start, $end);

    }
}