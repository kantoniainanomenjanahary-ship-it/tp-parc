
<?php

require_once "Vehicule.php";
require_once "Voiture.php";
require_once "Moto.php";
require_once "Parc.php";

// Création des véhicules

$yaris = new Voiture(
    "1234 TBA",
    "Toyota",
    "Yaris",
    30000,
    5
);

$h1 = new Voiture(
    "5678 TBB",
    "Hyundai",
    "H1",
    85000,
    9
);

$yamaha = new Moto(
    "9012 TBC",
    "Yamaha",
    "YBR",
    12000,
    125
);

$honda = new Moto(
    "3456 TBD",
    "Honda",
    "CB",
    8000,
    600
);

// Création du parc

$parc = new Parc();

$parc->ajouter($yaris);
$parc->ajouter($h1);
$parc->ajouter($yamaha);
$parc->ajouter($honda);

// Affichage HTML

echo "<h2>Gestion du parc des véhicules</h2>";

$parc->afficher();

// Q14 : Prix de location

echo "<h3>Résultats Attendu:</h3>";

// Yaris pour 3 jours
echo "Prix Yaris (3 jours) : ";
echo number_format($yaris->prixLocation(3), 0, ',', ' ');
echo " Ar<br>";

// Honda pour 8 jours
echo "Prix Honda (8 jours) : ";
echo number_format($honda->prixLocation(8), 0, ',', ' ');
echo " Ar<br>";

// H1 pour 7 jours
echo "Prix H1 (7 jours) : ";
echo number_format($h1->prixLocation(7), 0, ',', ' ');
echo " Ar<br>";

// Véhicule le plus cher
$vehicule = $parc->plusCher();

echo "Véhicule le plus cher par jour : ";
echo htmlspecialchars($vehicule->getMarque() . " " .
    $vehicule->getModele(), ENT_QUOTES, 'UTF-8');

echo " (";
echo number_format($vehicule->prixJour(), 0, ',', ' ');
echo " Ar)<br>";

// Ajouter 450 km à la Yaris

$yaris->ajouterKilometres(450);

echo "Kilométrage Yaris après trajet : ";
echo number_format($yaris->getKilometrage(), 0, ',', ' ');
echo " km<br>";

// Tentative invalide : -100 km à la Yamaha

echo "Ajout de -100 km à la Yamaha : ";

try {
    $yamaha->ajouterKilometres(-100);
} catch (Exception $e) {
    echo "Erreur : " . htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>
