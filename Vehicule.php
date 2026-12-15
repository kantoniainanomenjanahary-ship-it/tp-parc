
<?php

abstract class Vehicule
{
    private string $immatriculation;
    private string $marque;
    private string $modele;
    protected int $kilometrage;

    public function __construct(
        string $immatriculation,
        string $marque,
        string $modele,
        int $kilometrage
    ) {
        if ($kilometrage < 0) {
            throw new Exception("Kilométrage invalide !");
        }

        $this->immatriculation = $immatriculation;
        $this->marque = $marque;
        $this->modele = $modele;
        $this->kilometrage = $kilometrage;
    }

    // Getters
    public function getImmatriculation(): string
    {
        return $this->immatriculation;
    }

    public function getMarque(): string
    {
        return $this->marque;
    }

    public function getModele(): string
    {
        return $this->modele;
    }

    public function getKilometrage(): int
    {
        return $this->kilometrage;
    }

    // Pas de setImmatriculation()
    // L'immatriculation reste fixe après la création.

    public function ajouterKilometres(int $km): void
    {
        if ($km <= 0) {
            throw new Exception("Le nombre de kilomètres doit être positif !");
        }

        $this->kilometrage += $km;
    }

    public function decrire(): string
    {
        return $this->immatriculation . " - "
            . $this->marque . " " . $this->modele . " - "
            . number_format($this->kilometrage, 0, ',', ' ')
            . " km";
    }

    // Q6 : Méthode abstraite
    abstract public function prixJour(): float;

    // Q9 : Prix de location
    public function prixLocation(int $jours): float
    {
        if ($jours <= 0) {
            throw new Exception("Nombre de jours invalide !");
        }

        $prix = $this->prixJour() * $jours;

        if ($jours >= 7) {
            $prix *= 0.90;
        }

        return $prix;
    }
}
