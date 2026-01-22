<?php
require_once 'inc/config.php';

// Seuls les utilisateurs enregistrés peuvent gérer leur liste
verifier_enregistrement_pour_action("gérer votre liste de lecture");

// Vérifier la méthode
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// Récupérer l'action
$action = $_POST['action'] ?? '';
$livre_id = isset($_POST['book_id']) ? intval($_POST['book_id']) : 0;
$liste_id = isset($_POST['liste_id']) ? intval($_POST['liste_id']) : 0;

$lecteur_id = $_SESSION['lecteur_id'];

try {
    switch ($action) {
        case 'add':
            // Vérifier si le livre existe
            $stmt = $pdo->prepare("SELECT id FROM livres WHERE id = ?");
            $stmt->execute([$livre_id]);
            if (!$stmt->fetch()) {
                $_SESSION['error'] = "Livre non trouvé.";
                header('Location: index.php');
                exit();
            }
            
            // Vérifier si déjà dans la liste
            $stmt = $pdo->prepare("SELECT id FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
            $stmt->execute([$livre_id, $lecteur_id]);
            if ($stmt->fetch()) {
                $_SESSION['error'] = "Ce livre est déjà dans votre liste.";
                header("Location: book.php?id=$livre_id");
                exit();
            }
            
            // Vérifier la disponibilité
            $stmt = $pdo->prepare("SELECT nombre_exemplaire FROM livres WHERE id = ?");
            $stmt->execute([$livre_id]);
            $livre = $stmt->fetch();
            
            if ($livre['nombre_exemplaire'] <= 0) {
                $_SESSION['error'] = "Ce livre n'est plus disponible.";
                header("Location: book.php?id=$livre_id");
                exit();
            }
            
            // Ajouter à la liste (date_retour = aujourd'hui + 14 jours)
            $date_retour = date('Y-m-d', strtotime('+14 days'));
            $stmt = $pdo->prepare("
                INSERT INTO liste_lecture (id_livre, id_lecteur, date_retour) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$livre_id, $lecteur_id, $date_retour]);
            
            // Décrémenter le nombre d'exemplaires disponibles
            $stmt = $pdo->prepare("UPDATE livres SET nombre_exemplaire = nombre_exemplaire - 1 WHERE id = ?");
            $stmt->execute([$livre_id]);
            
            $_SESSION['success'] = "Livre ajouté à votre liste de lecture.";
            break;
            
        case 'remove':
            // Vérifier que cette entrée appartient bien au lecteur
            $stmt = $pdo->prepare("SELECT id_livre FROM liste_lecture WHERE id = ? AND id_lecteur = ?");
            $stmt->execute([$liste_id, $lecteur_id]);
            $liste = $stmt->fetch();
            
            if (!$liste) {
                $_SESSION['error'] = "Entrée non trouvée ou non autorisée.";
                header('Location: my_wishlist.php');
                exit();
            }
            
            // Supprimer de la liste
            $stmt = $pdo->prepare("DELETE FROM liste_lecture WHERE id = ?");
            $stmt->execute([$liste_id]);
            
            // Réincrémenter le nombre d'exemplaires disponibles
            $stmt = $pdo->prepare("UPDATE livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id = ?");
            $stmt->execute([$liste['id_livre']]);
            
            $_SESSION['success'] = "Livre retiré de votre liste.";
            break;
            
        default:
            $_SESSION['error'] = "Action non valide.";
            break;
    }
    
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur : " . $e->getMessage();
}

// Rediriger vers la page précédente ou la liste personnelle
if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('Location: my_wishlist.php');
}
exit();
?>
<?php
// Vérifier que l'utilisateur est enregistré pour voir les détails complets
require_once 'inc/config.php';
verifier_enregistrement_pour_action("voir les détails complets de ce livre");

$page_title = "Détails du livre";
require_once 'inc/header.php';

// Vérifier que l'ID du livre est présent
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$livre_id = intval($_GET['id']);

// Récupérer les informations du livre
try {
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$livre_id]);
    $livre = $stmt->fetch();
    
    if (!$livre) {
        die("<div class='container'><div class='alert alert-error'>Livre non trouvé.</div></div>");
    }
    
} catch (PDOException $e) {
    die("<div class='container'><div class='alert alert-error'>Erreur : " . $e->getMessage() . "</div></div>");
}
?>

