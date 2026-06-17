var panier = [];

function ajouterProduit(produit) {
    var existant = null;
    for (var i = 0; i < panier.length; i++) {
        if (panier[i].id === produit.id && panier[i].type === produit.type) {
            existant = panier[i];
            break;
        }
    }

    if (existant) {
        existant.quantite++;
    } else {
        panier.push({ ...produit, quantite: 1 });
    }
    majAffichagePanier();
    notifierAjout(produit.nom);
}

// petite notif d'ajout via la lib Toastify
function notifierAjout(nom) {
    if (typeof Toastify === 'undefined') return; // fallback si la lib n'a pas chargé
    Toastify({
        text: '+ ' + nom,
        duration: 1500,
        gravity: 'bottom',
        position: 'center',
        style: {
            background: '#27ae60',
            color: 'white',
            fontWeight: '600',
            borderRadius: '25px',
            padding: '10px 22px'
        }
    }).showToast();
}

function supprimerItem(index) {
    panier.splice(index, 1);
    majAffichagePanier();
}

function getTotal() {
    var total = 0;
    for (var i = 0; i < panier.length; i++) {
        var item = panier[i];
        total += item.prix * item.quantite;
    }
    return total;
}

function getNbArticles() {
    var nb = 0;
    for (var i = 0; i < panier.length; i++) {
        var item = panier[i];
        nb += item.quantite;
    }
    return nb;
}

function viderPanier() {
    panier = [];
    majAffichagePanier();
}

function majAffichagePanier() {
    var nb = getNbArticles();
    document.getElementById('nb-articles').textContent = nb;

    var container = document.getElementById('panier-items');
    var footer = document.getElementById('panier-footer');

    if (panier.length === 0) {
        container.innerHTML = '<p style="color:#999;text-align:center;padding:20px">Votre panier est vide</p>';
        footer.style.display = 'none';
        return;
    }

    var html = '';
    for (var i = 0; i < panier.length; i++) {
        var item = panier[i];
        html += `<div class="panier-item">
            <span>${item.quantite}× ${item.nom}</span>
            <span>
                ${(item.prix * item.quantite).toFixed(2)} €
                <button onclick="supprimerItem(${i})">✕</button>
            </span>
        </div>`;
    }
    container.innerHTML = html;

    document.getElementById('panier-total').textContent = getTotal().toFixed(2) + ' €';
    footer.style.display = 'block';
}
