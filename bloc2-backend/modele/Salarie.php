<?php
require_once __DIR__ . '/Strate.php';

// Salarie.php - un membre du staff
// role : admin, cuisine, comptoir
// le mot de passe est en bcrypt dans la colonne "secret"

class Salarie extends Strate
{
    public const TABLE = 'salarie';

    public string $matricule = '';
    public string $secret = '';   // en clair => on hache au valider()
    public string $role = '';

    public function valider(): int
    {
        // si pas encore hache (ne commence pas par $2y$ ou $2b$), on hache ici
        $h = (str_starts_with($this->secret, '$2y$') || str_starts_with($this->secret, '$2b$'))
            ? $this->secret
            : password_hash($this->secret, PASSWORD_BCRYPT);

        if ($this->id === null) {
            Liaison::req(
                'INSERT INTO salarie (matricule, secret, role) VALUES (?, ?, ?)',
                [$this->matricule, $h, $this->role]
            );
            $this->id = (int) Liaison::pdo()->lastInsertId();
        } else {
            Liaison::req(
                'UPDATE salarie SET matricule=?, secret=?, role=? WHERE id=?',
                [$this->matricule, $h, $this->role, $this->id]
            );
        }
        return $this->id;
    }

    public static function parMatricule(string $matricule): ?array
    {
        $r = Liaison::req(
            'SELECT * FROM salarie WHERE matricule = ? LIMIT 1', [$matricule]
        )->fetch();
        return $r ?: null;
    }

    // matricule + mdp clair, renvoie la ligne ou null
    public static function entrer(string $matricule, string $clair): ?array
    {
        $s = self::parMatricule($matricule);
        if ($s === null) return null;
        return password_verify($clair, $s['secret']) ? $s : null;
    }
}
