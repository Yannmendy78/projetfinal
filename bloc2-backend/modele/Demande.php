<?php
require_once __DIR__ . '/Strate.php';

// Demande.php - une commande client
// cycle de progres : creation -> en_main -> au_bar -> distribuee

class Demande extends Strate
{
    public const TABLE = 'demande';

    public int    $appel      = 0;
    public string $style      = 'sur_place';
    public float  $montant_du = 0.0;
    public string $progres    = 'creation';

    public function valider(): int
    {
        if ($this->id === null) {
            Liaison::req(
                'INSERT INTO demande (appel, style, montant_du, progres) VALUES (?, ?, ?, ?)',
                [$this->appel, $this->style, $this->montant_du, $this->progres]
            );
            $this->id = (int) Liaison::pdo()->lastInsertId();
        } else {
            Liaison::req(
                'UPDATE demande SET appel=?, style=?, montant_du=?, progres=? WHERE id=?',
                [$this->appel, $this->style, $this->montant_du, $this->progres, $this->id]
            );
        }
        return $this->id;
    }

    // demandes a traiter cote cuisine
    public static function pourCuisine(): array
    {
        return Liaison::req(
            "SELECT * FROM demande
             WHERE progres IN ('creation','en_main')
             ORDER BY debutee_le ASC"
        )->fetchAll();
    }

    // demandes pretes a etre distribuees au comptoir
    public static function pourComptoir(): array
    {
        return Liaison::req(
            "SELECT * FROM demande
             WHERE progres = 'au_bar'
             ORDER BY debutee_le ASC"
        )->fetchAll();
    }

    public static function lignes(int $demandeId): array
    {
        return Liaison::req(
            'SELECT designation, montant, quantite FROM demande_ligne WHERE demande_id = ?',
            [$demandeId]
        )->fetchAll();
    }

    // fait avancer la demande dans son cycle
    // distribuee -> on stamp finie_le
    public function avancer(string $vers): void
    {
        $ok = ['en_main', 'au_bar', 'distribuee'];
        if (!in_array($vers, $ok, true)) return;

        if ($vers === 'distribuee') {
            Liaison::req(
                'UPDATE demande SET progres = ?, finie_le = NOW() WHERE id = ?',
                [$vers, $this->id]
            );
        } else {
            Liaison::req('UPDATE demande SET progres = ? WHERE id = ?', [$vers, $this->id]);
        }
        $this->progres = $vers;
    }

    public static function ajouterLigne(int $demandeId, string $designation, float $montant, int $quantite = 1): void
    {
        Liaison::req(
            'INSERT INTO demande_ligne (demande_id, designation, montant, quantite) VALUES (?, ?, ?, ?)',
            [$demandeId, $designation, $montant, $quantite]
        );
    }
}
