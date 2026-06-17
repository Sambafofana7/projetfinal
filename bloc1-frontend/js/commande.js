var API_URL = 'http://localhost/wakdo-back/api';

var typeCommande = '';
var numeroClient = null;

function demarrer(type) {
    typeCommande = type;
    document.getElementById('overlay-type').style.display = 'none';
    document.getElementById('app').style.display = 'block';

    var label = type === 'sur_place' ? 'Sur place' : 'À emporter';
    document.getElementById('type-commande-label').textContent = label;
}

function allerValidation() {
    if (panier.length === 0) return;
    document.getElementById('ecran-validation').style.display = 'flex';
    afficherRecap();
}

function afficherRecap() {
    var html = '<div style="margin:15px 0;text-align:left">';
    for (var i = 0; i < panier.length; i++) {
        var item = panier[i];
        html += `<div style="display:flex;justify-content:space-between;padding:5px 0;font-size:0.9rem">
            <span>${item.quantite}× ${item.nom}</span>
            <span>${(item.prix * item.quantite).toFixed(2)} €</span>
        </div>`;
    }
    html += `<div style="border-top:1px solid #eee;margin-top:10px;padding-top:10px;font-weight:600;display:flex;justify-content:space-between">
        <span>Total</span><span>${getTotal().toFixed(2)} €</span>
    </div></div>`;
    document.getElementById('recap-articles').innerHTML = html;
}

function retourMenu() {
    document.getElementById('ecran-validation').style.display = 'none';
}

function confirmer() {
    var input = document.getElementById('input-numero');
    var num = parseInt(input.value);
    console.log('numero saisi : ' + num);

    if (!num || num < 1 || num > 999) {
        input.style.borderColor = '#da1a32';
        return;
    }

    numeroClient = num;
    envoyerCommande();
}

function envoyerCommande() {
    var payload = {
        numero_client: numeroClient,
        type: typeCommande,
        total: getTotal(),
        articles: panier.map(function(item) {
            return {
                produit_id: item.id,
                nom: item.nom,
                quantite: item.quantite,
                prix_unitaire: item.prix
            };
        })
    };

    fetch(API_URL + '/commandes', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            afficherTicket(data.id);
        }
    })
    .catch(function() {
        // si l'api répond pas on affiche quand même le ticket
        afficherTicket(numeroClient);
    });
}

function afficherTicket(id) {
    document.getElementById('ecran-validation').style.display = 'none';

    document.getElementById('ticket-num').textContent = numeroClient;
    document.getElementById('ticket-type').textContent =
        typeCommande === 'sur_place' ? 'Sur place' : 'À emporter';

    var detail = '';
    for (var i = 0; i < panier.length; i++) {
        var item = panier[i];
        detail += item.quantite + '× ' + item.nom + '<br>';
    }
    document.getElementById('ticket-detail').innerHTML = detail;
    document.getElementById('ticket-total').innerHTML =
        '<strong>Total : ' + getTotal().toFixed(2) + ' €</strong>';

    var attente = Math.floor(Math.random() * 10) + 5;
    document.getElementById('ticket-attente').textContent = attente;

    document.getElementById('ecran-ticket').style.display = 'flex';
}

function reset() {
    viderPanier();
    typeCommande = '';
    numeroClient = null;
    document.getElementById('ecran-ticket').style.display = 'none';
    document.getElementById('input-numero').value = '';
    document.getElementById('overlay-type').style.display = 'flex';
    document.getElementById('app').style.display = 'none';
}
