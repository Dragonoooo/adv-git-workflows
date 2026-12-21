<?php
declare(strict_types=1);
namespace HTLW3R\WHP;

use DomainException;

/**
 * Stores all car bookings and checks for time conflicts.
 */
class BookingManager
{
    /** @var CarBooking[] List of saved bookings. */
    private array $bookings = [];

    /**
     * Save a new booking if the car is free at that time.
     *
     * @param CarBooking $booking Booking to save.
     *
     * @throws DomainException When the car is already booked at that time.
     */
    public function reserve(CarBooking $booking): void
    {
        foreach ($this->bookings as $existing) {
            if ($booking->overlaps($existing)) {
                throw new DomainException('Das Familienauto ist in diesem Zeitraum bereits reserviert.');
            }
        }
        $this->bookings[] = $booking;
    }

    /**
     * Get all saved bookings.
     *
     * @return CarBooking[] List of all bookings.
     */
    public function getBookings(): array { return $this->bookings; }
}
