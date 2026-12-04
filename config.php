<?php
include 'films.php';
include 'calculs.php';
include 'nav.php';


function formatDuree(int $minutes): string {
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    return "$h h $m min";
}
usort($films, function ($a, $b) {
    return $b['duree'] <=> $a['duree'];
});




const NOM_SITE = 'Le Rex';

?>
