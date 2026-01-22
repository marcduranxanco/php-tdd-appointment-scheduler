<?php

use PHPUnit\Framework\TestCase;

final class ScheduleAppointmentTest extends TestCase
{
    /** @test */
    public function it_schedules_an_appointment(): void
    {
        $repository = new InMemoryAppointmentRepository();
        $scheduler = new ScheduleAppointment($repository);

        $scheduler->schedule(
            '2026-02-01',
            '10:00',
            60
        );

        $appointments = $repository->all();

        $this->assertCount(1, $appointments);
    }
}
