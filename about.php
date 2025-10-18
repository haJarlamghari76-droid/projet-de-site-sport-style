<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - Sport Style</title>
    <style>
        /* REPRENDRE LE STYLE DE INDEX.PHP */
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
        
        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .about-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .about-title {
            font-size: 3rem;
            font-weight: 800;
            color: #1a237e;
            margin-bottom: 20px;
        }
        
        .about-subtitle {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 50px;
        }
        
        .about-text h3 {
            font-size: 2rem;
            color: #1a237e;
            margin-bottom: 20px;
        }
        
        .about-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
        }
        
        .about-image img {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .value-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            border-top: 4px solid #e53935;
        }
        
        .value-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .value-title {
            font-size: 1.5rem;
            color: #1a237e;
            margin-bottom: 15px;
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
    
    <div class="about-container">
        <div class="about-header">
            <h1 class="about-title">À Propos de Sport Style</h1>
            <p class="about-subtitle">Votre partenaire sportif depuis 2018</p>
        </div>
        
        <div class="about-content">
            <div class="about-text">
                <h3>Notre Passion</h3>
                <p>Sport Style est née d'une passion pour le sport et d'un désir d'aider chacun à atteindre ses objectifs. Nous croyons que le matériel ne devrait pas être un frein à la performance.</p>
                <p>Notre équipe d'athlètes et d'experts teste chaque produit pour vous garantir qualité, performance et durabilité. Nous sélectionnons uniquement les meilleures marques et innovations.</p>
            </div>
            <div class="about-image">
                <img src="images/about-sport.jpg" alt="Notre équipe sportive" onerror="this.style.display='none'">
            </div>
        </div>
        
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">🎯</div>
                <h3 class="value-title">Performance</h3>
                <p>Des équipements conçus pour maximiser vos performances et votre confort.</p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">💪</div>
                <h3 class="value-title">Dépassement</h3>
                <p>Vous accompagner dans le dépassement de vos limites personnelles.</p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">🤝</div>
                <h3 class="value-title">Communauté</h3>
                <p>Rejoignez une communauté de passionnés qui partagent vos objectifs.</p>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="pied">&copy; 2025 Sport Style. Tous droits réservés.</div>
    </footer>
</body>
</html>