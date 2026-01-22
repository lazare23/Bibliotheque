<?php
require_once 'config.php';
$lecteur = get_lecteur_info();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <style>
        /* Styles de base pour le header */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
            background: #f8f9fa;
        }
        
        .header {
            background: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .logo a {
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background 0.3s;
            font-size: 14px;
        }
        
        .nav-links a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-register {
            background: #4a6fa5;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn-register:hover {
            background: #3a5a8a;
        }
        
        .btn-admin {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
            margin-left: 5px;
        }
        
        .btn-admin:hover {
            background: #c0392b;
            text-decoration: none;
            color: white;
        }
        
        .welcome-msg {
            font-size: 14px;
            color: #ecf0f1;
        }
        
        .main-content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer {
            background: #34495e;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
        }
        
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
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
        
        /* Pour les petits écrans */
        @media (max-width: 768px) {
            .header {
                padding: 1rem;
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            
            .nav-links a {
                padding: 6px 10px;
                font-size: 13px;
            }
            
            .btn-register, .btn-admin {
                padding: 6px 12px;
                font-size: 13px;
            }
            
            .user-info {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .logo a {
                font-size: 1.2rem;
            }
            
            .nav-links {
                flex-direction: column;
                width: 100%;
            }
            
            .nav-links a {
                width: 100%;
                text-align: center;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <a href="index.php">📚 <?= SITE_NAME ?></a>
        </div>
        
        <nav class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="search.php">Rechercher</a>
            <a href="wishlist.php">Listes</a>
            
            <?php if (lecteur_est_enregistre()): ?>
                <a href="my_wishlist.php">Ma liste</a>
                <div class="user-info">
                    <span class="welcome-msg">Bonjour, <?= htmlspecialchars($lecteur['prenom']) ?>!</span>
                </div>
            <?php else: ?>
                <a href="enregistrement.php" class="btn-register">S'enregistrer</a>
            <?php endif; ?>
            
            <!-- Bouton Administration -->
            <a href="admin.php" class="btn-admin" title="Accès administration (mot de passe: admin123)">
                ⚙️ Admin
            </a>
        </nav>
    </header>
    
    <main class="main-content">
        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_GET['message']) ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>