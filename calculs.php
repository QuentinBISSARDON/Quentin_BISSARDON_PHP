<?php

$base = 3;

function prixBillet(float $prix, int $age, bool $mercredi, float $base = 3): float {
    if ($age < 14) {
        $prix = $prix / 2;
    } elseif ($age > 65) {
        $prix = $prix * (1 - 0.3);
    }

    if ($mercredi) {
        $prix = $prix - 1;
    }

    if ($prix < $base) {
        throw new RangeException("Le prix final ($prix €) est inférieur au minimum de $base €");
    }

    return $prix;
}