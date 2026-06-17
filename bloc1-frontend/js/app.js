var categories = [];
var produits = {};
var categorieActive = null;

var menuEnCours = null;
var choixAccompagnement = null;
var choixBoisson = null;
var choixSauce = null;

document.addEventListener('DOMContentLoaded', () => {
    chargerDonnees();
});

async function chargerDonnees() {
    try {
        var resCats = await fetch('data/categories.json');
        categories = await resCats.json();
        console.log(categories);
        var resProduits = await fetch('data/produits.json');
        var listeProduits = await resProduits.json();

        for (var i = 0; i < listeProduits.length; i++) {
        var p = listeProduits[i];
            if (!produits[p.categorie]) produits[p.categorie] = [];
            produits[p.categorie].push(p);
        }

        afficherCategories();
        if (categories.length > 0) {
            afficherCategorie(categories[0]);
        }
    } catch(e) {
        console.error('erreur de chargement des donnees', e);
    }
}

function afficherCategories() {
    var ul = document.getElementById('liste-cats');
    ul.innerHTML = '';
    for (var j = 0; j < categories.length; j++) {
    var cat = categories[j];
        var li = document.createElement('li');
        li.innerHTML = `<img src="data/images/categories/${cat.slug}.png" alt="${cat.nom}" onerror="this.style.display='none'">
            <span>${cat.nom}</span>`;
        li.onclick = (function(c) { return function() { afficherCategorie(c); }; })(cat);
        ul.appendChild(li);
    }
}

function afficherCategorie(cat) {
    categorieActive = cat;

    var items = document.querySelectorAll('#liste-cats li');
    for (var k = 0; k < items.length; k++) {
        if (categories[k] && categories[k].slug === cat.slug) {
            items[k].classList.add('active');
        } else {
            items[k].classList.remove('active');
        }
    }

    document.getElementById('titre-section').textContent = cat.nom;

    var listeProduits = produits[cat.slug] || [];
    var grille = document.getElementById('grille-produits');
    grille.innerHTML = '';

    for (var i = 0; i < listeProduits.length; i++) {
        var p = listeProduits[i];
        var div = document.createElement('div');
        div.className = 'carte-produit';
        div.innerHTML = `
            <img src="data/images/${cat.slug}/${p.image}" alt="${p.nom}" onerror="this.src='data/images/placeholder.png'">
            <div class="carte-produit-info">
                <h4>${p.nom}</h4>
                <div class="prix">${p.prix.toFixed(2)} €</div>
                <button onclick="selectionnerProduit(${p.id}, '${cat.slug}')">
                    Ajouter
                </button>
            </div>`;
        grille.appendChild(div);
    }
}

function selectionnerProduit(produitId, categorie) {
    var liste = produits[categorie] || [];
    var produit = null;
    for (var i = 0; i < liste.length; i++) {
        if (liste[i].id === produitId) {
            produit = liste[i];
            break;
        }
    }
    if (!produit) return;

    if (categorie === 'menus') {
        ouvrirModal(produit);
    } else {
        ajouterProduit({
            id: produit.id,
            nom: produit.nom,
            prix: produit.prix,
            type: 'produit'
        });
    }
}

function ouvrirModal(menu) {
  menuEnCours = menu;
  choixAccompagnement = null;
  choixBoisson = null;
  choixSauce = null;

  document.getElementById('modal-titre').textContent = menu.nom + ' — ' + menu.prix.toFixed(2) + ' €';
  document.getElementById('modal-menu').style.display = 'flex';

  chargerOptionsModal();
}

function fermerModal() {
    document.getElementById('modal-menu').style.display = 'none';
    menuEnCours = null;
}

function chargerOptionsModal() {
    var accompagnements = [
        ...(produits['frites'] || []),
        ...(produits['salades'] || [])
    ];
    afficherOptions('options-accompagnement', accompagnements, 'accompagnement');

    var boissons = produits['boissons'] || [];
    afficherOptions('options-boisson', boissons, 'boisson');

    var sauces = produits['sauces'] || [];
    afficherOptions('options-sauce', sauces, 'sauce');
}

function afficherOptions(containerId, liste, type) {
    var container = document.getElementById(containerId);
    container.innerHTML = '';

    for (var p = 0; p < liste.length; p++) {
        var prod = liste[p];
        var tailles = ['petite', 'grande'];
        for (var t = 0; t < tailles.length; t++) {
            var taille = tailles[t];
            var majoration = taille === 'grande' ? 0.5 : 0;
            var prixAffiche = (prod.prix + majoration).toFixed(2);
            var label = taille === 'grande' ? 'Grande ' + prod.nom : prod.nom;

            var btn = document.createElement('button');
            btn.className = 'option-btn';
            btn.textContent = label + ' — ' + prixAffiche + ' €';
            btn.onclick = (function(b, ty, pr, ta, ma) { return function() { choisirOption(b, ty, pr, ta, ma); }; })(btn, type, prod, taille, majoration);
            container.appendChild(btn);
        }
    }
}

function choisirOption(btn, type, produit, taille, majoration) {
    var container = btn.closest('.options-grille');
    var btns = container.querySelectorAll('.option-btn');
for (var b = 0; b < btns.length; b++) { btns[b].classList.remove('selected'); }
    btn.classList.add('selected');

    if (type === 'accompagnement') choixAccompagnement = { produit, taille, prixFinal: produit.prix + majoration };
    if (type === 'boisson') choixBoisson = { produit, taille, prixFinal: produit.prix + majoration };
    if (type === 'sauce') choixSauce = { produit, taille, prixFinal: produit.prix + majoration };
}

function validerMenu() {
    if (!choixAccompagnement || !choixBoisson || !choixSauce) {
        alert('Merci de faire tous vos choix');
        return;
    }

    // prix = menu + chaque composant à son prix final (qui inclut la majo grande taille)
    var prixTotal = menuEnCours.prix
        + choixAccompagnement.prixFinal
        + choixBoisson.prixFinal
        + choixSauce.produit.prix;

    var nomA = (choixAccompagnement.taille === 'grande' ? 'Grande ' : '') + choixAccompagnement.produit.nom;
    var nomB = (choixBoisson.taille === 'grande' ? 'Grande ' : '') + choixBoisson.produit.nom;
    var nomDetail = menuEnCours.nom + ' + ' + nomA + ' + ' + nomB + ' + ' + choixSauce.produit.nom;

    ajouterProduit({
        id: menuEnCours.id,
        nom: nomDetail,
        prix: prixTotal,
        type: 'menu'
    });

    fermerModal();
}

function togglePanier() {
    var panel = document.getElementById('panier-panel');
    panel.classList.toggle('panier-ferme');
    // sur mobile on a une classe specifique pour faire glisser le panier depuis la droite
    panel.classList.toggle('panier-ouvert');
}
