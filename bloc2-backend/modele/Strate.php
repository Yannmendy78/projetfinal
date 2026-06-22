<?php
require_once __DIR__ . '/Liaison.php';

// Strate.php - classe mere abstraite pour les entites du back
// j'ai factorise les operations qui se retrouvaient identiques dans chaque
// fichier : obtenir() = liste, viaId() = recup par id, gommer() = delete.
// le save (valider) reste a la charge des enfants parce que les colonnes
// changent a chaque fois (faire un truc generique en boucle aurait ete moche)

abstract class Strate
{
    public ?int $id = null;

    // chaque enfant doit definir la constante TABLE
    public const TABLE = '';

    public static function obtenir(): array
    {
        return Liaison::req('SELECT * FROM ' . static::TABLE)->fetchAll();
    }

    public static function viaId(int $id): ?array
    {
        $r = Liaison::req('SELECT * FROM ' . static::TABLE . ' WHERE id = ?', [$id])->fetch();
        return $r ?: null;
    }

    // chaque enfant ecrit sa propre methode de save
    abstract public function valider(): int;

    public function gommer(): void
    {
        if ($this->id === null) return;
        Liaison::req('DELETE FROM ' . static::TABLE . ' WHERE id = ?', [$this->id]);
    }
}
