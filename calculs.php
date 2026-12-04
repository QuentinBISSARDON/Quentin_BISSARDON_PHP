<?php
include 'films.php';


function prixBillet(float $base, int $age, bool $mercredi):float {
    if ($age < 14) {
        $reduction = $prix / 2;
    } else if ($age > 65) {
        $reduction = $prix * (1 - 0.3);
    }

}