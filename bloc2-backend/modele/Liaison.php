<?php
// Liaison.php - point d'entree de la base
// singleton classique : on garde un unique PDO, partage entre toutes les requetes
// j'aurais pu utiliser un objet exporte d'une fonction mais la classe sert aussi
// de namespace pour le helper req()

final class Liaison
{
    private static ?PDO $pdo = null;

    private function __construct() {}
    private function __clone() {}

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $hote = getenv('DB_HOTE') ?: '127.0.0.1';
            $base = getenv('DB_BASE') ?: 'wakdo_caisse';
            $user = getenv('DB_USER') ?: 'root';
            $mdp  = getenv('DB_CLE')  ?: '';

            self::$pdo = new PDO(
                "mysql:host={$hote};dbname={$base};charset=utf8mb4",
                $user, $mdp,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$pdo;
    }

    // prepare + execute + statement
    public static function req(string $sql, array $vals = []): PDOStatement
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($vals);
        return $st;
    }
}
