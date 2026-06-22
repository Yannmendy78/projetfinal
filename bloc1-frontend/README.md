# Bloc 1 - Borne client

L'interface de la borne tactile : c'est l'ecran sur lequel les clients
commandent. HTML + CSS + JavaScript vanilla. Catalogue dans `data/` (json + images).
J'utilise Toastify (CDN) pour les petits messages de feedback.

## Parcours

1. ecran d'entree : sur place ou a emporter
2. ecran principal : rubriques en haut, grille de produits au centre
3. si "menus" : volet de composition (burger + accompagnement + boisson + sauce
   facultative, option grande taille +0,50 €)
4. sinon : ajout direct au plateau
5. plateau modifiable (retirer une ligne)
6. validation : saisie d'un numero d'appel (1 a 999)
7. recu : numero, mode, detail, total, temps d'attente

## Organisation

```
bloc1-frontend/
├─ index.html      tous les ecrans + meta OG
├─ css/style.css   le style (palette brique/sable/creme/charbon, Lexend)
├─ js/app.js       toute la logique (chargement carte, plateau, envoi demande)
└─ data/
   ├─ categories.json
   ├─ produits.json
   ├─ favicon.svg
   └─ images/      les visuels
```

## Lien avec le bloc 2

A la validation la borne envoie un POST JSON sur `/appel/demande.php` (l'API
publique du bloc 2). Si l'API n'est pas joignable (test sans bdd) le recu
s'affiche quand meme pour ne pas bloquer la demo.

## Lancer en local (sans bloc 2)

```bash
python -m http.server 8080
```

Puis : http://localhost:8080/
