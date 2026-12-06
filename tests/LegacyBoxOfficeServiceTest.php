<?php

namespace App\Tests\Service;

use App\Service\LegacyBoxOfficeService;
use PHPUnit\Framework\TestCase;

class LegacyBoxOfficeServiceTest extends TestCase
{
    private LegacyBoxOfficeService $service;

    protected function setUp(): void
    {
        $this->service = new LegacyBoxOfficeService();
    }

    public function testFormatBadgeDefaultsToStandardWhenTagIsMissing(): void
    {
        // film sans tag
        $entryWithoutTag = ['title' => "Anatomie d'une chute", 'tag' => null];
        $this->assertSame("[STANDARD] Anatomie d'une chute", $this->service->formatBadge($entryWithoutTag));

        // film avec tag
        $entryWithTag = ['title' => 'Inception', 'tag' => 'imax'];
        $this->assertSame('[IMAX] Inception', $this->service->formatBadge($entryWithTag));
    }

    public function testCalculateAverageRatingHandlesEmptyAndNullValues(): void
    {
        // renvoie 0 car pas de ratings
        $this->assertSame(0.0, $this->service->calculateAverageRating([]));

        // ignore le null et fais la moyenne
        $this->assertSame(4.5, $this->service->calculateAverageRating([5, null, 4]));
    }

    public function testCalculateTicketPriceAppliesCumulativeDiscounts(): void
    {
        // tarif sénior (age>65ans)
        $this->assertSame(9.0, $this->service->calculateTicketPrice(12, 65, false));

        // tarif jeune abonné (age<18ans et membre)
        $this->assertSame(7.2, $this->service->calculateTicketPrice(12, 17, true));
    }
}

