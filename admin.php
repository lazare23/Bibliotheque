<?php
session_start();

// Protection basique de l'admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    if (!isset($_POST['password']) || $_POST['password'] !== 'admin123') {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Administration - Connexion</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: #f4f4f4;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }
                .login-box {
                    background: white;
                    padding: 2rem;
                    border-radius: 10px;
                    box-shadow: 0 0 10px rgba(0,0,0,0.1);
                    width: 300px;
                }
                h1 {
                    text-align: center;
                    color: #333;
                    margin-bottom: 1.5rem;
                }
                input[type="password"] {
                    width: 100%;
                    padding: 10px;
                    margin-bottom: 1rem;
                    border: 1px solid #ddd;
                    border-radius: 4px;
                }
                button {
                    width: 100%;
                    padding: 10px;
                    background: #4a6fa5;
                    color: white;
                    border: none;
                    border-radius: 4px;
                    cursor: pointer;
                }
                .error {
                    color: red;
                    font-size: 0.9rem;
                    margin-bottom: 1rem;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="login-box">
                <h1>🔐 Administration</h1>
                <?php if (isset($_POST['password'])): ?>
                    <div class="error">Mot de passe incorrect</div>
                <?php endif; ?>
                <form method="POST">
                    <input type="password" name="password" placeholder="Mot de passe admin" required>
                    <button type="submit">Se connecter</button>
                </form>
                <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem; color: #666;">
                    Mot de passe : admin123
                </p>
            </div>
        </body>
        </html>
        <?php
        exit();
    } else {
        $_SESSION['admin_logged_in'] = true;
    }
}

// Connexion à la base de données
require_once 'inc/config.php';

