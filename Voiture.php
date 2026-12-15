
<?php

require_once "Vehicule.php";

class Voiture extends Vehicule
{
    private int $places;

    // Q7 : Constructeur
    public function __construct(
        string $immatriculation,
        string $marque,
        string $modele,
        int $kilometrage,
        int $places
    ) {
        parent::__construct(
            $immatriculation,
            $marque,
            $modele,
            $kilometrage
        );

        $this->places = $places;
    }

    // Prix par jour
    public function prixJour(): float
    {
        $prix = 80000;

        if ($this->places > 5) {
            $prix += 10000;
        }

        return (float) $prix;
    }

    // Q10 : Redéfinition de decrire()
    public function decrire(): string
    {
        return parent::decrire()
            . " - " . $this->places . " places";
    }
}
