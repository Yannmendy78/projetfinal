# Bloc 2 - Back-office Wakdo (la "caisse")

Partie serveur : un back-office en PHP qui gere les ecrans staff (cuisine +
comptoir) + expose une API JSON consommee par la borne (bloc 1).

PHP 8 + PDO MySQL + bcrypt + sessions. POO avec une classe abstraite mere
(`Strate`) et 3 entites concretes.

## Architecture du dossier

```
bloc2-backend/
├─ schema.sql         la base : 4 tables + 9 repas seed + 3 comptes seed
├─ .env.example
├─ modele/            les classes
│  ├─ Liaison.php     singleton PDO + helper req()
│  ├─ Strate.php      classe mere abstraite (obtenir/viaId/gommer)
│  ├─ Repas.php       un produit de la carte
│  ├─ Demande.php     une commande client + cycle de progres
│  └─ Salarie.php     un compte staff + bcrypt
├─ appel/             API JSON consommee par la borne
│  ├─ carte.php
│  └─ demande.php
├─ interne/           pages HTML staff
│  ├─ connexion.php
│  ├─ deconnexion.php
│  ├─ bord.php
│  ├─ cuisine.php
│  └─ comptoir.php
└─ asset/
   └─ style-interne.css   style des ecrans staff
```

## Le modele

`Strate` est une classe mere abstraite : elle factorise les 2 lectures qu'on
retrouvait partout (`obtenir()` = liste, `viaId()` = recup par id) + la
suppression `gommer()`. Le save (que j'ai appele `valider()`) reste a chaque
enfant parce que les colonnes ne sont jamais les memes.

Les 3 entites :
- `Repas` : un produit de la carte + `parFamille()`
- `Demande` : un ticket client + `pourCuisine()` / `pourComptoir()` / `avancer()` / `ajouterLigne()`
- `Salarie` : un compte staff + `entrer(matricule, mdp)` (avec hash auto si secret en clair dans `valider()`)

## Cycle d'une demande

```
creation  ->  en_main  ->  au_bar  ->  distribuee
   ^             ^            ^           ^
   |             |            |           |
 borne     cuisine clique  cuisine    comptoir
                            clique     clique
```

Quand la demande passe a `distribuee` on stamp `finie_le = NOW()` dans la meme
requete.

## Securite

- mots de passe en bcrypt (10 rounds, hash auto au valider() si secret en clair)
- prepared statements partout (placeholders `?` PDO)
- sessions avec cookies `httpOnly + sameSite=Lax`
- `session_regenerate_id(true)` apres connexion (anti session fixation)
- controle de role a chaque ecran staff (admin / cuisine / comptoir)
- separation routes publiques (`/appel/`) et privees (`/interne/`)
- creation d'une demande en transaction dans `appel/demande.php` (sinon en cas
  de plantage on aurait une demande vide)

## Routes

### API publique
- `GET  /appel/carte.php` (option `?famille=burgers`)
- `POST /appel/demande.php` (body JSON `{appel, style, montant_du, lignes:[...]}`)

### Ecrans staff (avec session)
- `GET  /interne/connexion.php` / `POST` du formulaire
- `GET  /interne/deconnexion.php`
- `GET  /interne/bord.php` (tableau)
- `GET  /interne/cuisine.php` + `POST` pour avancer
- `GET  /interne/comptoir.php` + `POST` pour distribuer

## Lancer en local (sans Docker)

```bash
mysql -u root -p < schema.sql
cp .env.example .env       # remplir
php -S localhost:8000 -t .
```

Puis : http://localhost:8000/interne/connexion.php

## Comptes de demo

| Matricule | Mot de passe | Role     |
| --------- | ------------ | -------- |
| admin     | wakdo123     | admin    |
| cuisine   | wakdo123     | cuisine  |
| comptoir  | wakdo123     | comptoir |

## A finir si j'ai le temps

- un ecran historique des demandes distribuees du jour
- 1 ou 2 tests PHPUnit sur Salarie::entrer + Demande::avancer
- un CSRF token sur les forms POST des ecrans cuisine/comptoir