$page_title = "Administration";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            background: #2c3e50;
            color: white;
            padding: 1.5rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-header h1 {
            font-size: 1.8rem;
        }
        
        .admin-nav {
            display: flex;
            gap: 15px;
            margin-bottom: 2rem;
        }
        
        .admin-nav button {
            background: white;
            border: 2px solid #4a6fa5;
            color: #4a6fa5;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .admin-nav button:hover,
        .admin-nav button.active {
            background: #4a6fa5;
            color: white;
        }
        
        .section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            display: none;
        }
        
        .section.active {
            display: block;
        }
        
        .section h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 10px;
            border-bottom: 2px solid #4a6fa5;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: 600;
        }
        
        tbody tr:hover {
            background: #f9f9f9;
        }
        
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
            margin: 2px;
        }
        
        .btn-edit {
            background: #3498db;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-add {
            background: #2ecc71;
            color: white;
            padding: 10px 20px;
            margin-bottom: 1rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
            font-size: 1rem;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>📚 Administration de la Bibliothèque</h1>
            <form method="POST" action="logout_admin.php">
                <button type="submit" class="logout-btn">Déconnexion</button>
            </form>
        </div>
        
        <div class="admin-nav">
            <button onclick="showSection('livres')" class="active">📖 Gérer les livres</button>
            <button onclick="showSection('lecteurs')">👥 Voir les lecteurs</button>
            <button onclick="showSection('emprunts')">📋 Voir les emprunts</button>
            <button onclick="showSection('ajouter')">➕ Ajouter un livre</button>
        </div>
        
        <!-- Section : Liste des livres -->
        <div id="section-livres" class="section active">
            <h2>Liste des livres</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Éditeur</th>
                        <th>Exemplaires</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM livres ORDER BY id DESC");
                    while ($livre = $stmt->fetch()):
                    ?>
                        <tr>
                            <td><?= $livre['id'] ?></td>
                            <td><?= htmlspecialchars($livre['titre']) ?></td>
                            <td><?= htmlspecialchars($livre['auteur']) ?></td>
                            <td><?= htmlspecialchars($livre['maison_edition']) ?></td>
                            <td><?= $livre['nombre_exemplaire'] ?></td>
                            <td>
                                <button onclick="editBook(<?= $livre['id'] ?>)" class="btn btn-edit">Modifier</button>
                                <button onclick="deleteBook(<?= $livre['id'] ?>)" class="btn btn-delete">Supprimer</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Section : Liste des lecteurs -->
        <div id="section-lecteurs" class="section">
            <h2>Liste des lecteurs</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Inscription</th>
                        <th>Livres empruntés</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT l.*, COUNT(ll.id) as nb_emprunts
                        FROM lecteurs l
                        LEFT JOIN liste_lecture ll ON l.id = ll.id_lecteur
                        GROUP BY l.id
                        ORDER BY l.nom
                    ");
                    while ($lecteur = $stmt->fetch()):
                    ?>
                        <tr>
                            <td><?= $lecteur['id'] ?></td>
                            <td><?= htmlspecialchars($lecteur['nom']) ?></td>
                            <td><?= htmlspecialchars($lecteur['prenom']) ?></td>
                            <td><?= htmlspecialchars($lecteur['email']) ?></td>
                            <td><?= date('d/m/Y', strtotime($lecteur['date_inscription'])) ?></td>
                            <td><?= $lecteur['nb_emprunts'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Section : Emprunts en cours -->
        <div id="section-emprunts" class="section">
            <h2>Emprunts en cours</h2>
            <table>
                <thead>
                    <tr>
                        <th>Lecteur</th>
                        <th>Livre</th>
                        <th>Date emprunt</th>
                        <th>Date retour</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT 
                            ll.*,
                            CONCAT(lc.prenom, ' ', lc.nom) as lecteur_nom,
                            b.titre as livre_titre
                        FROM liste_lecture ll
                        JOIN lecteurs lc ON ll.id_lecteur = lc.id
                        JOIN livres b ON ll.id_livre = b.id
                        ORDER BY ll.date_retour ASC
                    ");
                    while ($emprunt = $stmt->fetch()):
                        $jours_restants = floor((strtotime($emprunt['date_retour']) - time()) / (60*60*24));
                        $statut = $jours_restants < 0 ? 'En retard' : ($jours_restants <= 3 ? 'À rendre bientôt' : 'En cours');
                        $statut_class = $jours_restants < 0 ? 'en-retard' : ($jours_restants <= 3 ? 'a-rendre' : 'en-cours');
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($emprunt['lecteur_nom']) ?></td>
                            <td><?= htmlspecialchars($emprunt['livre_titre']) ?></td>
                            <td><?= date('d/m/Y', strtotime($emprunt['date_emprunt'])) ?></td>
                            <td>
                                <?= date('d/m/Y', strtotime($emprunt['date_retour'])) ?>
                                <br><small>(<?= $jours_restants ?> jours)</small>
                            </td>
                            <td>
                                <span class="statut-badge <?= $statut_class ?>"><?= $statut ?></span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Section : Ajouter un livre -->
        <div id="section-ajouter" class="section">
            <h2>Ajouter un nouveau livre</h2>
            <form id="form-add-book" action="process_book.php" method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="titre">Titre *</label>
                        <input type="text" id="titre" name="titre" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="auteur">Auteur *</label>
                        <input type="text" id="auteur" name="auteur" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="maison_edition">Maison d'édition</label>
                        <input type="text" id="maison_edition" name="maison_edition">
                    </div>
                    
                    <div class="form-group">
                        <label for="nombre_exemplaire">Nombre d'exemplaires *</label>
                        <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" min="1" value="1" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                
                <button type="submit" class="btn btn-add">Ajouter le livre</button>
            </form>
        </div>
        
        <!-- Section : Modifier un livre (cachée par défaut) -->
        <div id="section-modifier" class="section">
            <h2>Modifier le livre</h2>
            <form id="form-edit-book" action="process_book.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit-id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-titre">Titre *</label>
                        <input type="text" id="edit-titre" name="titre" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit-auteur">Auteur *</label>
                        <input type="text" id="edit-auteur" name="auteur" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-maison_edition">Maison d'édition</label>
                        <input type="text" id="edit-maison_edition" name="maison_edition">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit-nombre_exemplaire">Nombre d'exemplaires *</label>
                        <input type="number" id="edit-nombre_exemplaire" name="nombre_exemplaire" min="0" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit-description">Description</label>
                    <textarea id="edit-description" name="description"></textarea>
                </div>
                
                <button type="submit" class="btn btn-edit">Enregistrer les modifications</button>
                <button type="button" onclick="showSection('livres')" class="btn">Annuler</button>
            </form>
        </div>
    </div>
    
    <script>
    // Navigation entre sections
    function showSection(sectionId) {
        // Masquer toutes les sections
        document.querySelectorAll('.section').forEach(section => {
            section.classList.remove('active');
        });
        
        // Désactiver tous les boutons
        document.querySelectorAll('.admin-nav button').forEach(button => {
            button.classList.remove('active');
        });
        
        // Afficher la section demandée
        document.getElementById('section-' + sectionId).classList.add('active');
        
        // Activer le bouton correspondant
        event.target.classList.add('active');
    }
    
    // Éditer un livre
    function editBook(id) {
        // Récupérer les données du livre via AJAX
        fetch('get_book.php?id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('edit-id').value = data.livre.id;
                    document.getElementById('edit-titre').value = data.livre.titre;
                    document.getElementById('edit-auteur').value = data.livre.auteur;
                    document.getElementById('edit-maison_edition').value = data.livre.maison_edition;
                    document.getElementById('edit-nombre_exemplaire').value = data.livre.nombre_exemplaire;
                    document.getElementById('edit-description').value = data.livre.description;
                    
                    // Afficher la section de modification
                    showSection('modifier');
                }
            });
    }
    
    // Supprimer un livre
    function deleteBook(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce livre ? Cette action est irréversible.')) {
            fetch('process_book.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=delete&id=' + id
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Livre supprimé avec succès !');
                    location.reload();
                } else {
                    alert('Erreur : ' + data.message);
                }
            });
        }
    }
    
    // Gestion du formulaire d'ajout
    document.getElementById('form-add-book').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('process_book.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Livre ajouté avec succès !');
                location.reload();
            } else {
                alert('Erreur : ' + data.message);
            }
        });
    });
    
    // Gestion du formulaire de modification
    document.getElementById('form-edit-book').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('process_book.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Livre modifié avec succès !');
                location.reload();
            } else {
                alert('Erreur : ' + data.message);
            }
        });
    });
    </script>
</body>
</html>