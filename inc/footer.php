    </main>
    
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>📚 <?= SITE_NAME ?></h3>
                <p>Votre bibliothèque en ligne. Explorez, empruntez, découvrez.</p>
                <p class="footer-links">
                    <a href="index.php">Accueil</a> • 
                    <a href="search.php">Recherche</a> • 
                    <a href="wishlist.php">Listes</a> • 
                    <a href="enregistrement.php">S'enregistrer</a>
                </p>
            </div>
            
            <div class="footer-section">
                <h3>Informations</h3>
                <ul>
                    <li><a href="about.php">À propos</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="privacy.php">Confidentialité</a></li>
                    <li><a href="terms.php">Conditions d'utilisation</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Statistiques</h3>
                <p>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM livres");
                        $livres = $stmt->fetch()['count'];
                        
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM lecteurs");
                        $lecteurs = $stmt->fetch()['count'];
                        
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM liste_lecture");
                        $emprunts = $stmt->fetch()['count'];
                    } catch (Exception $e) {
                        $livres = $lecteurs = $emprunts = 0;
                    }
                    ?>
                    <strong><?= $livres ?></strong> livres<br>
                    <strong><?= $lecteurs ?></strong> lecteurs<br>
                    <strong><?= $emprunts ?></strong> emprunts
                </p>
            </div>
            
            <div class="footer-section">
                <h3>Contact</h3>
                <p>
                    <i>📧</i> contact@bibliotheque.fr<br>
                    <i>📞</i> 01 23 45 67 89<br>
                    <i>🏢</i> 123 Rue des Livres, Paris
                </p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tous droits réservés.</p>
            <p class="credits">
                Projet de développement web • 
                <a href="admin.php" style="color: #ccc; font-size: 0.9rem;">Administration</a>
            </p>
        </div>
    </footer>
    
    <!-- JavaScript pour améliorations UX -->
    <script>
    // Gestion des messages flash
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide les messages d'alerte après 5 secondes
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });
        
        // Confirmation avant suppression
        const deleteButtons = document.querySelectorAll('button[onclick*="confirm"], .btn-danger');
        deleteButtons.forEach(button => {
            if (!button.hasAttribute('onclick')) {
                button.addEventListener('click', function(e) {
                    if (this.type === 'submit' && this.closest('form')) {
                        if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
                            e.preventDefault();
                        }
                    }
                });
            }
        });
        
        // Animation des cartes au survol
        const cards = document.querySelectorAll('.book-card, .lecteur-card, .feature');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId !== '#') {
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
        
        // Mise à jour dynamique des compteurs
        function updateLiveCounts() {
            fetch('api/stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const counters = document.querySelectorAll('.live-counter');
                        counters.forEach(counter => {
                            const type = counter.dataset.type;
                            if (data[type]) {
                                counter.textContent = data[type];
                            }
                        });
                    }
                })
                .catch(error => console.log('Stats update failed:', error));
        }
        
        // Mettre à jour toutes les 30 secondes
        setInterval(updateLiveCounts, 30000);
    });
    
    // Fonction pour ajouter un livre à la liste depuis n'importe où
    function addToWishlist(bookId, button) {
        if (!<?= lecteur_est_enregistre() ? 'true' : 'false' ?>) {
            window.location.href = 'enregistrement.php';
            return;
        }
        
        button.disabled = true;
        button.innerHTML = 'Ajout en cours...';
        
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('book_id', bookId);
        
        fetch('process_wishlist.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(() => {
            button.innerHTML = '✅ Ajouté !';
            button.style.background = '#27ae60';
            
            // Mettre à jour les compteurs
            updateLiveCounts();
            
            // Rediriger après 1.5 secondes
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        })
        .catch(error => {
            button.innerHTML = '❌ Erreur';
            button.style.background = '#e74c3c';
            console.error('Error:', error);
            
            setTimeout(() => {
                button.innerHTML = 'Réessayer';
                button.style.background = '';
                button.disabled = false;
            }, 2000);
        });
    }
    
    // Fonction de recherche rapide
    function quickSearch() {
        const query = document.getElementById('quick-search-input')?.value;
        if (query && query.length > 2) {
            window.location.href = `search.php?q=${encodeURIComponent(query)}`;
        }
    }
    
    // Raccourci clavier : Ctrl+F pour rechercher
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            const searchInput = document.querySelector('input[name="q"], #quick-search-input');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });
    </script>
    
    <!-- Scripts externes optionnels -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // Graphique pour la page admin (si elle existe)
    if (document.getElementById('statsChart')) {
        const ctx = document.getElementById('statsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Livres', 'Lecteurs', 'Emprunts'],
                datasets: [{
                    label: 'Statistiques',
                    data: [<?= $livres ?>, <?= $lecteurs ?>, <?= $emprunts ?>],
                    backgroundColor: [
                        'rgba(74, 111, 165, 0.7)',
                        'rgba(46, 204, 113, 0.7)',
                        'rgba(155, 89, 182, 0.7)'
                    ],
                    borderColor: [
                        'rgba(74, 111, 165, 1)',
                        'rgba(46, 204, 113, 1)',
                        'rgba(155, 89, 182, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    </script>
    
    <!-- Google Analytics (exemple) -->
    <!--
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-XXXXX-Y"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'UA-XXXXX-Y');
    </script>
    -->
    
    <!-- Script local -->
    <script src="<?= SITE_URL ?>/js/script.js"></script>
</body>
</html>