
<?php

require_once "Vehicule.php";

class Moto extends Vehicule
{
    private int $cylindree;

    // Constructeur
    public function __construct(
        string $immatriculation,
        string $marque,
        string $modele,
        int $kilometrage,
        int $cylindree
    ) {
        parent::__construct(
            $immatriculation,
            $marque,
            $modele,
            $kilometrage
        );

        $this->cylindree = $cylindree;
    }

    // Q8 : Prix par jour
    public function prixJour(): float
    {
        $prix = 25000;

        if ($this->cylindree > 250) {
            $prix += 15000;
        }

        return (float) $prix;
    }

    // Q10 : Redéfinition de decrire()
    public function decrire(): string
    {
        return parent::decrire()
            . " - " . $this->cylindree . " cm³";
    }
}
