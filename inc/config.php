<?php
// Démarre la session uniquement si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ================= CONFIGURATION DE LA BASE DE DONNÉES =================
$host = 'localhost';
$dbname = 'bibliotheque_online';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    die("<div style='color: red; padding: 20px; border: 1px solid red; margin: 20px;'>
        <h3>Erreur de connexion à la base de données</h3>
        <p><strong>Message :</strong> " . htmlspecialchars($e->getMessage()) . "</p>
    </div>");
}

// ================= CONSTANTES =================
define('SITE_NAME', 'Bibliothèque en Ligne');
define('SITE_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));

// ================= GESTION DU LECTEUR =================

/**
 * Vérifie si un lecteur est enregistré en session
 */
function lecteur_est_enregistre() {
    return isset($_SESSION['lecteur_id']) && !empty($_SESSION['lecteur_id']);
}

/**
 * Redirige vers la page d'enregistrement si action nécessite un compte
 * Stocke la page demandée pour y retourner après enregistrement
 */
function verifier_enregistrement_pour_action($action_message = 'cette action') {
    if (!lecteur_est_enregistre()) {
        $_SESSION['page_apres_enregistrement'] = $_SERVER['REQUEST_URI'];
        $_SESSION['message_action'] = "Pour $action_message, veuillez vous enregistrer";
        header('Location: enregistrement.php');
        exit();
    }
}

/**
 * Enregistre un lecteur en session
 */
function enregistrer_lecteur($id, $nom, $prenom, $email) {
    $_SESSION['lecteur_id'] = $id;
    $_SESSION['lecteur_nom'] = $nom;
    $_SESSION['lecteur_prenom'] = $prenom;
    $_SESSION['lecteur_email'] = $email;
}

/**
 * Récupère les infos du lecteur depuis la session
 */
function get_lecteur_info() {
    if (lecteur_est_enregistre()) {
        return [
            'id' => $_SESSION['lecteur_id'],
            'nom' => $_SESSION['lecteur_nom'],
            'prenom' => $_SESSION['lecteur_prenom'],
            'email' => $_SESSION['lecteur_email']
        ];
    }
    return null;
}

/**
 * Redirige vers la page demandée avant enregistrement
 */
function rediriger_apres_enregistrement() {
    if (isset($_SESSION['page_apres_enregistrement'])) {
        $page = $_SESSION['page_apres_enregistrement'];
        unset($_SESSION['page_apres_enregistrement']);
        header("Location: $page");
        exit();
    }
    return false;
}

/**
 * Nettoie les données utilisateur
 */
function nettoyer($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>