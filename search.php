<?php
// DÉBUT : Tout le traitement PHP AVANT tout HTML
require_once 'inc/config.php';

// Récupérer le terme de recherche
$search_term = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($search_term)) {
    header('Location: index.php');
    exit();
}

// Rechercher dans la base de données
try {
    $search_like = "%$search_term%";
    $stmt = $pdo->prepare("
        SELECT * FROM livres 
        WHERE titre LIKE ? 
        OR auteur LIKE ? 
        OR description LIKE ?
        ORDER BY titre
    ");
    $stmt->execute([$search_like, $search_like, $search_like]);
    $livres = $stmt->fetchAll();
    
    $nombre_resultats = count($livres);
} catch (PDOException $e) {
    die("Erreur lors de la recherche : " . $e->getMessage());
}

// MAINTENANT on peut inclure le header et afficher le HTML
$page_title = "Recherche";
require_once 'inc/header.php';
?>

<div class="search-results-container">
    <div class="search-header">
        <h1>Résultats de recherche</h1>
        <p class="search-info">
            Recherche : "<strong><?= htmlspecialchars($search_term) ?></strong>"
            <span class="results-count"><?= $nombre_resultats ?> livre(s) trouvé(s)</span>
        </p>
        
        <form action="search.php" method="GET" class="search-bar">
            <input type="text" name="q" value="<?= htmlspecialchars($search_term) ?>" placeholder="Rechercher un livre..." required>
            <button type="submit" class="btn">🔍 Rechercher</button>
        </form>
    </div>
    
    <?php if ($nombre_resultats > 0): ?>
        <div class="books-grid">
            <?php foreach ($livres as $livre): ?>
                <div class="book-card">
                    <div class="book-card-header">
                        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                        <span class="book-availability">
                            <?= $livre['nombre_exemplaire'] > 0 ? '📚 Disponible' : '⏳ Indisponible' ?>
                            <small>(<?= $livre['nombre_exemplaire'] ?> ex.)</small>
                        </span>
                    </div>
                    
                    <div class="book-card-body">
                        <p class="book-author">
                            <strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?>
                        </p>
                        
                        <?php if (!empty($livre['description'])): ?>
                            <p class="book-description">
                                <?= nl2br(htmlspecialchars(substr($livre['description'], 0, 150))) ?>
                                <?= strlen($livre['description']) > 150 ? '...' : '' ?>
                            </p>
                        <?php endif; ?>
                        
                        <p class="book-publisher">
                            <strong>Éditeur :</strong> <?= htmlspecialchars($livre['maison_edition']) ?>
                        </p>
                    </div>
                    
                    <div class="book-card-footer">
                        <?php if (lecteur_est_enregistre()): ?>
                            <a href="book.php?id=<?= $livre['id'] ?>" class="btn">Voir détails</a>
                        <?php else: ?>
                            <a href="enregistrement.php" class="btn">Voir détails</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-results">
            <div class="no-results-icon">🔍</div>
            <h2>Aucun livre trouvé</h2>
            <p>Aucun livre ne correspond à votre recherche "<?= htmlspecialchars($search_term) ?>"</p>
            <p>Suggestions :</p>
            <ul>
                <li>Vérifiez l'orthographe</li>
                <li>Utilisez des termes plus généraux</li>
                <li>Essayez de rechercher par auteur</li>
            </ul>
            <a href="index.php" class="btn">← Retour à l'accueil</a>
        </div>
    <?php endif; ?>
</div>

<style>
    .search-results-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .search-header {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .search-header h1 {
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .search-info {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
    }
    
    .results-count {
        background: #4a6fa5;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        margin-left: 10px;
    }
    
    .search-bar {
        display: flex;
        gap: 10px;
    }
    
    .search-bar input {
        flex: 1;
        padding: 12px 20px;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 16px;
        transition: border-color 0.3s;
    }
    
    .search-bar input:focus {
        border-color: #4a6fa5;
        outline: none;
        box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.2);
    }
    
    .search-bar button {
        background: #4a6fa5;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: background 0.3s;
    }
    
    .search-bar button:hover {
        background: #3a5a8a;
    }
    
    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .book-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }
    
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    
    .book-card-header {
        background: #f8f9fa;
        padding: 1rem;
        border-bottom: 1px solid #eee;
    }
    
    .book-card-header h3 {
        color: #2c3e50;
        margin: 0 0 8px 0;
        font-size: 1.2rem;
    }
    
    .book-availability {
        font-size: 0.9rem;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .book-card-body {
        padding: 1rem;
        flex-grow: 1;
    }
    
    .book-author {
        color: #4a6fa5;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .book-description {
        color: #555;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 10px;
    }
    
    .book-publisher {
        color: #777;
        font-size: 0.9rem;
        margin-bottom: 0;
    }
    
    .book-card-footer {
        padding: 1rem;
        background: #f8f9fa;
        border-top: 1px solid #eee;
    }
    
    .no-results {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    
    .no-results-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .no-results h2 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    
    .no-results p {
        color: #666;
        margin-bottom: 1rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .no-results ul {
        text-align: left;
        display: inline-block;
        color: #666;
        margin-bottom: 2rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .books-grid {
            grid-template-columns: 1fr;
        }
        
        .search-bar {
            flex-direction: column;
        }
    }
</style>

<?php require_once 'inc/footer.php'; ?>