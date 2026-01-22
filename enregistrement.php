<?php
require_once 'inc/config.php';

// Si déjà enregistré, rediriger vers la page demandée ou l'accueil
if (lecteur_est_enregistre()) {
    rediriger_apres_enregistrement() || header('Location: index.php');
    exit();
}

$erreurs = [];
$valeurs = [
    'nom' => '',
    'prenom' => '',
    'email' => ''
];

// Message d'action s'il y en a un
$message_action = isset($_SESSION['message_action']) ? $_SESSION['message_action'] : '';
if (isset($_SESSION['message_action'])) {
    unset($_SESSION['message_action']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage
    $nom = nettoyer($_POST['nom'] ?? '');
    $prenom = nettoyer($_POST['prenom'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    
    $valeurs = compact('nom', 'prenom', 'email');
    
    // Validation
    if (empty($nom)) $erreurs['nom'] = "Le nom est obligatoire";
    if (empty($prenom)) $erreurs['prenom'] = "Le prénom est obligatoire";
    
    if (empty($email)) {
        $erreurs['email'] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'email invalide";
    } else {
        // Vérifier si l'email existe déjà
        try {
            $stmt = $pdo->prepare("SELECT id FROM lecteurs WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                // Si existe déjà, on utilise ce compte
                $stmt = $pdo->prepare("SELECT id, nom, prenom, email FROM lecteurs WHERE email = ?");
                $stmt->execute([$email]);
                $lecteur = $stmt->fetch();
                
                enregistrer_lecteur($lecteur['id'], $lecteur['nom'], $lecteur['prenom'], $lecteur['email']);
                rediriger_apres_enregistrement() || header('Location: index.php?message=Bon retour !');
                exit();
            }
        } catch (PDOException $e) {
            $erreurs['general'] = "Erreur technique : " . $e->getMessage();
        }
    }
    
    // Si pas d'erreurs, créer nouveau compte
    if (empty($erreurs)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO lecteurs (nom, prenom, email) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email]);
            $id = $pdo->lastInsertId();
            
            enregistrer_lecteur($id, $nom, $prenom, $email);
            rediriger_apres_enregistrement() || header('Location: index.php?message=Enregistrement réussi !');
            exit();
            
        } catch (PDOException $e) {
            $erreurs['general'] = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'enregistrer - <?= SITE_NAME ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 450px;
            border-top: 5px solid #4a6fa5;
        }
        
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 20px;
            color: #4a6fa5;
            font-size: 32px;
            font-weight: bold;
        }
        
        .action-message {
            background: #e8f4fd;
            color: #2c3e50;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #4a6fa5;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #4a6fa5;
            outline: none;
            box-shadow: 0 0 0 2px rgba(74, 111, 165, 0.2);
        }
        
        .error {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }
        
        .error-general {
            background: #fee;
            color: #e74c3c;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }
        
        .btn {
            background: #4a6fa5;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #3a5a8a;
        }
        
        .info {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 13px;
            line-height: 1.5;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #4a6fa5;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">📚 <?= SITE_NAME ?></div>
        <h1>S'enregistrer</h1>
        
        <?php if (!empty($message_action)): ?>
            <div class="action-message"><?= htmlspecialchars($message_action) ?></div>
        <?php endif; ?>
        
        <?php if (isset($erreurs['general'])): ?>
            <div class="error-general"><?= $erreurs['general'] ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($valeurs['nom']) ?>" required>
                <?php if (isset($erreurs['nom'])): ?>
                    <span class="error"><?= $erreurs['nom'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($valeurs['prenom']) ?>" required>
                <?php if (isset($erreurs['prenom'])): ?>
                    <span class="error"><?= $erreurs['prenom'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($valeurs['email']) ?>" required>
                <?php if (isset($erreurs['email'])): ?>
                    <span class="error"><?= $erreurs['email'] ?></span>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn">S'enregistrer</button>
        </form>
        
        <div class="info">
            * Champs obligatoires<br>
            Votre email sert d'identifiant unique. Si vous êtes déjà enregistré avec cet email, vous serez reconnecté automatiquement.
        </div>
        
        <a href="index.php" class="back-link">← Retour à l'accueil</a>
    </div>
</body>
</html>
<?php
require_once 'inc/config.php';

// Si déjà enregistré, rediriger vers la page demandée ou l'accueil
if (lecteur_est_enregistre()) {
    rediriger_apres_enregistrement() || header('Location: index.php');
    exit();
}

$erreurs = [];
$valeurs = [
    'nom' => '',
    'prenom' => '',
    'email' => ''
];

// Message d'action s'il y en a un
$message_action = isset($_SESSION['message_action']) ? $_SESSION['message_action'] : '';
if (isset($_SESSION['message_action'])) {
    unset($_SESSION['message_action']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage
    $nom = nettoyer($_POST['nom'] ?? '');
    $prenom = nettoyer($_POST['prenom'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    
    $valeurs = compact('nom', 'prenom', 'email');
    
    // Validation
    if (empty($nom)) $erreurs['nom'] = "Le nom est obligatoire";
    if (empty($prenom)) $erreurs['prenom'] = "Le prénom est obligatoire";
    
    if (empty($email)) {
        $erreurs['email'] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'email invalide";
    } else {
        // Vérifier si l'email existe déjà
        try {
            $stmt = $pdo->prepare("SELECT id FROM lecteurs WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                // Si existe déjà, on utilise ce compte
                $stmt = $pdo->prepare("SELECT id, nom, prenom, email FROM lecteurs WHERE email = ?");
                $stmt->execute([$email]);
                $lecteur = $stmt->fetch();
                
                enregistrer_lecteur($lecteur['id'], $lecteur['nom'], $lecteur['prenom'], $lecteur['email']);
                rediriger_apres_enregistrement() || header('Location: index.php?message=Bon retour !');
                exit();
            }
        } catch (PDOException $e) {
            $erreurs['general'] = "Erreur technique : " . $e->getMessage();
        }
    }
    
    // Si pas d'erreurs, créer nouveau compte
    if (empty($erreurs)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO lecteurs (nom, prenom, email) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email]);
            $id = $pdo->lastInsertId();
            
            enregistrer_lecteur($id, $nom, $prenom, $email);
            rediriger_apres_enregistrement() || header('Location: index.php?message=Enregistrement réussi !');
            exit();
            
        } catch (PDOException $e) {
            $erreurs['general'] = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    }
}

$page_title = "S'enregistrer";
require_once 'inc/header.php';
?>

<div class="container">
    <div class="registration-form">
        <div class="logo">
            <h1>📚 <?= SITE_NAME ?></h1>
        </div>
        
        <h2>S'enregistrer</h2>
        
        <?php if (!empty($message_action)): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($message_action) ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($erreurs['general'])): ?>
            <div class="alert alert-error">
                <?= $erreurs['general'] ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($valeurs['nom']) ?>" required>
                <?php if (isset($erreurs['nom'])): ?>
                    <span class="error"><?= $erreurs['nom'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($valeurs['prenom']) ?>" required>
                <?php if (isset($erreurs['prenom'])): ?>
                    <span class="error"><?= $erreurs['prenom'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($valeurs['email']) ?>" required>
                <?php if (isset($erreurs['email'])): ?>
                    <span class="error"><?= $erreurs['email'] ?></span>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn btn-primary">S'enregistrer</button>
        </form>
        
        <div class="form-footer">
            <p>* Champs obligatoires</p>
            <p>Votre email sert d'identifiant unique. Si vous êtes déjà enregistré avec cet email, vous serez reconnecté automatiquement.</p>
            <a href="index.php" class="btn btn-secondary">← Retour à l'accueil</a>
        </div>
    </div>
</div>

<style>
    .container {
        max-width: 500px;
        margin: 50px auto;
        padding: 0 20px;
    }
    
    .registration-form {
        background: white;
        padding: 2.5rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-top: 4px solid #4a6fa5;
    }
    
    .registration-form .logo {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    
    .registration-form h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: #2c3e50;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #2c3e50;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus {
        border-color: #4a6fa5;
        outline: none;
        box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.2);
    }
    
    .error {
        color: #e74c3c;
        font-size: 0.9rem;
        margin-top: 5px;
        display: block;
    }
    
    .btn-primary {
        width: 100%;
        padding: 14px;
        font-size: 1.1rem;
        margin: 1rem 0;
    }
    
    .form-footer {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #eee;
        text-align: center;
        color: #666;
        font-size: 0.9rem;
    }
    
    .form-footer p {
        margin-bottom: 0.5rem;
    }
    
    .btn-secondary {
        display: inline-block;
        margin-top: 1rem;
        background: #95a5a6;
    }
    
    .btn-secondary:hover {
        background: #7f8c8d;
    }
</style>

<?php require_once 'inc/footer.php'; ?>