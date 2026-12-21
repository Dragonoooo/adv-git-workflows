<?php
declare(strict_types=1);
namespace HTLW3R\WHP\Tests;

use DateTimeImmutable;
use DomainException;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use HTLW3R\WHP\FamilyMember;
use HTLW3R\WHP\CarBooking;
use HTLW3R\WHP\BookingManager;

final class BookingManagerTest extends TestCase
{
    private function booking(string $start, string $end, int $person = 1, string $destination = 'Schule'): CarBooking
    {
        return new CarBooking(
            new FamilyMember($person, 'Person ' . $person),
            $destination,
            new DateTimeImmutable('2026-10-20 ' . $start),
            new DateTimeImmutable('2026-10-20 ' . $end)
        );
    }

    #[DataProvider('periods')]
    public function testOverlapRules(string $start, string $end, bool $expected): void
    {
        $first = $this->booking('10:00', '11:00');
        $second = $this->booking($start, $end, 2);
        self::assertSame($expected, $first->overlaps($second));
    }

    public static function periods(): array
    {
        return [
            'partial overlap' => ['10:30', '11:30', true],
            'identical' => ['10:00', '11:00', true],
            'contained' => ['10:15', '10:45', true],
            'contains existing' => ['09:00', '12:00', true],
            'adjacent after' => ['11:00', '12:00', false],
            'adjacent before' => ['09:00', '10:00', false],
            'separate' => ['12:00', '13:00', false],
        ];
    }

    public function testStoresAFreeBooking(): void
    {
        $manager = new BookingManager();
        $booking = $this->booking('10:00', '11:00');
        $manager->reserve($booking);
        self::assertSame([$booking], $manager->getBookings());
    }

    public function testAdjacentBookingsAreStored(): void
    {
        $manager = new BookingManager();
        $manager->reserve($this->booking('10:00', '11:00'));
        $manager->reserve($this->booking('11:00', '12:00', 2));
        self::assertCount(2, $manager->getBookings());
    }

    public function testOverlappingBookingIsRejected(): void
    {
        $manager = new BookingManager();
        $manager->reserve($this->booking('10:00', '11:00', 1, 'Schule'));
        $this->expectException(DomainException::class);
        $manager->reserve($this->booking('10:30', '11:30', 2, 'Arzt'));
    }

    public function testEndBeforeStartIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->booking('10:00', '09:00');
    }

    public function testEmptyDestinationIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->booking('10:00', '11:00', 1, '   ');
    }
}
