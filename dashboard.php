<?php
require_once 'config.php';

// Si déjà connecté, on continue
if (isset($_SESSION['user_id'])) {
    $username = $_SESSION['username'];
} 
// Sinon, on tente de lire le formulaire de connexion
elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username_input = trim($_POST['username']);
    $password_input = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->execute([$username_input]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password_input, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $username = $user['username'];
    } else {
        // Mauvais identifiants : on redirige vers index avec erreur
        header("Location: index.php?error=1");
        exit;
    }
} 
// Ni connecté, ni formulaire soumis : on redirige vers index
else {
    header("Location: index.php");
    exit;
}

// Si on arrive ici, c'est que $username est défini (connecté)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pro | Gestion complète</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styles supplémentaires pour le dashboard amélioré */
        .dashboard-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #eef2f8;
        }
        .action-btn {
            background: #f1f5f9;
            border: none;
            padding: 0.7rem 1.4rem;
            border-radius: 2rem;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1e293b;
        }
        .action-btn i { font-size: 1rem; }
        .action-btn:hover {
            background: #e2e8f0;
            transform: translateY(-2px);
        }
        .content-panel {
            background: #ffffff;
            border-radius: 1.5rem;
            padding: 1.2rem;
            margin-top: 1rem;
            border: 1px solid #eef2ff;
            min-height: 300px;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 0.75rem;
            border-bottom: 1px solid #eef2f8;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            max-width: 500px;
            width: 90%;
            border-radius: 1.5rem;
            padding: 1.5rem;
            box-shadow: 0 20px 30px rgba(0,0,0,0.2);
        }
        .close-modal {
            float: right;
            font-size: 1.5rem;
            cursor: pointer;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 500;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #ccc;
            border-radius: 0.8rem;
        }
        .btn-submit {
            background: #1e293b;
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 2rem;
            cursor: pointer;
        }
        .btn-sm {
            padding: 0.3rem 0.8rem;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <!-- Header avec deux logos -->
    <div class="dashboard-header">
        <div class="logo-left">
            <img src="logo.png" alt="logo" class="logo1" style="height:40px;">
        </div>
        <div class="logo-right">
            <img src="logo-eneam.png" alt="logo" class="logo1" style="height:40px;">
        </div>
    </div>

    <div class="dashboard-content">
        <div class="welcome-card">
            <h2>👋 Bonjour, <?= htmlspecialchars($username) ?></h2>
            <p>Tableau de bord intégré – Gérez vos utilisateurs, articles, clients et ventes.</p>
        </div>

        <!-- Boutons d'actions -->
        <div class="dashboard-actions">
            <button class="action-btn" data-action="users"><i class="fas fa-users"></i> Tous les utilisateurs</button>
            <button class="action-btn" data-action="articles"><i class="fas fa-boxes"></i> Articles</button>
            <button class="action-btn" data-action="addArticle"><i class="fas fa-plus-circle"></i> Ajouter un article</button>
            <button class="action-btn" data-action="clients"><i class="fas fa-address-card"></i> Clients</button>
            <button class="action-btn" data-action="addClient"><i class="fas fa-user-plus"></i> Ajouter client</button>
            <button class="action-btn" data-action="ventes"><i class="fas fa-chart-line"></i> Liste des ventes</button>
            <button class="action-btn" data-action="newVente"><i class="fas fa-shopping-cart"></i> Effectuer une vente</button>
        </div>

        <!-- Zone d'affichage dynamique -->
        <div id="dynamicContent" class="content-panel">
            <p style="color:#6c7a91; text-align:center;">Cliquez sur un bouton pour afficher les données.</p>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 1rem;">
            <a href="logout.php" class="btn-logout"><i class="fas fa-power-off"></i> Déconnexion</a>
        </div>
    </div>
    <div class="footer-note">
        <i class="fas fa-database"></i> Base MySQL - Gestion complète
    </div>
</div>

<!-- MODALE AJOUTER ARTICLE -->
<div id="modalArticle" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h3>Ajouter un article</h3>
        <form id="formArticle">
            <div class="form-group"><label>Nom</label><input type="text" name="nom" required></div>
            <div class="form-group"><label>Description</label><textarea name="description"></textarea></div>
            <div class="form-group"><label>Prix (€)</label><input type="number" step="0.01" name="prix" required></div>
            <div class="form-group"><label>Catégorie</label><select name="categorie"><option value="photo">Photo</option><option value="videos">Vidéos</option><option value="informatiques">Informatiques</option></select></div>
            <button type="submit" class="btn-submit">Ajouter</button>
        </form>
    </div>
</div>

<!-- MODALE AJOUTER CLIENT -->
<div id="modalClient" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h3>Ajouter un client</h3>
        <form id="formClient">
            <div class="form-group"><label>Nom complet</label><input type="text" name="nom" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email"></div>
            <div class="form-group"><label>Téléphone</label><input type="text" name="telephone"></div>
            <button type="submit" class="btn-submit">Ajouter</button>
        </form>
    </div>
</div>

<!-- MODALE NOUVELLE VENTE -->
<div id="modalVente" class="modal">
    <div class="modal-content" style="max-width:700px;">
        <span class="close-modal">&times;</span>
        <h3>Nouvelle vente</h3>
        <div class="form-group"><label>Client</label><select id="clientSelect"></select></div>
        <div class="form-group"><label>Article</label><select id="articleSelect"></select></div>
        <div class="form-group"><label>Quantité</label><input type="number" id="quantite" value="1" min="1"></div>
        <button id="addLigneBtn" class="btn-submit btn-sm">Ajouter ligne</button>
        <hr>
        <h4>Panier</h4>
        <table id="panierTable" style="width:100%; margin:10px 0;">
            <thead><tr><th>Article</th><th>Qté</th><th>Prix unit.</th><th>Total</th><th></th></tr></thead>
            <tbody></tbody>
        </table>
        <p><strong>Total : </strong><span id="totalVente">0.00</span> €</p>
        <button id="validerVenteBtn" class="btn-submit">Valider la vente</button>
    </div>
</div>

<script>
    // Fonction utilitaire pour charger du contenu via fetch
    function loadContent(url, targetId = 'dynamicContent') {
        fetch(url)
            .then(response => response.text())
            .then(html => {
                document.getElementById(targetId).innerHTML = html;
            })
            .catch(err => {
                document.getElementById(targetId).innerHTML = '<div class="message error">Erreur de chargement</div>';
            });
    }

    // Gestion des clics sur les boutons
    document.querySelectorAll('.action-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const action = this.dataset.action;
            if (action === 'users') loadContent('api/get_users.php');
            else if (action === 'articles') loadContent('api/get_articles.php');
            else if (action === 'addArticle') document.getElementById('modalArticle').style.display = 'flex';
            else if (action === 'clients') loadContent('api/get_clients.php');
            else if (action === 'addClient') document.getElementById('modalClient').style.display = 'flex';
            else if (action === 'ventes') loadContent('api/get_ventes.php');
            else if (action === 'newVente') {
                // VERSION CORRIGÉE : gestion d'erreur et vérification des réponses
                fetch('api/get_select_data.php')
                    .then(response => {
                        if (!response.ok) throw new Error(`HTTP ${response.status}`);
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) throw new Error(data.error);
                        let clientSelect = document.getElementById('clientSelect');
                        clientSelect.innerHTML = '<option value="">Choisir client</option>';
                        if (data.clients && data.clients.length > 0) {
                            data.clients.forEach(c => clientSelect.innerHTML += `<option value="${c.id}">${c.nom}</option>`);
                        } else {
                            clientSelect.innerHTML += '<option disabled>Aucun client</option>';
                        }
                        let articleSelect = document.getElementById('articleSelect');
                        articleSelect.innerHTML = '<option value="">Choisir article</option>';
                        if (data.articles && data.articles.length > 0) {
                            data.articles.forEach(a => articleSelect.innerHTML += `<option value="${a.id}" data-prix="${a.prix}">${a.nom} - ${a.prix}€</option>`);
                        } else {
                            articleSelect.innerHTML += '<option disabled>Aucun article</option>';
                        }
                        // Réinitialiser le panier
                        panier = [];
                        updatePanierTable();
                        document.getElementById('modalVente').style.display = 'flex';
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert("Impossible de charger les données pour la vente.\nVérifiez que le fichier 'api/get_select_data.php' existe et que la base contient des clients/articles.\n\nDétail : " + error.message);
                    });
            }
        });
    });

    // Fermeture des modales
    document.querySelectorAll('.close-modal').forEach(span => {
        span.onclick = function() {
            this.closest('.modal').style.display = 'none';
        };
    });

    // Gestion ajout article via formulaire
    document.getElementById('formArticle').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('api/add_article.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    document.getElementById('modalArticle').style.display = 'none';
                    loadContent('api/get_articles.php');
                }
            });
    });

    // Ajout client
    document.getElementById('formClient').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('api/add_client.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    document.getElementById('modalClient').style.display = 'none';
                    loadContent('api/get_clients.php');
                }
            });
    });

    // Panier pour vente
    let panier = [];
    function updatePanierTable() {
        let tbody = document.querySelector('#panierTable tbody');
        tbody.innerHTML = '';
        let total = 0;
        panier.forEach((ligne, idx) => {
            let tr = document.createElement('tr');
            tr.innerHTML = `<td>${ligne.nom}</td><td>${ligne.quantite}</td><td>${ligne.prix_unitaire}€</td><td>${ligne.total}€</td><td><button class="btn-sm" onclick="supprimerLigne(${idx})">X</button></td>`;
            tbody.appendChild(tr);
            total += ligne.total;
        });
        document.getElementById('totalVente').innerText = total.toFixed(2);
    }
    window.supprimerLigne = function(idx) {
        panier.splice(idx, 1);
        updatePanierTable();
    };
    document.getElementById('addLigneBtn').addEventListener('click', function() {
        let articleSelect = document.getElementById('articleSelect');
        let articleId = articleSelect.value;
        let quantite = parseInt(document.getElementById('quantite').value);
        if (!articleId || quantite < 1) { alert("Choisissez un article et une quantité valide"); return; }
        let selectedOption = articleSelect.options[articleSelect.selectedIndex];
        let nom = selectedOption.text.split(' - ')[0];
        let prix = parseFloat(selectedOption.dataset.prix);
        let total = prix * quantite;
        panier.push({ article_id: parseInt(articleId), nom, quantite, prix_unitaire: prix, total });
        updatePanierTable();
        document.getElementById('quantite').value = 1;
    });
    document.getElementById('validerVenteBtn').addEventListener('click', function() {
        let clientId = document.getElementById('clientSelect').value;
        if (!clientId) { alert("Veuillez sélectionner un client"); return; }
        if (panier.length === 0) { alert("Ajoutez au moins un article"); return; }
        fetch('api/save_vente.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ client_id: clientId, panier: panier })
        }).then(res => res.json()).then(data => {
            alert(data.message);
            if (data.success) {
                document.getElementById('modalVente').style.display = 'none';
                loadContent('api/get_ventes.php');
            }
        });
    });
</script>
</body>
</html>