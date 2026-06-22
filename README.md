# Wakdo - projet de fin de formation

Mon projet pour la certif : une borne tactile de commande pour le fast-food
Wakdo, plus un petit back-office en PHP (que j'ai appele "caisse") pour
l'equipe cuisine et comptoir. Le tout conteneurise avec Docker pour la prod.

## Decoupage

Trois blocs (j'ai prefere bien faire 3 blocs solides plutot que d'en bacler 4) :

- **`bloc1-frontend/`** : la borne client (HTML + CSS + JS vanilla)
- **`bloc2-backend/`** : le back-office en PHP POO (PDO + bcrypt + sessions)
- **`bloc5-devops/`** : Docker Compose + pipeline GitHub Actions

Chaque bloc a son propre README avec plus de details.

## Identite

- police : **Lexend**
- palette : brique `#a8431f`, sable `#d9b382`, creme `#f6efe3`, charbon `#2a2320`

## Pour tout lancer (Docker)

En local (dev) :
```bash
cd bloc5-devops
cp .env.example .env       # mettre des vrais mots de passe
docker compose up -d --build
```

En prod (surcouche `docker-compose.prod.yml`) :
```bash
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

Puis :
- borne : http://localhost/
- back-office : http://localhost/interne/

Au premier `up` la base est creee a partir de `bloc2-backend/schema.sql`
(avec les 3 comptes seed deja hashes en bcrypt).

## Comptes de demo

Mot de passe commun : `wakdo123`

- `admin` - acces a tout
- `cuisine` - ecran cuisine uniquement
- `comptoir` - ecran comptoir uniquement

## Ce qu'il me reste a finir

- HTTPS sur la prod (Caddy + letsencrypt)
- un vrai deploy SSH dans la CI (la c'est juste un artifact)
- un ecran historique des demandes du jour cote back-office
