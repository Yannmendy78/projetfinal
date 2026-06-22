# Bloc 5 - DevOps

La mise en prod du projet : tout conteneurise avec Docker Compose + un pipeline
CI sur GitHub Actions.

## Schema

```
            navigateur client
                  |
                  v  :80
          +----------------+
          |  proxy (nginx) |  reverse proxy + borne (bloc 1) en statique
          +-------+--------+
                  |
                  v  :9000 (fastcgi)
          +----------------+
          |  back (PHP-FPM)|  back-office + API (bloc 2)
          +-------+--------+
                  |
                  v  :3306
          +----------------+
          | bdd (MySQL 8)  |  volume caisse_volume
          +----------------+
```

Reseau Docker dedie : `caisse_net`. Un seul port expose sur l'hote (80).

## Les routes nginx

- `/`              -> borne (statique)
- `/appel/*`       -> back PHP-FPM (API JSON publique)
- `/interne/*`     -> back PHP-FPM (ecrans staff)

## Securite

- conteneurs en user non-root :
  - back PHP-FPM : `caissier` (uid 3600)
  - proxy nginx : `caissier` (uid 3601)
- secrets via `.env` (jamais commit, `.gitignore` racine + `.env.example`)
- les vars `DB_*` sont declarees obligatoires dans le compose (avec `${VAR:?msg}`)
  donc le `up` echoue si une est manquante
- entetes nginx : X-Frame-Options DENY, X-Content-Type-Options nosniff,
  Referrer-Policy, `server_tokens off`
- healthcheck MySQL + `depends_on: condition: service_healthy`
- bdd non exposee sur l'hote

## Pipeline CI (`.github/workflows/ci.yml`)

3 jobs :

1. **audit** : `php -l` sur tout le bloc 2 + verifie `index.html`, monte un
   MySQL en service, charge le `schema.sql`, verifie les 4 tables principales
   et compte les 3 comptes seed
2. **empaqueter** : `docker compose build` des 2 images applicatives
3. **publier** : sur tag `v*`, enregistre le SHA dans un artifact (le vrai
   job ssh est en commentaire en attendant un serveur de prod)

## Compose dev vs compose prod

J'ai fait un fichier `docker-compose.prod.yml` en surcouche, a combiner avec
le compose de base :

```bash
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

Differences :
- le port 80 n'est plus expose directement (on passe par un reverse proxy
  amont type Caddy avec TLS)
- `restart: always` au lieu de `unless-stopped`
- le `schema.sql` n'est plus monte (la base est censee deja exister)

## Lancer en local

```bash
cp .env.example .env       # mettre des mdp reels
docker compose up -d --build
docker compose logs -f back
```

Puis :
- borne : http://localhost/
- back-office : http://localhost/interne/

## Variables d'env attendues

| Variable  | Exemple        |
| --------- | -------------- |
| DB_ROOT   | un_root_solide |
| DB_BASE   | wakdo_caisse   |
| DB_USER   | wakdo          |
| DB_CLE    | mdp_user       |

## A finir

- vrai job de deploy SSH
- job rollback (en cas d'echec)
- HTTPS sur la prod (Caddy + letsencrypt)
