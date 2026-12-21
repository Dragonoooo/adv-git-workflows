<?php
declare(strict_types=1);
namespace HTLW3R\WHP;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * One reservation for the family car.
 */
class CarBooking
{
    /**
     * Create a car booking and check the input values.
     *
     * @param PersonAbstract    $person      Person who books the car.
     * @param string            $destination Where the person is driving.
     * @param DateTimeImmutable $start       Start date and time.
     * @param DateTimeImmutable $end         End date and time.
     *
     * @throws InvalidArgumentException When the destination is empty or end is before/equal start.
     */
    public function __construct(
        private PersonAbstract $person,
        private string $destination,
        private DateTimeImmutable $start,
        private DateTimeImmutable $end
    ) {
        if (trim($destination) === '') {
            throw new InvalidArgumentException('Bitte ein Fahrtziel eingeben.');
        }
        if ($end <= $start) {
            throw new InvalidArgumentException('Das Ende muss nach dem Beginn liegen.');
        }
    }

    public function getPerson(): PersonAbstract { return $this->person; }
    public function getDestination(): string { return $this->destination; }
    public function getStart(): DateTimeImmutable { return $this->start; }
    public function getEnd(): DateTimeImmutable { return $this->end; }

    /**
     * Check if this booking overlaps with another booking.
     *
     * Adjacent bookings (e.g. 10:00-11:00 and 11:00-12:00) do not overlap.
     *
     * @param CarBooking $other Other booking to check against.
     *
     * @return bool True if they overlap, false if not.
     */
    public function overlaps(CarBooking $other): bool
    {
        return $this->start < $other->end && $other->start < $this->end;
    }
}
