<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Sport Style</title>
    <style>
        /* STYLE COHÉRENT AVEC INDEX.PHP */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        header {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            background: white;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1a237e;
            text-transform: uppercase;
            letter-spacing: 3px;
            position: relative;
            padding-right: 15px;
        }
        
        .SPORT{
            color: #e53935;
        }
        
        .navlink {
            display: flex;
            list-style: none;
            gap: 2.5rem;
        }
        
        .navlink li a {
            text-decoration: none;
            color: #1a237e;
            font-weight: 500;
            font-size: 1.1rem;
            text-transform: capitalize;
            letter-spacing: 0.5px;
            padding: 8px 5px;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .navlink li a:hover {
            color: #e53935;
        }
        
        .imagee {
            width: 100px;
            height: 100px;
            border: 2px solid #ebe8e2;
            background: white;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .services-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .services-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .services-title {
            font-size: 3rem;
            font-weight: 800;
            color: #1a237e;
            margin-bottom: 20px;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .service-card {
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
            border-top: 4px solid #e53935;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
        }
        
        .service-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .service-title {
            font-size: 1.5rem;
            color: #1a237e;
            margin-bottom: 15px;
        }
        
        .service-description {
            color: #666;
            line-height: 1.6;
        }
        
        .features-section {
            background: white;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .features-title {
            text-align: center;
            font-size: 2rem;
            color: #1a237e;
            margin-bottom: 30px;
        }
        
        .features-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
        }
        
        .feature-check {
            color: #e53935;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .pied {
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 1px solid #ddd;
            width: 100%;
            text-align: center;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            color: #666;
        }
        .log {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: bold;
    font-size: 14px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    text-decoration: none;
}
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
<image  class="log" src="logo.png">
            <div class="logo"><span class="SPORT"> Sport </span> Style</div>
            <ul class="navlink">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="about.php">À propos</a></li>
                <li><a href="service.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user'])): ?>
                <li><a href="logout.php">Déconnexion</a></li>
                <?php endif; ?>
            </ul>            
        </nav>
    </header>
    
    <div class="services-container">
        <div class="services-header">
            <h1 class="services-title">Nos Services Sportifs</h1>
            <p style="font-size: 1.2rem; color: #666;">Des services complets pour tous les sportifs</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🛒</div>
                <h3 class="service-title">Vente d'Équipements</h3>
                <p class="service-description">Large gamme d'équipements sportifs pour tous les niveaux. Livraison gratuite à partir de 500 DH.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">👟</div>
                <h3 class="service-title">Conseils Techniques</h3>
                <p class="service-description">Nos experts vous conseillent sur le matériel adapté à votre pratique et vos objectifs.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">📦</div>
                <h3 class="service-title">Livraison Express</h3>
                <p class="service-description">Service de livraison en 24h dans les grandes villes. Suivi en temps réel de votre commande.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔄</div>
                <h3 class="service-title">Essai & Retour</h3>
                <p class="service-description">Essayez vos équipements et retournez-les sous 30 jours si insatisfait.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🏋️‍♀️</div>
                <h3 class="service-title">Programmes d'Entraînement</h3>
                <p class="service-description">Accès gratuit à des programmes d'entraînement personnalisés avec vos achats.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔧</div>
                <h3 class="service-title">Réparation & Entretien</h3>
                <p class="service-description">Service de réparation et d'entretien pour prolonger la durée de vie de vos équipements.</p>
            </div>
        </div>
        
        <div class="features-section">
            <h2 class="features-title">Pourquoi Choisir Sport Style ?</h2>
            <div class="features-list">
                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Équipements testés par des professionnels</span>
                </div>
                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Prix compétitifs et promotions régulières</span>
                </div>
                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Conseils d'experts sportifs</span>
                </div>
                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Nouveaux produits chaque mois</span>
                </div>
                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Programme fidélité avantageux</span>
                </div>
                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Service client dédié aux sportifs</span>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="pied">&copy; 2025 Sport Style. Tous droits réservés.</div>
    </footer>
</body>
</html>