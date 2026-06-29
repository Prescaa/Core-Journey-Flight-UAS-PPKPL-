<?php

namespace Tests\Feature;

use App\Models\FlightSchedule;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeatSelectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seat_selection_page_is_accessible(): void
    {
        $flight = FlightSchedule::first();

        $response = $this->get(route('bookings.seats', [
            'flightSchedule' => $flight->id,
            'seat_class' => 'economy',
            'passenger_count' => 2,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Pilih Kursi Penerbangan');
    }

    public function test_create_booking_redirects_without_seats(): void
    {
        $flight = FlightSchedule::first();

        $response = $this->get(route('bookings.create', [
            'flightSchedule' => $flight->id,
            'seat_class' => 'economy',
            'passenger_count' => 2,
        ]));

        $response->assertStatus(302);
    }

    public function test_create_booking_accessible_with_valid_seats(): void
    {
        $flight = FlightSchedule::first();

        $response = $this->get(route('bookings.create', [
            'flightSchedule' => $flight->id,
            'seat_class' => 'economy',
            'passenger_count' => 2,
            'seats' => ['E1', 'E2'],
        ]));

        $response->assertStatus(200);
        $response->assertSee('Lengkapi Data Penumpang');
        $response->assertSee('Kursi: E1');
        $response->assertSee('Kursi: E2');
    }

    public function test_duplicate_seat_selection_fails_validation(): void
    {
        $flight = FlightSchedule::first();

        $response = $this->post(route('bookings.store', ['flightSchedule' => $flight->id]), [
            'seat_class' => 'economy',
            'passenger_count' => 2,
            'booking_email' => 'budi@example.com',
            'passenger_names' => ['Budi', 'Santi'],
            'passenger_niks' => ['1234567890123456', '1234567890123457'],
            'passenger_dobs' => ['1990-01-01', '1992-02-02'],
            'passenger_phones' => ['081234567890', '081234567891'],
            'passenger_seats' => ['E1', 'E1'],
        ]);

        $response->assertSessionHasErrors('passenger_seats.0');
        $response->assertSessionHasErrors('passenger_seats.1');
    }
}
