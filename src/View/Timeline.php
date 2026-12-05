<?php

declare(strict_types=1);

namespace App\View;

/**
 * Frise à l'échelle du temps : chaque événement est posé à sa date sur l'axe,
 * son étiquette monte sur la rangée la plus basse où elle ne chevauche rien
 * (ni une autre étiquette, ni le trait d'un autre événement).
 */
final class Timeline
{
    /**
     * @param list<array{at: float, width: float}> $events largeur d'étiquette en % de la frise, dans l'ordre chronologique
     * @return list<array{x: float, row: int, end: bool}> x en %, end : étiquette tournée vers la gauche (bord droit)
     */
    public static function place(array $events, float $from, float $to): array
    {
        // les positions d'abord, deux événements du même mois côte à côte plutôt que confondus
        $xs = [];
        foreach ($events as $i => $e) {
            $x = ($e['at'] - $from) / ($to - $from) * 100;
            $xs[$i] = $i > 0 && $x - $xs[$i - 1] < 1.2 ? $xs[$i - 1] + 1.2 : $x;
        }

        // puis les rangées. Une étiquette tournée vers la droite laisse son trait à gauche :
        // on pose ces étiquettes de droite à gauche, la plus récente au plus bas, et le trait
        // d'un événement plus ancien passe à côté des étiquettes posées sous lui. Au bord droit,
        // les étiquettes tournées vers la gauche se posent dans l'autre sens, pour la même raison.
        // tournée vers la gauche si elle dépasse le bord, ou si elle buterait sur une voisine déjà tournée
        $end = [];
        for ($i = count($events) - 1; $i >= 0; $i--) {
            $reach = $xs[$i] + $events[$i]['width'];
            $end[$i] = $reach > 100 || (isset($end[$i + 1]) && $end[$i + 1] && $reach > $xs[$i + 1]);
        }
        ksort($end);
        $order = array_merge(
            array_keys(array_filter($end)),
            array_reverse(array_keys(array_filter($end, static fn (bool $v): bool => !$v))),
        );

        $placed = [];
        foreach ($order as $i) {
            $x = $xs[$i];
            [$a, $b] = $end[$i] ? [$x - $events[$i]['width'], $x] : [$x, $x + $events[$i]['width']];

            $row = 0;
            while (!self::free($placed, $row, $x, $a, $b, $row < 8)) {
                $row++;
            }
            $placed[$i] = ['x' => round($x, 2), 'row' => $row, 'end' => $end[$i], 'a' => $a, 'b' => $b];
        }
        ksort($placed);

        return array_values(array_map(static fn (array $p): array => ['x' => $p['x'], 'row' => $p['row'], 'end' => $p['end']], $placed));
    }

    /** @param list<array{x: float, row: int, a: float, b: float}> $placed */
    private static function free(array $placed, int $row, float $x, float $a, float $b, bool $strict): bool
    {
        foreach ($placed as $p) {
            $overlaps = $a < $p['b'] + 1.5 && $p['a'] < $b + 1.5;
            if ($p['row'] === $row && $overlaps) {
                return false;
            }
            if (!$strict) {
                continue; // au-delà de 8 rangées, on accepte qu'un trait croise une étiquette
            }
            // mon trait traverse une étiquette plus basse, ou mon étiquette coupe un trait plus haut
            if ($p['row'] < $row && $x >= $p['a'] - .5 && $x <= $p['b'] + .5) {
                return false;
            }
            if ($p['row'] > $row && $p['x'] >= $a - .5 && $p['x'] <= $b + .5) {
                return false;
            }
        }

        return true;
    }
}
