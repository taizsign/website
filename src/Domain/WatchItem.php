<?php

declare(strict_types=1);

namespace App\Domain;

final class WatchItem
{
    public function __construct(
        public readonly string $kind,
        public readonly string $title,
        public readonly string $body,
        public readonly string $meta,
        public readonly ?string $url,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self($row['kind'], $row['title'], $row['body'], $row['meta'], $row['url']);
    }

    /**
     * Pour les événements, meta = « 2024 / MARS / AGENT ».
     *
     * @return array{year: string, month: string, tag: string}
     */
    public function eventParts(): array
    {
        $parts = array_map('trim', explode('/', $this->meta)) + ['', '', ''];

        return ['year' => $parts[0], 'month' => $parts[1], 'tag' => $parts[2]];
    }

    /** Date d'un événement en années décimales (milieu du mois), pour le placer sur la frise. */
    public function eventAt(): float
    {
        static $months = [
            'JANVIER' => 1, 'JANUARY' => 1, 'FÉVRIER' => 2, 'FEBRUARY' => 2, 'MARS' => 3, 'MARCH' => 3,
            'AVRIL' => 4, 'APRIL' => 4, 'MAI' => 5, 'MAY' => 5, 'JUIN' => 6, 'JUNE' => 6,
            'JUILLET' => 7, 'JULY' => 7, 'AOÛT' => 8, 'AUGUST' => 8, 'SEPTEMBRE' => 9, 'SEPTEMBER' => 9,
            'OCTOBRE' => 10, 'OCTOBER' => 10, 'NOVEMBRE' => 11, 'NOVEMBER' => 11, 'DÉCEMBRE' => 12, 'DECEMBER' => 12,
        ];
        $parts = $this->eventParts();

        return (int) $parts['year'] + (($months[mb_strtoupper($parts['month'])] ?? 1) - .5) / 12;
    }
}
