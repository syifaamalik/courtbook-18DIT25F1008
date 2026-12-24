<?php
/*
 * Full Name: [NURUL SYIFAA SYAZWANI BINTI ABD MALIK]
 * Student Reg. Number: [18DIT25F1008]
 * Class: [DIT4C]
 * Track & Group: [SOFTWARE & GROUP 2 (SW4_G2)]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */


namespace App\Booking;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        if (!isset($this->courts[$courtId])) {
            throw new \InvalidArgumentException(
                "Invalid court selected."
            );
        }

        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException(
                "Booking must be between 1 and 4 hours."
            );
        }

        $start = strtotime($startTime);

        if ($start === false) {
            throw new \InvalidArgumentException(
                "Invalid start time."
            );
        }

        $end = $start + ($hours * 3600);

        if ($start < strtotime('08:00') ||
            $end > strtotime('22:00')) {
            throw new \InvalidArgumentException(
                "Booking must be between 08:00 and 22:00."
            );
        }

        $court = $this->courts[$courtId];
        $totalFee = 0.0;

        for ($i = 0; $i < $hours; $i++) {

            $currentHour = (int) date(
                'H',
                $start + ($i * 3600)
            );

            if ($currentHour >= 17) {
                $totalFee += $court['peakRate'];
            } else {
                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}
