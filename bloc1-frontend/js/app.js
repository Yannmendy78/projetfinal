// Borne Wakdo - logique de l'interface
// Mendy

const ADRESSE_API = '/appel/demande.php';

let rubriques = [];
let catalogue = {};
let rubriqueActive = 'menus';
let plateau = [];
let mode = '';
let composeEnCours = null;
let choix = { accompagnement: null, boisson: null, sauce: null };

document.addEventListener('DOMContentLoaded', () => {
    chargerRubriques();
    chargerCatalogue();
    brancherValidationLive();
});

// Petit utilitaire de notification : utilise Toastify s'il est dispo,
// sinon retombe sur une alerte texte dans la page (repli sans dépendance).
function avertir(message, statut) {
    if (typeof Toastify === 'function') {
        Toastify({
            text: message,
            duration: 2600,
            gravity: 'top',
            position: 'center',
            style: { background: statut === 'erreur' ? '#b34a2c' : '#3a5a40' }
        }).showToast();
    } else {
        const repli = document.getElementById('alerteNumero');
        if (repli) {
            repli.textContent = message;
            repli.hidden = false;
        }
    }
}

// Validation en temps réel du champ numéro : retour visuel
// sans attendre le clic d'envoi.
function brancherValidationLive() {
    const champ = document.getElementById('champNumero');
    const alerte = document.getElementById('alerteNumero');
    if (!champ || !alerte) return;

    const verifier = () => {
        const valeur = parseInt(champ.value, 10);
        const correct = Number.isInteger(valeur) && valeur >= 1 && valeur <= 999;
        if (champ.value === '') {
            alerte.hidden = true;
            champ.classList.remove('saisie-invalide');
            return correct;
        }
        if (!correct) {
            alerte.hidden = false;
            alerte.textContent = 'Numéro attendu entre 1 et 999.';
            champ.classList.add('saisie-invalide');
        } else {
            alerte.hidden = true;
            champ.classList.remove('saisie-invalide');
        }
        return correct;
    };

    champ.addEventListener('input', verifier);
    champ.addEventListener('blur', verifier);
}

function chargerRubriques() {
    fetch('data/categories.json')
        .then(reponse => reponse.json())
        .then(donnees => { rubriques = donnees; })
        .catch(() => { rubriques = []; });
}

function chargerCatalogue() {
    fetch('data/produits.json')
        .then(reponse => reponse.json())
        .then(donnees => { catalogue = donnees; })
        .catch(() => { catalogue = {}; });
}

window.lancer = function (choixMode) {
    mode = choixMode;
    document.getElementById('entree').hidden = true;
    document.getElementById('barre').hidden = false;
    document.getElementById('rubriques').hidden = false;
    document.getElementById('vitrine').hidden = false;
    peindreRubriques();
    peindreVitrine('menus');
};

function peindreRubriques() {
    const nav = document.getElementById('rubriques');
    nav.innerHTML = '';
    rubriques.forEach(rub => {
        const b = document.createElement('button');
        b.className = rub.title === rubriqueActive ? 'rubrique active' : 'rubrique';
        b.innerHTML = `<img src="data/images${rub.image}" alt="" onerror="this.style.display='none'"><span>${cap(rub.title)}</span>`;
        b.addEventListener('click', () => peindreVitrine(rub.title));
        nav.appendChild(b);
    });
}

function peindreVitrine(cle) {
    rubriqueActive = cle;
    peindreRubriques();
    document.getElementById('vitrineTitre').textContent = cap(cle);
    const grille = document.getElementById('grille');
    grille.innerHTML = '';
    const liste = catalogue[cle] || [];
    liste.forEach(prod => grille.appendChild(fabriquerCarte(prod, cle)));
}

function fabriquerCarte(prod, cle) {
    const carte = document.createElement('article');
    carte.className = 'carte';
    carte.innerHTML = `
        <div class="carte-visuel">
            <img src="data/images${prod.image}" alt="${prod.nom}" onerror="this.src='data/images/images/placeholder.png'">
        </div>
        <div class="carte-corps">
            <p class="carte-nom">${prod.nom}</p>
            <p class="carte-prix">${prod.prix.toFixed(2)} €</p>
        </div>`;
    const bouton = document.createElement('button');
    bouton.className = 'carte-bouton';
    if (cle === 'menus') {
        bouton.textContent = 'Composer';
        bouton.addEventListener('click', () => ouvrirCompose(prod));
    } else {
        bouton.textContent = 'Ajouter';
        bouton.addEventListener('click', () => ajouterSimple(prod));
    }
    carte.querySelector('.carte-corps').appendChild(bouton);
    return carte;
}

function ajouterSimple(prod) {
    plateau.push({ nom: prod.nom, prix: prod.prix, quantite: 1 });
    rafraichirPlateau();
    ouvrirTiroir();
}

function ouvrirCompose(menu) {
    composeEnCours = menu;
    choix = { accompagnement: null, boisson: null, sauce: null };
    document.getElementById('composeTitre').textContent = menu.nom;
    const corps = document.getElementById('composeCorps');
    corps.innerHTML = '';
    corps.appendChild(groupeChoix('accompagnement', 'Accompagnement', catalogue.frites || []));
    corps.appendChild(groupeChoix('boisson', 'Boisson', catalogue.boissons || []));
    corps.appendChild(groupeChoix('sauce', 'Sauce', catalogue.sauces || []));
    document.getElementById('voletCompose').hidden = false;
}

