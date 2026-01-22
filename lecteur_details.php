<?php
$page_title = "Détails du lecteur";
require_once 'inc/header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: wishlist.php');
    exit();
}

$lecteur_id = intval($_GET['id']);

try {
    // Récupérer les infos du lecteur
    $stmt = $pdo->prepare("
        SELECT id, nom, prenom, email, date_inscription 
        FROM lecteurs 
        WHERE id = ?
    ");
    $stmt->execute([$lecteur_id]);
    $lecteur = $stmt->fetch();
    
    if (!$lecteur) {
        die("<div class='error'>Lecteur non trouvé.</div>");
    }
    
    // Récupérer les livres de ce lecteur
    $stmt_livres = $pdo->prepare("
        SELECT 
            b.id as livre_id,
            b.titre,
            b.auteur,
            b.maison_edition,
            b.nombre_exemplaire,
            ll.date_emprunt,
            ll.date_retour,
            DATEDIFF(ll.date_retour, CURDATE()) as jours_restants,
            CASE 
                WHEN ll.date_retour IS NULL THEN 'en_cours'
                WHEN CURDATE() > ll.date_retour THEN 'en_retard'
                ELSE 'a_rendre'
            END as statut
        FROM liste_lecture ll
        JOIN livres b ON ll.id_livre = b.id
        WHERE ll.id_lecteur = ?
        ORDER BY ll.date_emprunt DESC
    ");
    $stmt_livres->execute([$lecteur_id]);
    $livres = $stmt_livres->fetchAll();
    
    // Statistiques
    $total_livres = count($livres);
    $en_retard = array_filter($livres, fn($l) => $l['statut'] == 'en_retard');
    $a_rendre = array_filter($livres, fn($l) => $l['statut'] == 'a_rendre');
    
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<div class="lecteur-detail-container">
    <div class="breadcrumb">
        <a href="wishlist.php">← Retour aux listes de lecture</a>
    </div>
    
    <div class="lecteur-profile">
        <div class="profile-header">
            <div class="profile-avatar">
                <?= strtoupper(substr($lecteur['prenom'], 0, 1) . substr($lecteur['nom'], 0, 1)) ?>
            </div>
            <div class="profile-info">
                <h1><?= htmlspecialchars($lecteur['prenom']) ?> <?= htmlspecialchars($lecteur['nom']) ?></h1>
                <p class="profile-email">📧 <?= htmlspecialchars($lecteur['email']) ?></p>
                <p class="profile-date">
                    Inscrit le : <?= date('d/m/Y', strtotime($lecteur['date_inscription'])) ?>
                    (il y a <?= floor((time() - strtotime($lecteur['date_inscription'])) / (60*60*24)) ?> jours)
                </p>
            </div>
        </div>
        
        <div class="profile-stats">
            <div class="stat-card">
                <div class="stat-number"><?= $total_livres ?></div>
                <div class="stat-label">Livres empruntés</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($a_rendre) ?></div>
                <div class="stat-label">À rendre</div>
            </div>
            <div class="stat-card">
                <div class="stat-number <?= count($en_retard) > 0 ? 'warning' : '' ?>">
                    <?= count($en_retard) ?>
                </div>
                <div class="stat-label">En retard</div>
            </div>
        </div>
    </div>
    
    <div class="livres-section">
        <h2>Livres empruntés (<?= $total_livres ?>)</h2>
        
        <?php if ($total_livres > 0): ?>
            <div class="livres-actions">
                <button class="btn-filter active" data-filter="all">Tous (<?= $total_livres ?>)</button>
                <button class="btn-filter" data-filter="a_rendre">À rendre (<?= count($a_rendre) ?>)</button>
                <button class="btn-filter" data-filter="en_retard">En retard (<?= count($en_retard) ?>)</button>
                <button class="btn-filter" data-filter="en_cours">En cours</button>
            </div>
            
            <div class="livres-table-container">
                <table class="livres-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Éditeur</th>
                            <th>Date emprunt</th>
                            <th>Date retour</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($livres as $livre): ?>
                            <tr class="livre-row" data-statut="<?= $livre['statut'] ?>">
                                <td>
                                    <strong><?= htmlspecialchars($livre['titre']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($livre['auteur']) ?></td>
                                <td><?= htmlspecialchars($livre['maison_edition']) ?></td>
                                <td><?= date('d/m/Y', strtotime($livre['date_emprunt'])) ?></td>
                                <td>
                                    <?php if ($livre['date_retour']): ?>
                                        <?= date('d/m/Y', strtotime($livre['date_retour'])) ?>
                                        <?php if ($livre['jours_restants'] < 0): ?>
                                            <br><small>(<?= abs($livre['jours_restants']) ?> jours de retard)</small>
                                        <?php elseif ($livre['jours_restants'] > 0): ?>
                                            <br><small>(<?= $livre['jours_restants'] ?> jours restants)</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <em>Non défini</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statut_classes = [
                                        'en_cours' => 'statut-en-cours',
                                        'a_rendre' => 'statut-a-rendre',
                                        'en_retard' => 'statut-en-retard'
                                    ];
                                    $statut_text = [
                                        'en_cours' => 'En cours',
                                        'a_rendre' => 'À rendre',
                                        'en_retard' => 'En retard'
                                    ];
                                    ?>
                                    <span class="statut-badge <?= $statut_classes[$livre['statut']] ?>">
                                        <?= $statut_text[$livre['statut']] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="book.php?id=<?= $livre['livre_id'] ?>" class="btn-action-small">
                                        Voir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Ce lecteur n'a pas encore emprunté de livres.</p>
                <a href="index.php" class="btn-primary">Explorer les livres</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .lecteur-detail-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .breadcrumb {
        margin-bottom: 2rem;
    }
    
    .breadcrumb a {
        color: #4a6fa5;
        text-decoration: none;
        font-weight: 600;
    }
    
    .breadcrumb a:hover {
        text-decoration: underline;
    }
    
    .lecteur-profile {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 2rem;
    }
    
    .profile-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #4a6fa5, #3a5a8a);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        flex-shrink: 0;
    }
    
    .profile-info h1 {
        margin: 0 0 10px 0;
        color: #2c3e50;
    }
    
    .profile-email {
        margin: 0 0 5px 0;
        color: #666;
    }
    
    .profile-date {
        margin: 0;
        color: #888;
        font-size: 0.9rem;
    }
    
    .profile-stats {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    
    .profile-stats .stat-card {
        flex: 1;
        min-width: 150px;
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        text-align: center;
        border: 1px solid #eee;
    }
    
    .profile-stats .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #4a6fa5;
        margin-bottom: 10px;
    }
    
    .profile-stats .stat-number.warning {
        color: #e74c3c;
    }
    
    .profile-stats .stat-label {
        color: #666;
        font-size: 0.9rem;
    }
    
    .livres-section {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    
    .livres-section h2 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        padding-bottom: 10px;
        border-bottom: 2px solid #4a6fa5;
    }
    
    .livres-actions {
        display: flex;
        gap: 10px;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }
    
    .btn-filter {
        padding: 8px 16px;
        background: #f1f1f1;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        font-weight: 600;
        color: #666;
        transition: all 0.3s;
    }
    
    .btn-filter:hover,
    .btn-filter.active {
        background: #4a6fa5;
        color: white;
    }
    
    .livres-table-container {
        overflow-x: auto;
    }
    
    .livres-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .livres-table thead {
        background: #f8f9fa;
    }
    
    .livres-table th {
        padding: 12px 15px;
        text-align: left;
        color: #2c3e50;
        font-weight: 600;
        border-bottom: 2px solid #4a6fa5;
    }
    
    .livres-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }
    
    .livres-table tbody tr:hover {
        background: #f9f9f9;
    }
    
    .statut-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .statut-en-cours {
        background: #d4edda;
        color: #155724;
    }
    
    .statut-a-rendre {
        background: #fff3cd;
        color: #856404;
    }
    
    .statut-en-retard {
        background: #f8d7da;
        color: #721c24;
    }
    
    .btn-action-small {
        display: inline-block;
        background: #4a6fa5;
        color: white;
        padding: 5px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        transition: background 0.3s;
    }
    
    .btn-action-small:hover {
        background: #3a5a8a;
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #666;
    }
    
    .empty-state .btn-primary {
        margin-top: 1rem;
    }
    
    /* Masquer les lignes par filtrage */
    .livre-row.hidden {
        display: none;
    }
    
    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        
        .profile-stats .stat-card {
            min-width: 100px;
        }
        
        .livres-table {
            font-size: 0.9rem;
        }
        
        .livres-table th,
        .livres-table td {
            padding: 8px 10px;
        }
    }
</style>

<script>
// Filtrage des livres par statut
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.btn-filter');
    const livreRows = document.querySelectorAll('.livre-row');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Retirer la classe active de tous les boutons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Ajouter la classe active au bouton cliqué
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            // Filtrer les lignes
            livreRows.forEach(row => {
                if (filter === 'all' || row.getAttribute('data-statut') === filter) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        });
    });
});
</script>

<?php require_once 'inc/footer.php'; ?>