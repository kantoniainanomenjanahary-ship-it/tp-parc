
<?php

require_once "Vehicule.php";

class Parc
{
    private array $vehicules = [];

    // Q11 : Ajouter un véhicule
    public function ajouter(Vehicule $v): void
    {
        $this->vehicules[] = $v;
    }

    // Q12 : Afficher les véhicules
    public function afficher(): void
    {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr>";
        echo "<th>Description</th>";
        echo "<th>Prix par jour</th>";
        echo "</tr>";

        foreach ($this->vehicules as $v) {
            echo "<tr>";

            echo "<td>" .
                htmlspecialchars($v->decrire(), ENT_QUOTES, 'UTF-8')
                . "</td>";

            echo "<td>" .
                number_format($v->prixJour(), 0, ',', ' ')
                . " Ar</td>";

            echo "</tr>";
        }

        echo "</table>";
    }

    // Q13 : Trouver le véhicule le plus cher
    public function plusCher(): Vehicule
    {
        if (empty($this->vehicules)) {
            throw new Exception("Le parc est vide !");
        }

        $plusCher = $this->vehicules[0];

        foreach ($this->vehicules as $v) {
            if ($v->prixJour() > $plusCher->prixJour()) {
                $plusCher = $v;
            }
        }

        return $plusCher;
    }
}
