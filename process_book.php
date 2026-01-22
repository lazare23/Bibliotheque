<?php
require_once 'inc/config.php';

// Vérifier que c'est bien l'admin (session simple)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

// Définir le header JSON
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            $titre = trim($_POST['titre'] ?? '');
            $auteur = trim($_POST['auteur'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $maison_edition = trim($_POST['maison_edition'] ?? '');
            $nombre_exemplaire = intval($_POST['nombre_exemplaire'] ?? 1);
            
            if (empty($titre) || empty($auteur)) {
                echo json_encode(['success' => false, 'message' => 'Titre et auteur sont obligatoires']);
                exit();
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$titre, $auteur, $description, $maison_edition, $nombre_exemplaire]);
            
            echo json_encode(['success' => true, 'message' => 'Livre ajouté avec succès']);
            break;
            
        case 'edit':
            $id = intval($_POST['id'] ?? 0);
            $titre = trim($_POST['titre'] ?? '');
            $auteur = trim($_POST['auteur'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $maison_edition = trim($_POST['maison_edition'] ?? '');
            $nombre_exemplaire = intval($_POST['nombre_exemplaire'] ?? 1);
            
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'ID invalide']);
                exit();
            }
            
            // Vérifier que le livre existe
            $stmt = $pdo->prepare("SELECT id FROM livres WHERE id = ?");
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Livre non trouvé']);
                exit();
            }
            
            $stmt = $pdo->prepare("
                UPDATE livres 
                SET titre = ?, auteur = ?, description = ?, maison_edition = ?, nombre_exemplaire = ?
                WHERE id = ?
            ");
            $stmt->execute([$titre, $auteur, $description, $maison_edition, $nombre_exemplaire, $id]);
            
            echo json_encode(['success' => true, 'message' => 'Livre modifié avec succès']);
            break;
            
        case 'delete':
            $id = intval($_POST['id'] ?? 0);
            
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'ID invalide']);
                exit();
            }
            
            // Vérifier si le livre est dans des listes de lecture
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM liste_lecture WHERE id_livre = ?");
            $stmt->execute([$id]);
            $count = $stmt->fetch()['count'];
            
            if ($count > 0) {
                echo json_encode(['success' => false, 'message' => 'Impossible de supprimer : ce livre est dans des listes de lecture']);
                exit();
            }
            
            $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Livre supprimé avec succès']);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action non valide']);
            break;
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()]);
}
?>