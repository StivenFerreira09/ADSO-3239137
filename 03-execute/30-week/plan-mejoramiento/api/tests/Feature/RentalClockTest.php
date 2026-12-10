<?php

namespace Tests\Feature;

use App\Support\RentalClock;
use Carbon\CarbonImmutable;
use Tests\TestCase;

final class RentalClockTest extends TestCase
{
    public function test_rental_becomes_overdue_after_restoring_real_time(): void
    {
        config([
            'app.env' => 'testing',
            'rental.clock_offset_days' => -6
        ]);

        $headers = $this->headers();
        $customer = $this->customer();
        $costume = $this->costume();

        $rental = $this->postJson('/api/v1/rentals', [
            'customer_id' => $customer,
            'items' => [['costume_id' => $costume]],
        ], $headers)
            ->assertCreated()
            ->assertJsonPath('status', 'open')
            ->json();

        $this->assertSame(
            CarbonImmutable::parse($rental['rented_at'])
                ->addDays(4)->getTimestamp(),
            CarbonImmutable::parse($rental['items'][0]['due_at'])
                ->getTimestamp()
        );

        config(['rental.clock_offset_days' => 0]);

        $this->getJson(
            '/api/v1/rentals/' . $rental['id'],
            $headers
        )
            ->assertOk()
            ->assertJsonPath('status', 'overdue');

        $this->getJson('/api/v1/rentals/overdue', $headers)
            ->assertOk()
            ->assertJsonFragment([
                'rental_id' => $rental['id']
            ]);

        $this->postJson('/api/v1/rentals', [
            'customer_id' => $customer,
            'items' => [['costume_id' => $costume]],
        ], $headers)
            ->assertStatus(409)
            ->assertJsonPath('code', 'CUSTOMER_HAS_OVERDUE');
    }

    public function test_production_ignores_the_demo_clock_offset(): void
    {
        config([
            'app.env' => 'production',
            'rental.clock_offset_days' => -6
        ]);

        $before = CarbonImmutable::now('UTC')->getTimestamp();
        $actual = RentalClock::now()->getTimestamp();

        $this->assertGreaterThanOrEqual($before, $actual);

        $this->assertLessThanOrEqual(
            CarbonImmutable::now('UTC')->getTimestamp(),
            $actual
        );
    }
}
