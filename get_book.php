<?php
require_once 'inc/config.php';

// Pour des raisons de sécurité, on pourrait vérifier l'admin ici
// Pour simplifier, on autorise l'accès

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit();
}

$id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$id]);
    $livre = $stmt->fetch();
    
    if ($livre) {
        echo json_encode([
            'success' => true,
            'livre' => $livre
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Livre non trouvé']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}
?>