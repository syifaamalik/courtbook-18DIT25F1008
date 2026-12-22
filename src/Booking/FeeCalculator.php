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

use InvalidArgumentException;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        //Untuk validasi gelanggang
        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException("ID Gelanggang '$courtId' tidak wujud");
        }

        //Untuk validasi bilangan jam (1 hingga 4 jam)
        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException("Bilangan jam mestilah di antara 1 hingga 4 jam. ");
        }

        $startHour = (int)explode(':', $startTime)[0];
        $endHour = $startHour + $hours;

        //Untuk validasi masa tempahan (8 pagi hingga 10 malam)
        if ($startHour < 8 || $endHour > 22) {
            throw new InvalidArgumentException("Tempahan mestilah bermula dari 08:00 dan selesai sebelum 22:00.");
        }

        $court = $this->courts[$courtId];
        $totalFee = 0.0;

        //Kira yuran mengikut jam (waktu kemuncak : 17:00 ke atas)
        for ($hour = $startHour; $hour < $endHour; $hour++) {
            if ($hour >= 17 && $hour < 22) {
                $totalFee += (float) $court['peakRate'];
            } else {
                $totalFee += (float) $court['normalRate'];
            }
        }

        //Diskaun 10% untuk tempahan 3 jam ke atas
        if ($hours >= 3) {
            $totalFee *= 0.9; // Diskaun 10%
        }

        return round($totalFee, 2); // Untuk bundarkan kepada 2 tempat perpuluhan

    }
}