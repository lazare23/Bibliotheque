<?php
$page_title = "Accueil";
require_once 'inc/header.php';
?>

<div class="welcome-section">
    <h1>Bienvenue à la Bibliothèque en Ligne</h1>
    <p>Explorez notre vaste collection de livres. Recherchez par titre ou auteur, découvrez de nouveaux ouvrages et créez votre liste de lecture personnelle.</p>
    
    <?php if (!lecteur_est_enregistre()): ?>
        <div class="call-to-action">
            <h2>Commencez votre exploration</h2>
            <p>Pour ajouter des livres à votre liste de lecture ou voir les détails complets, vous devrez vous enregistrer.</p>
            <a href="enregistrement.php" class="btn-register">S'enregistrer gratuitement</a>
        </div>
    <?php endif; ?>
</div>

<div class="search-section">
    <h2>Rechercher un livre</h2>
    <form action="search.php" method="GET" class="search-form">
        <input type="text" name="q" placeholder="Rechercher par titre ou auteur..." required>
        <button type="submit">🔍 Rechercher</button>
    </form>
</div>

<div class="features">
    <h2>Ce que vous pouvez faire</h2>
    <div class="features-grid">
        <div class="feature">
            <h3>📚 Rechercher</h3>
            <p>Parcourez notre catalogue par titre ou auteur</p>
        </div>
        <div class="feature">
            <h3>⭐ Créer une liste</h3>
            <p>Enregistrez vos livres préférés pour plus tard</p>
        </div>
        <div class="feature">
            <h3>📖 Voir les détails</h3>
            <p>Consultez les informations complètes sur chaque livre</p>
        </div>
    </div>
</div>

<style>
    .welcome-section {
        text-align: center;
        padding: 3rem 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        margin-bottom: 2rem;
    }
    
    .welcome-section h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .call-to-action {
        background: rgba(255,255,255,0.1);
        padding: 2rem;
        border-radius: 8px;
        margin-top: 2rem;
        backdrop-filter: blur(10px);
    }
    
    .btn-register {
        display: inline-block;
        background: white;
        color: #764ba2;
        padding: 12px 30px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 1rem;
        transition: transform 0.2s;
    }
    
    .btn-register:hover {
        transform: translateY(-2px);
    }
    
    .search-section {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .search-form {
        display: flex;
        gap: 10px;
        margin-top: 1rem;
    }
    
    .search-form input {
        flex: 1;
        padding: 12px;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 16px;
    }
    
    .search-form button {
        background: #4a6fa5;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    
    .feature {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        text-align: center;
    }
    
    .feature h3 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }
</style>

<?php require_once 'inc/footer.php'; ?>
<?php
$page_title = "Accueil";
require_once 'inc/header.php';
?>

<div class="welcome-section">
    <h1>Bienvenue à la Bibliothèque en Ligne</h1>
    <p>Explorez notre vaste collection de livres français. Recherchez par titre ou auteur, découvrez de nouveaux ouvrages et créez votre liste de lecture personnelle.</p>
    
    <?php if (!lecteur_est_enregistre()): ?>
        <div class="call-to-action">
            <h2>Commencez votre exploration</h2>
            <p>Pour ajouter des livres à votre liste de lecture ou voir les détails complets, vous devrez vous enregistrer.</p>
            <a href="enregistrement.php" class="btn-register">S'enregistrer gratuitement</a>
        </div>
    <?php endif; ?>
</div>

<div class="search-section">
    <h2>Rechercher un livre</h2>
    <form action="search.php" method="GET" class="search-form">
        <input type="text" name="q" placeholder="Rechercher par titre ou auteur..." required>
        <button type="submit" class="btn">🔍 Rechercher</button>
    </form>
</div>

<div class="features">
    <h2>Ce que vous pouvez faire</h2>
    <div class="features-grid">
        <div class="feature">
            <h3>📚 Rechercher</h3>
            <p>Parcourez notre catalogue de 30+ livres français</p>
        </div>
        <div class="feature">
            <h3>⭐ Créer une liste</h3>
            <p>Enregistrez vos livres préférés pour plus tard</p>
        </div>
        <div class="feature">
            <h3>📖 Voir les détails</h3>
            <p>Consultez les informations complètes sur chaque livre</p>
        </div>
        <div class="feature">
            <h3>👥 Voir les lecteurs</h3>
            <p>Découvrez ce que les autres lecteurs empruntent</p>
        </div>
    </div>
</div>

<style>
    .welcome-section {
        text-align: center;
        padding: 3rem 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        margin-bottom: 2rem;
    }
    
    .welcome-section h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .call-to-action {
        background: rgba(255,255,255,0.1);
        padding: 2rem;
        border-radius: 8px;
        margin-top: 2rem;
        backdrop-filter: blur(10px);
    }
    
    .btn-register {
        display: inline-block;
        background: white;
        color: #764ba2;
        padding: 12px 30px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 1rem;
        transition: transform 0.2s;
    }
    
    .btn-register:hover {
        transform: translateY(-2px);
        background: #f8f9fa;
        color: #764ba2;
        text-decoration: none;
    }
    
    .search-section {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .search-form {
        display: flex;
        gap: 10px;
        margin-top: 1rem;
    }
    
    .search-form input {
        flex: 1;
        padding: 12px;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 16px;
    }
    
    .search-form button {
        background: #4a6fa5;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }
    
    .search-form button:hover {
        background: #3a5a8a;
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    
    .feature {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s;
    }
    
    .feature:hover {
        transform: translateY(-5px);
    }
    
    .feature h3 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }
</style>

<?php require_once 'inc/footer.php'; ?>