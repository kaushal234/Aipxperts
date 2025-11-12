<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_customer_can_book_available_seat(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $user->assignRole('customer');

        $movie = Movie::first();
        $seat = $movie->seats()->available()->first();

        $response = $this->actingAs($user)->post(route('movies.bookings.store', $movie), [
            'seat_id' => $seat->id,
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '1234567890',
        ]);

        $response->assertRedirect(route('bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'seat_id' => $seat->id,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->assertTrue($seat->fresh()->is_reserved);

        Mail::assertSent(BookingConfirmed::class);
    }

    public function test_customer_can_cancel_booking_and_free_seat(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $user->assignRole('customer');

        $movie = Movie::first();
        $seat = $movie->seats()->available()->first();

        $this->actingAs($user)->post(route('movies.bookings.store', $movie), [
            'seat_id' => $seat->id,
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '1234567890',
        ]);

        $booking = Booking::first();

        $response = $this->actingAs($user)->delete(route('bookings.destroy', $booking));

        $response->assertRedirect(route('bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $this->assertFalse($seat->fresh()->is_reserved);
    }

    public function test_admin_can_view_and_cancel_customer_booking(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $user->assignRole('customer');

        $movie = Movie::first();
        $seat = $movie->seats()->available()->first();

        $this->actingAs($user)->post(route('movies.bookings.store', $movie), [
            'seat_id' => $seat->id,
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '1234567890',
        ]);

        $booking = Booking::first();
        $admin = User::where('email', 'admin@yopmail.com')->firstOrFail();

        $indexResponse = $this->actingAs($admin)->get(route('admin.dashboard'));

        $indexResponse
            ->assertOk()
            ->assertSee($booking->reference)
            ->assertSee($booking->seat->label());

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.bookings.destroy', $booking));

        $deleteResponse->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $this->assertFalse($seat->fresh()->is_reserved);
    }
}
