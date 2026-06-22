<?php
require_once __DIR__ . '/Strate.php';

// Repas.php - un produit de la carte

class Repas extends Strate
{
    public const TABLE = 'repas';

    public string $designation = '';
    public string $famille = '';
    public float  $montant = 0.0;
    public ?string $photo = null;
    public int    $dispo = 1;

    public function valider(): int
    {
        if ($this->id === null) {
            $st = Liaison::req(
                'INSERT INTO repas (designation, famille, montant, photo, dispo) VALUES (?, ?, ?, ?, ?)',
                [$this->designation, $this->famille, $this->montant, $this->photo, $this->dispo]
            );
            $this->id = (int) Liaison::pdo()->lastInsertId();
        } else {
            Liaison::req(
                'UPDATE repas SET designation=?, famille=?, montant=?, photo=?, dispo=? WHERE id=?',
                [$this->designation, $this->famille, $this->montant, $this->photo, $this->dispo, $this->id]
            );
        }
        return $this->id;
    }

    // les repas dispos par famille (pour ?famille=burgers)
    public static function parFamille(string $famille): array
    {
        return Liaison::req(
            'SELECT * FROM repas WHERE famille = ? AND dispo = 1 ORDER BY designation',
            [$famille]
        )->fetchAll();
    }
}