function groupeChoix(type, titre, liste) {
    const div = document.createElement('div');
    div.className = 'compose-groupe';
    div.innerHTML = `<h3>${titre}</h3>`;
    liste.forEach(p => {
        const opt = document.createElement('span');
        opt.className = 'compose-opt';
        opt.textContent = `${p.nom} · ${p.prix.toFixed(2)} €`;
        opt.addEventListener('click', () => {
            div.querySelectorAll('.compose-opt').forEach(o => o.classList.remove('choisi'));
            opt.classList.add('choisi');
            choix[type] = p;
        });
        div.appendChild(opt);
    });
    return div;
}

window.validerCompose = function () {
    if (!choix.accompagnement || !choix.boisson) {
        alert('Choisis au moins un accompagnement et une boisson.');
        return;
    }
    let prix = composeEnCours.prix + choix.accompagnement.prix + choix.boisson.prix;
    if (choix.sauce) prix += choix.sauce.prix;
    const nom = `${composeEnCours.nom} (${choix.accompagnement.nom}, ${choix.boisson.nom}${choix.sauce ? ', ' + choix.sauce.nom : ''})`;
    plateau.push({ nom: nom, prix: prix, quantite: 1 });
    rafraichirPlateau();
    fermerCompose();
    ouvrirTiroir();
};

window.fermerCompose = function () { document.getElementById('voletCompose').hidden = true; };

function rafraichirPlateau() {
    const ul = document.getElementById('tiroirListe');
    ul.innerHTML = '';
    plateau.forEach((ligne, i) => {
        const li = document.createElement('li');
        li.innerHTML = `<span>${ligne.nom}</span><span>${(ligne.prix * ligne.quantite).toFixed(2)} €
            <button onclick="retirer(${i})" style="border:0;background:none;cursor:pointer;color:#a8431f">×</button></span>`;
        ul.appendChild(li);
    });
    document.getElementById('tiroirTotal').textContent = totalPlateau().toFixed(2);
    document.getElementById('compte').textContent = plateau.length;
}

window.retirer = function (i) { plateau.splice(i, 1); rafraichirPlateau(); };

function totalPlateau() {
    return plateau.reduce((s, l) => s + l.prix * l.quantite, 0);
}

window.ouvrirTiroir = function () { document.getElementById('tiroir').hidden = false; };
window.fermerTiroir = function () { document.getElementById('tiroir').hidden = true; };

window.ouvrirValidation = function () {
    if (plateau.length === 0) { alert('Le plateau est vide.'); return; }
    document.getElementById('voletValidation').hidden = false;
};
window.fermerValidation = function () { document.getElementById('voletValidation').hidden = true; };

window.envoyerCommande = function () {
    const champ = document.getElementById('champNumero');
    const numero = parseInt(champ.value, 10);
    if (!Number.isInteger(numero) || numero < 1 || numero > 999) {
        document.getElementById('alerteNumero').hidden = false;
        avertir('Numéro attendu entre 1 et 999.', 'erreur');
        champ.focus();
        return;
    }
    document.getElementById('alerteNumero').hidden = true;

    const total = totalPlateau();
    const corps = {
        appel: numero,
        style: mode === 'emporter' ? 'emporter' : 'sur_place',
        montant_du: total,
        lignes: plateau.map(l => ({ designation: l.nom, montant: l.prix, quantite: l.quantite }))
    };

    fetch(ADRESSE_API, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(corps)
    })
    .then(reponse => {
        if (!reponse.ok) throw new Error('reponse ' + reponse.status);
        return reponse.json();
    })
    .then(() => {
        avertir('Commande envoyée.', 'ok');
        afficherTicket(numero, total);
    })
    .catch(() => {
        avertir('Réseau indisponible, recu gardé en local.', 'erreur');
        afficherTicket(numero, total);
    });
};

function afficherTicket(numero, total) {
    document.getElementById('voletValidation').hidden = true;
    document.getElementById('recuNumero').textContent = numero;
    document.getElementById('recuMode').textContent = mode === 'sur_place' ? '🍽️ Sur place' : '🥡 À emporter';
    const ul = document.getElementById('recuDetail');
    ul.innerHTML = '';
    plateau.forEach(l => {
        const li = document.createElement('li');
        li.textContent = `${l.nom} × ${l.quantite}`;
        ul.appendChild(li);
    });
    document.getElementById('recuTotal').textContent = `Total : ${total.toFixed(2)} €`;
    const attente = Math.floor(Math.random() * 12) + 4;
    document.getElementById('recuAttente').textContent = `Temps d'attente estimé : ${attente} min`;
    document.getElementById('voletTicket').hidden = false;
}

window.recommencer = function () {
    plateau = [];
    mode = '';
    rafraichirPlateau();
    document.getElementById('voletTicket').hidden = true;
    document.getElementById('tiroir').hidden = true;
    document.getElementById('barre').hidden = true;
    document.getElementById('rubriques').hidden = true;
    document.getElementById('vitrine').hidden = true;
    document.getElementById('entree').hidden = false;
};

function cap(mot) { return mot.charAt(0).toUpperCase() + mot.slice(1); }
