<?php
// Vérifier que l'utilisateur est enregistré
require_once 'inc/config.php';
verifier_enregistrement_pour_action("voir votre liste personnelle");

$page_title = "Ma liste de lecture";
require_once 'inc/header.php';

try {
    // Récupérer les livres de l'utilisateur connecté
    $stmt = $pdo->prepare("
        SELECT 
            b.id as livre_id,
            b.titre,
            b.auteur,
            b.description,
            b.maison_edition,
            b.nombre_exemplaire,
            ll.id as liste_id,
            ll.date_emprunt,
            ll.date_retour,
            DATEDIFF(ll.date_retour, CURDATE()) as jours_restants
        FROM liste_lecture ll
        JOIN livres b ON ll.id_livre = b.id
        WHERE ll.id_lecteur = ?
        ORDER BY ll.date_emprunt DESC
    ");
    $stmt->execute([$_SESSION['lecteur_id']]);
    $livres = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<div class="my-wishlist-container">
    <div class="page-header">
        <h1>📖 Ma liste de lecture</h1>
        <p class="welcome-message">
            Bonjour <strong><?= htmlspecialchars($_SESSION['lecteur_prenom']) ?></strong>, 
            voici les livres que vous avez ajoutés à votre liste.
        </p>
        
        <div class="header-actions">
            <a href="index.php" class="btn-secondary">+ Ajouter d'autres livres</a>
            <a href="wishlist.php" class="btn-secondary">Voir toutes les listes</a>
        </div>
    </div>
    
    <?php if (count($livres) > 0): ?>
        <div class="stats">
            <div class="stat">
                <span class="stat-number"><?= count($livres) ?></span>
                <span class="stat-label">livres au total</span>
            </div>
            <?php
            $livres_en_retard = array_filter($livres, fn($l) => $l['jours_restants'] < 0);
            if (count($livres_en_retard) > 0): ?>
                <div class="stat warning">
                    <span class="stat-number"><?= count($livres_en_retard) ?></span>
                    <span class="stat-label">livres en retard</span>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="livres-list">
            <?php foreach ($livres as $livre): ?>
                <div class="livre-card">
                    <div class="livre-main">
                        <div class="livre-info">
                            <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                            <p class="livre-auteur"><?= htmlspecialchars($livre['auteur']) ?></p>
                            <p class="livre-editeur">Éditeur : <?= htmlspecialchars($livre['maison_edition']) ?></p>
                            
                            <?php if (!empty($livre['description'])): ?>
                                <p class="livre-description">
                                    <?= nl2br(htmlspecialchars(substr($livre['description'], 0, 200))) ?>
                                    <?= strlen($livre['description']) > 200 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="livre-dates">
                            <div class="date-item">
                                <span class="date-label">Emprunté le :</span>
                                <span class="date-value"><?= date('d/m/Y', strtotime($livre['date_emprunt'])) ?></span>
                            </div>
                            <div class="date-item">
                                <span class="date-label">À rendre le :</span>
                                <span class="date-value <?= $livre['jours_restants'] < 0 ? 'late' : '' ?>">
                                    <?= $livre['date_retour'] ? date('d/m/Y', strtotime($livre['date_retour'])) : 'Non défini' ?>
                                    <?php if ($livre['jours_restants'] < 0): ?>
                                        <span class="late-badge">(En retard de <?= abs($livre['jours_restants']) ?> jours)</span>
                                    <?php elseif ($livre['jours_restants'] > 0): ?>
                                        <span class="remaining-badge">(<?= $livre['jours_restants'] ?> jours restants)</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="livre-actions">
                        <a href="book.php?id=<?= $livre['livre_id'] ?>" class="btn-action">Voir détails</a>
                        <form action="process_wishlist.php" method="POST" class="remove-form">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="liste_id" value="<?= $livre['liste_id'] ?>">
                            <button type="submit" class="btn-remove" onclick="return confirm('Retirer ce livre de votre liste ?')">
                                Retirer
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h2>Votre liste est vide</h2>
            <p>Vous n'avez pas encore ajouté de livres à votre liste de lecture.</p>
            <a href="index.php" class="btn-primary">Explorer les livres</a>
        </div>
    <?php endif; ?>
</div>

<style>
    .my-wishlist-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .page-header {
        background: linear-gradient(135deg, #4a6fa5, #3a5a8a);
        color: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
    }
    
    .page-header h1 {
        margin: 0 0 10px 0;
        font-size: 2rem;
    }
    
    .welcome-message {
        margin: 0 0 1.5rem 0;
        opacity: 0.9;
    }
    
    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .btn-secondary {
        background: rgba(255,255,255,0.2);
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.3s;
        border: 1px solid rgba(255,255,255,0.3);
    }
    
    .btn-secondary:hover {
        background: rgba(255,255,255,0.3);
    }
    
    .stats {
        display: flex;
        gap: 20px;
        margin-bottom: 2rem;
    }
    
    .stat {
        background: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .stat.warning {
        border-left: 4px solid #e74c3c;
    }
    
    .stat-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #4a6fa5;
    }
    
    .stat.warning .stat-number {
        color: #e74c3c;
    }
    
    .stat-label {
        color: #666;
    }
    
    .livres-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .livre-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .livre-main {
        padding: 1.5rem;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }
    
    @media (max-width: 768px) {
        .livre-main {
            grid-template-columns: 1fr;
        }
    }
    
    .livre-info h3 {
        margin: 0 0 10px 0;
        color: #2c3e50;
    }
    
    .livre-auteur {
        color: #4a6fa5;
        font-weight: 600;
        margin: 0 0 10px 0;
    }
    
    .livre-editeur {
        color: #666;
        margin: 0 0 15px 0;
        font-size: 0.9rem;
    }
    
    .livre-description {
        color: #555;
        line-height: 1.6;
        font-size: 0.95rem;
    }
    
    .livre-dates {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .date-item {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 6px;
    }
    
    .date-label {
        display: block;
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 5px;
    }
    
    .date-value {
        font-weight: 600;
        color: #333;
    }
    
    .date-value.late {
        color: #e74c3c;
    }
    
    .late-badge, .remaining-badge {
        display: block;
        font-size: 0.8rem;
        font-weight: normal;
        margin-top: 5px;
    }
    
    .late-badge {
        color: #e74c3c;
    }
    
    .remaining-badge {
        color: #27ae60;
    }
    
    .livre-actions {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-top: 1px solid #eee;
        display: flex;
        gap: 10px;
    }
    
    .btn-action {
        flex: 1;
        background: #4a6fa5;
        color: white;
        padding: 10px;
        text-align: center;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        transition: background 0.3s;
    }
    
    .btn-action:hover {
        background: #3a5a8a;
    }
    
    .remove-form {
        flex-shrink: 0;
    }
    
    .btn-remove {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.3s;
    }
    
    .btn-remove:hover {
        background: #c0392b;
    }
    
    .empty-state {
        background: white;
        padding: 4rem 2rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        text-align: center;
    }
    
    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .empty-state h2 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    
    .empty-state p {
        color: #666;
        margin-bottom: 2rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .btn-primary {
        display: inline-block;
        background: #4a6fa5;
        color: white;
        padding: 12px 30px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
    }
    
    .btn-primary:hover {
        background: #3a5a8a;
    }
</style>

<?php require_once 'inc/footer.php'; ?>
<?php
// Vérifier que l'utilisateur est enregistré
require_once 'inc/config.php';
verifier_enregistrement_pour_action("voir votre liste personnelle");

$page_title = "Ma liste de lecture";
require_once 'inc/header.php';

try {
    // Récupérer les livres de l'utilisateur connecté
    $stmt = $pdo->prepare("
        SELECT 
            b.id as livre_id,
            b.titre,
            b.auteur,
            b.maison_edition,
            ll.id as liste_id,
            ll.date_emprunt,
            ll.date_retour,
            DATEDIFF(ll.date_retour, CURDATE()) as jours_restants
        FROM liste_lecture ll
        JOIN livres b ON ll.id_livre = b.id
        WHERE ll.id_lecteur = ?
        ORDER BY ll.date_retour ASC
    ");
    $stmt->execute([$_SESSION['lecteur_id']]);
    $livres = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die("<div class='container'><div class='alert alert-error'>Erreur : " . $e->getMessage() . "</div></div>");
}
?>

<div class="container">
    <div class="page-header">
        <h1>📖 Ma liste de lecture</h1>
        <p class="welcome-message">
            Bonjour <strong><?= htmlspecialchars($_SESSION['lecteur_prenom']) ?></strong>, 
            voici les livres que vous avez empruntés.
        </p>
        
        <div class="header-actions">
            <a href="index.php" class="btn btn-secondary">Explorer plus de livres</a>
            <a href="wishlist.php" class="btn btn-secondary">Voir toutes les listes</a>
        </div>
    </div>
    
    <?php if (count($livres) > 0): ?>
        <div class="stats">
            <div class="stat">
                <span class="stat-number"><?= count($livres) ?></span>
                <span class="stat-label">livres empruntés</span>
            </div>
            <?php
            $livres_en_retard = array_filter($livres, fn($l) => $l['jours_restants'] < 0);
            if (count($livres_en_retard) > 0): ?>
                <div class="stat warning">
                    <span class="stat-number"><?= count($livres_en_retard) ?></span>
                    <span class="stat-label">livres en retard</span>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="livres-list">
            <?php foreach ($livres as $livre): ?>
                <div class="livre-card <?= $livre['jours_restants'] < 0 ? 'late' : '' ?>">
                    <div class="livre-main">
                        <div class="livre-info">
                            <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                            <p class="livre-auteur"><?= htmlspecialchars($livre['auteur']) ?></p>
                            <p class="livre-editeur">Éditeur : <?= htmlspecialchars($livre['maison_edition']) ?></p>
                        </div>
                        
                        <div class="livre-dates">
                            <div class="date-item">
                                <span class="date-label">Emprunté le :</span>
                                <span class="date-value"><?= date('d/m/Y', strtotime($livre['date_emprunt'])) ?></span>
                            </div>
                            <div class="date-item">
                                <span class="date-label">À rendre le :</span>
                                <span class="date-value <?= $livre['jours_restants'] < 0 ? 'late' : '' ?>">
                                    <?= date('d/m/Y', strtotime($livre['date_retour'])) ?>
                                    <?php if ($livre['jours_restants'] < 0): ?>
                                        <span class="late-badge">(En retard de <?= abs($livre['jours_restants']) ?> jours)</span>
                                    <?php elseif ($livre['jours_restants'] <= 3): ?>
                                        <span class="warning-badge">(<?= $livre['jours_restants'] ?> jours restants)</span>
                                    <?php else: ?>
                                        <span class="ok-badge">(<?= $livre['jours_restants'] ?> jours restants)</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="livre-actions">
                        <a href="book.php?id=<?= $livre['livre_id'] ?>" class="btn btn-primary">Voir détails</a>
                        <form action="process_wishlist.php" method="POST" class="remove-form">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="book_id" value="<?= $livre['livre_id'] ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Retirer ce livre de votre liste ?')">
                                Rendre le livre
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h2>Votre liste est vide</h2>
            <p>Vous n'avez pas encore emprunté de livres.</p>
            <a href="index.php" class="btn btn-primary">Explorer les livres</a>
        </div>
    <?php endif; ?>
</div>

<style>
    .page-header {
        background: linear-gradient(135deg, #4a6fa5, #3a5a8a);
        color: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
    }
    
    .page-header h1 {
        margin: 0 0 10px 0;
        font-size: 2rem;
    }
    
    .welcome-message {
        margin: 0 0 1.5rem 0;
        opacity: 0.9;
    }
    
    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .stats {
        display: flex;
        gap: 20px;
        margin-bottom: 2rem;
    }
    
    .stat {
        background: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .stat.warning {
        border-left: 4px solid #e74c3c;
    }
    
    .stat-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #4a6fa5;
    }
    
    .stat.warning .stat-number {
        color: #e74c3c;
    }
    
    .stat-label {
        color: #666;
    }
    
    .livres-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .livre-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .livre-card.late {
        border-left: 4px solid #e74c3c;
    }
    
    .livre-main {
        padding: 1.5rem;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }
    
    @media (max-width: 768px) {
        .livre-main {
            grid-template-columns: 1fr;
        }
    }
    
    .livre-info h3 {
        margin: 0 0 10px 0;
        color: #2c3e50;
    }
    
    .livre-auteur {
        color: #4a6fa5;
        font-weight: 600;
        margin: 0 0 10px 0;
    }
    
    .livre-editeur {
        color: #666;
        margin: 0 0 15px 0;
        font-size: 0.9rem;
    }
    
    .livre-dates {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .date-item {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 6px;
    }
    
    .date-label {
        display: block;
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 5px;
    }
    
    .date-value {
        font-weight: 600;
        color: #333;
    }
    
    .date-value.late {
        color: #e74c3c;
    }
    
    .late-badge, .warning-badge, .ok-badge {
        display: block;
        font-size: 0.8rem;
        font-weight: normal;
        margin-top: 5px;
    }
    
    .late-badge {
        color: #e74c3c;
    }
    
    .warning-badge {
        color: #e67e22;
    }
    
    .ok-badge {
        color: #27ae60;
    }
    
    .livre-actions {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-top: 1px solid #eee;
        display: flex;
        gap: 10px;
    }
    
    .livre-actions .btn {
        flex: 1;
    }
    
    .empty-state {
        background: white;
        padding: 4rem 2rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        text-align: center;
    }
    
    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .empty-state h2 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    
    .empty-state p {
        color: #666;
        margin-bottom: 2rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
</style>

<?php require_once 'inc/footer.php'; ?>