<div class="container">
    <div class="breadcrumb">
        <a href="javascript:history.back()">← Retour</a>
    </div>
    
    <div class="book-detail">
        <div class="book-header">
            <h1><?= htmlspecialchars($livre['titre']) ?></h1>
            <div class="book-meta">
                <span class="availability <?= $livre['nombre_exemplaire'] > 0 ? 'available' : 'unavailable' ?>">
                    <?= $livre['nombre_exemplaire'] > 0 ? '📚 Disponible' : '⏳ Indisponible' ?>
                    <span class="count">(<?= $livre['nombre_exemplaire'] ?> exemplaire(s))</span>
                </span>
            </div>
        </div>
        
        <div class="book-content">
            <div class="book-info">
                <div class="info-section">
                    <h2>Informations</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Auteur :</strong>
                            <span><?= htmlspecialchars($livre['auteur']) ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Maison d'édition :</strong>
                            <span><?= htmlspecialchars($livre['maison_edition']) ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Exemplaires disponibles :</strong>
                            <span><?= $livre['nombre_exemplaire'] ?></span>
                        </div>
                        <div class="info-item">
                            <strong>ID du livre :</strong>
                            <span>#<?= $livre['id'] ?></span>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($livre['description'])): ?>
                    <div class="description-section">
                        <h2>Description</h2>
                        <div class="description-content">
                            <?= nl2br(htmlspecialchars($livre['description'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="book-actions">
                <div class="actions-card">
                    <h3>Actions</h3>
                    
                    <?php
                    // Vérifier si ce livre est déjà dans la liste de lecture de l'utilisateur
                    $stmt = $pdo->prepare("
                        SELECT id FROM liste_lecture 
                        WHERE id_livre = ? AND id_lecteur = ?
                    ");
                    $stmt->execute([$livre_id, $_SESSION['lecteur_id']]);
                    $dans_liste = $stmt->fetch() ? true : false;
                    ?>
                    
                    <?php if ($dans_liste): ?>
                        <div class="action-status">
                            <p class="success">✅ Ce livre est dans votre liste de lecture</p>
                            <form action="process_wishlist.php" method="POST">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="book_id" value="<?= $livre['id'] ?>">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Retirer ce livre de votre liste ?')">
                                    Retirer de ma liste
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <?php if ($livre['nombre_exemplaire'] > 0): ?>
                            <form action="process_wishlist.php" method="POST" class="add-to-list-form">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="book_id" value="<?= $livre['id'] ?>">
                                <button type="submit" class="btn btn-success">
                                    + Ajouter à ma liste de lecture
                                </button>
                                <p class="action-hint">
                                    Ce livre sera enregistré dans votre espace personnel pour 14 jours
                                </p>
                            </form>
                        <?php else: ?>
                            <div class="action-status">
                                <p class="warning">⏳ Ce livre n'est actuellement pas disponible</p>
                                <p>Il a été emprunté par d'autres lecteurs. Réessayez plus tard.</p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb {
        margin-bottom: 1rem;
    }
    
    .breadcrumb a {
        color: #4a6fa5;
        text-decoration: none;
        font-weight: 600;
    }
    
    .breadcrumb a:hover {
        text-decoration: underline;
    }
    
    .book-detail {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    
    .book-header h1 {
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .book-meta {
        margin-bottom: 2rem;
    }
    
    .availability {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .available {
        background: #d4edda;
        color: #155724;
    }
    
    .unavailable {
        background: #f8d7da;
        color: #721c24;
    }
    
    .count {
        font-weight: normal;
        opacity: 0.9;
    }
    
    .book-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }
    
    @media (max-width: 992px) {
        .book-content {
            grid-template-columns: 1fr;
        }
    }
    
    .book-info {
        background: white;
    }
    
    .info-section {
        margin-bottom: 2rem;
    }
    
    .info-section h2 {
        color: #2c3e50;
        border-bottom: 2px solid #4a6fa5;
        padding-bottom: 10px;
        margin-bottom: 1.5rem;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }
    
    .info-item {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 6px;
    }
    
    .info-item strong {
        display: block;
        color: #4a6fa5;
        margin-bottom: 5px;
        font-size: 0.9rem;
    }
    
    .info-item span {
        font-size: 1.1rem;
        color: #333;
    }
    
    .description-section h2 {
        color: #2c3e50;
        border-bottom: 2px solid #4a6fa5;
        padding-bottom: 10px;
        margin-bottom: 1.5rem;
    }
    
    .description-content {
        line-height: 1.8;
        color: #444;
        font-size: 1.05rem;
    }
    
    .book-actions {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .actions-card {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
        border: 1px solid #eee;
    }
    
    .actions-card h3 {
        color: #2c3e50;
        margin-bottom: 1rem;
        padding-bottom: 10px;
        border-bottom: 1px solid #ddd;
    }
    
    .action-status {
        margin-bottom: 1rem;
    }
    
    .action-status p {
        margin-bottom: 1rem;
        font-weight: 600;
    }
    
    .action-status .success {
        color: #27ae60;
    }
    
    .action-status .warning {
        color: #e67e22;
    }
    
    .add-to-list-form {
        margin: 0;
    }
    
    .action-hint {
        font-size: 0.9rem;
        color: #666;
        margin-top: 8px;
        text-align: center;
    }
    
    .btn-success, .btn-danger {
        width: 100%;
        padding: 12px;
        margin-bottom: 10px;
    }
</style>

<?php require_once 'inc/footer.php'; ?>