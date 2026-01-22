<?php
$page_title = "Listes de lecture";
require_once 'inc/header.php';

try {
    // Récupérer tous les lecteurs avec le nombre de livres dans leur liste
    $stmt = $pdo->query("
        SELECT 
            l.id, 
            l.nom, 
            l.prenom, 
            l.email,
            COUNT(ll.id) as nombre_livres,
            MAX(ll.date_emprunt) as dernier_emprunt
        FROM lecteurs l
        LEFT JOIN liste_lecture ll ON l.id = ll.id_lecteur
        GROUP BY l.id
        ORDER BY l.nom, l.prenom
    ");
    $lecteurs = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<div class="container">
    <h1>Listes de lecture des lecteurs</h1>
    <p class="page-description">
        Consultez les livres empruntés par chaque lecteur de la bibliothèque.
        <?php if (lecteur_est_enregistre()): ?>
            <br><strong>Votre liste :</strong> <a href="my_wishlist.php">Voir ma liste personnelle</a>
        <?php endif; ?>
    </p>
    
    <?php if (count($lecteurs) > 0): ?>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= count($lecteurs) ?></div>
                <div class="stat-label">Lecteurs inscrits</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?= array_sum(array_column($lecteurs, 'nombre_livres')) ?>
                </div>
                <div class="stat-label">Livres empruntés</div>
            </div>
        </div>
        
        <div class="lecteurs-grid">
            <?php foreach ($lecteurs as $lecteur): ?>
                <div class="lecteur-card">
                    <div class="lecteur-header">
                        <div class="lecteur-avatar">
                            <?= strtoupper(substr($lecteur['prenom'], 0, 1) . substr($lecteur['nom'], 0, 1)) ?>
                        </div>
                        <div class="lecteur-info">
                            <h3><?= htmlspecialchars($lecteur['prenom']) ?> <?= htmlspecialchars($lecteur['nom']) ?></h3>
                            <p class="lecteur-email"><?= htmlspecialchars($lecteur['email']) ?></p>
                        </div>
                        <div class="lecteur-stats">
                            <span class="livres-count">
                                <?= $lecteur['nombre_livres'] ?> livre(s)
                            </span>
                        </div>
                    </div>
                    
                    <?php if ($lecteur['nombre_livres'] > 0): ?>
                        <div class="lecteur-livres">
                            <h4>Livres empruntés :</h4>
                            <?php
                            // Récupérer les livres de ce lecteur
                            $stmt_livres = $pdo->prepare("
                                SELECT 
                                    b.titre,
                                    b.auteur,
                                    ll.date_emprunt,
                                    ll.date_retour
                                FROM liste_lecture ll
                                JOIN livres b ON ll.id_livre = b.id
                                WHERE ll.id_lecteur = ?
                                ORDER BY ll.date_emprunt DESC
                                LIMIT 3
                            ");
                            $stmt_livres->execute([$lecteur['id']]);
                            $livres = $stmt_livres->fetchAll();
                            ?>
                            
                            <div class="livres-list">
                                <?php foreach ($livres as $livre): ?>
                                    <div class="livre-item">
                                        <div class="livre-titre"><?= htmlspecialchars($livre['titre']) ?></div>
                                        <div class="livre-auteur"><?= htmlspecialchars($livre['auteur']) ?></div>
                                        <div class="livre-dates">
                                            Emprunté le : <?= date('d/m/Y', strtotime($livre['date_emprunt'])) ?>
                                            <?php if ($livre['date_retour']): ?>
                                                <br>À rendre le : <?= date('d/m/Y', strtotime($livre['date_retour'])) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if ($lecteur['nombre_livres'] > 3): ?>
                                <div class="more-livres">
                                    <a href="lecteur_detail.php?id=<?= $lecteur['id'] ?>">
                                        Voir les <?= $lecteur['nombre_livres'] - 3 ?> livre(s) supplémentaires
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-list">
                            <p>Aucun livre emprunté pour le moment.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>📚 Aucun lecteur inscrit</h2>
            <p>Il n'y a pas encore de lecteurs inscrits dans la bibliothèque.</p>
            <a href="enregistrement.php" class="btn btn-primary">Devenir le premier lecteur</a>
        </div>
    <?php endif; ?>
</div>

<style>
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    h1 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    
    .page-description {
        color: #666;
        margin-bottom: 2rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 6px;
        line-height: 1.6;
    }
    
    .page-description a {
        color: #4a6fa5;
        font-weight: 600;
        text-decoration: none;
    }
    
    .page-description a:hover {
        text-decoration: underline;
    }
    
    .stats {
        display: flex;
        gap: 20px;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }
    
    .stat-card {
        flex: 1;
        min-width: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        line-height: 1;
        margin-bottom: 10px;
    }
    
    .stat-label {
        font-size: 0.95rem;
        opacity: 0.9;
    }
    
    .lecteurs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
    }
    
    .lecteur-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .lecteur-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    
    .lecteur-header {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        background: #f8f9fa;
        border-bottom: 1px solid #eee;
        gap: 15px;
    }
    
    .lecteur-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #4a6fa5, #3a5a8a);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .lecteur-info {
        flex: 1;
    }
    
    .lecteur-info h3 {
        margin: 0 0 5px 0;
        color: #2c3e50;
        font-size: 1.2rem;
    }
    
    .lecteur-email {
        margin: 0;
        color: #666;
        font-size: 0.9rem;
        word-break: break-all;
    }
    
    .lecteur-stats {
        text-align: right;
        flex-shrink: 0;
    }
    
    .livres-count {
        display: block;
        background: #4a6fa5;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .lecteur-livres {
        padding: 1.5rem;
    }
    
    .lecteur-livres h4 {
        color: #2c3e50;
        margin: 0 0 1rem 0;
        font-size: 1rem;
        border-bottom: 1px solid #eee;
        padding-bottom: 0.5rem;
    }
    
    .livres-list {
        max-height: 250px;
        overflow-y: auto;
        padding-right: 10px;
    }
    
    .livre-item {
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .livre-item:last-child {
        border-bottom: none;
    }
    
    .livre-titre {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        font-size: 1rem;
    }
    
    .livre-auteur {
        font-size: 0.9rem;
        color: #4a6fa5;
        font-style: italic;
        margin-bottom: 8px;
    }
    
    .livre-dates {
        font-size: 0.8rem;
        color: #666;
        line-height: 1.4;
    }
    
    .more-livres {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #eee;
        text-align: center;
    }
    
    .more-livres a {
        color: #4a6fa5;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .more-livres a:hover {
        text-decoration: underline;
    }
    
    .empty-list {
        padding: 1.5rem;
        text-align: center;
        color: #999;
        font-style: italic;
        background: #fafafa;
        margin: 0 1.5rem 1.5rem;
        border-radius: 6px;
    }
    
    .empty-state {
        background: white;
        padding: 4rem 2rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        text-align: center;
        margin-top: 2rem;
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
    
    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #4a6fa5;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s;
        text-decoration: none;
        font-size: 1rem;
    }
    
    .btn:hover {
        background: #3a5a8a;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        text-decoration: none;
        color: white;
    }
    
    .btn-primary {
        background: #4a6fa5;
    }
    
    /* Scrollbar personnalisée */
    .livres-list::-webkit-scrollbar {
        width: 6px;
    }
    
    .livres-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .livres-list::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }
    
    .livres-list::-webkit-scrollbar-thumb:hover {
        background: #aaa;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .lecteurs-grid {
            grid-template-columns: 1fr;
        }
        
        .lecteur-header {
            flex-direction: column;
            text-align: center;
        }
        
        .lecteur-stats {
            text-align: center;
            margin-top: 10px;
        }
        
        .stats {
            flex-direction: column;
        }
        
        .stat-card {
            min-width: 100%;
        }
        
        .livre-dates {
            font-size: 0.75rem;
        }
    }
</style>

<?php require_once 'inc/footer.php'; ?>