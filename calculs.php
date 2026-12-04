<?php
include 'films.php';
$base = 3;


function prixBillet(float $base, int $age, bool $mercredi):float {
    if ($age < 14) {
        $reduction = $prix / 2;
    } else if ($age > 65) {
        $reduction = $prix * (1 - 0.3);
    } 
    
    if ($mercredi === true) {
        $prix = $prix - 1;
    }
    
    if ($prix < $base) {
        throw new RangeException("Le prix ($prix €) est inférieur au prix minimum de " . $base . " €");

    }

    return $prix;


}