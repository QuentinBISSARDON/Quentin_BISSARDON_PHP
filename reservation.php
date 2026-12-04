<?php
session_start();
require 'config.php';
require_once 'calculs.php';
require 'films.php';

$erreurs  = [];
$nom      = '';
$filmId   = '';
$age      = '';
$places   = '';
$mercredi = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $filmId   = $_POST['film'] ?? '';
    $age      = trim($_POST['age'] ?? '');
    $places   = trim($_POST['places'] ?? '');
    $mercredi = isset($_POST['mercredi']);

    if (mb_strlen($nom) < 2) {
        $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
    }

    if (!isset($films[$filmId])) {
        $erreurs[] = "Veuillez choisir un film dans la liste.";
    }

    $ageInt = filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 120]]);
    if ($ageInt === false) {
        $erreurs[] = "L'âge doit être un nombre entier entre 0 et 120.";
    }

    $placesInt = filter_var($places, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 6]]);
    if ($placesInt === false) {
        $erreurs[] = "Le nombre de places doit être compris entre 1 et 6.";
    }

    if (!$erreurs) {
        $film = $films[$filmId];

        if ($ageInt < $film['age']) {
            $erreurs[] = "Réservation refusée : « {$film['titre']} » est interdit aux moins de {$film['age']} ans.";
        } else {
            try {
                $total = prixBillet($film['prix'], $ageInt, $mercredi) * $placesInt;
            } catch (RangeException $e) {
                $erreurs[] = "Réservation impossible : " . $e->getMessage();
            }
        }
    }

    if (!$erreurs) {
        $_SESSION['confirmation'] = [
            'nom'   => $nom,
            'film'  => $film['titre'],
            'total' => $total,
        ];
        header('Location: reservation.php');
        exit;
    }
}

$confirmation = $_SESSION['confirmation'] ?? null;
unset($_SESSION['confirmation']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservation - <?= NOM_SITE ?></title>
    <style>
        .erreur { color: #b00020; }
        .succes { color: #1b5e20; }
        label { display: block; margin: 8px 0; }
    </style>
</head>
<body>
    <h1>Réservation - <?= NOM_SITE ?></h1>

    <?php if ($confirmation): ?>
        <div class="succes">
            <p>Réservation confirmée !</p>
            <p>Nom : <?= htmlspecialchars($confirmation['nom']) ?></p>
            <p>Film : <?= htmlspecialchars($confirmation['film']) ?></p>
            <p>Total à payer : <?= number_format($confirmation['total'], 2, ',', ' ') ?> €</p>
        </div>
    <?php endif; ?>

    <?php if ($erreurs): ?>
        <ul class="erreur">
            <?php foreach ($erreurs as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="reservation.php">
        <label>Nom :
            <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>">
        </label>

        <label>Film :
            <select name="film">
                <option value="">-- Choisir --</option>
                <?php foreach ($films as $id => $f): ?>
                    <option value="<?= $id ?>" <?= (string)$id === (string)$filmId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f['titre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Âge :
            <input type="number" name="age" min="0" max="120" value="<?= htmlspecialchars($age) ?>">
        </label>

        <label>Nombre de places :
            <input type="number" name="places" min="1" max="6" value="<?= htmlspecialchars($places) ?>">
        </label>

        <label>
            <input type="checkbox" name="mercredi" <?= $mercredi ? 'checked' : '' ?>>
            Mercredi
        </label>

        <button type="submit">Réserver</button>
    </form>
</body>
</html>