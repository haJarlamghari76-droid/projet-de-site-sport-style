<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Sport Style</title>
    <style>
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
        
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .contact-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .contact-title {
            font-size: 3rem;
            font-weight: 800;
            color: #1a237e;
            margin-bottom: 20px;
        }
        
        .contact-content {
            display: grid;
         
            gap: 50px;
        }
        
        .contact-info {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .info-title {
            font-size: 2rem;
            color: #1a237e;
            margin-bottom: 30px;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .info-icon {
            font-size: 1.5rem;
            color: #e53935;
            min-width: 30px;
        }
        
        .info-content h4 {
            color: #1a237e;
            margin-bottom: 5px;
        }
        
        .info-content p {
            color: #666;
        }
        
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .form-title {
            font-size: 2rem;
            color: #1a237e;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1a237e;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            height: 120px;
            resize: vertical;
        }
        
        .submit-btn {
            background-color: #1a237e;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }
        
        .submit-btn:hover {
            background-color: #e53935;
        }
        
        .map-section {
            margin-top: 50px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .map-title {
            font-size: 2rem;
            color: #1a237e;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .map-placeholder {
            background: #f8f9fa;
            height: 300px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 1.1rem;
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
    
    <div class="contact-container">
        <div class="contact-header">
            <h1 class="contact-title">Contactez-Nous</h1>
            <p style="font-size: 1.2rem; color: #666;">Nous sommes là pour répondre à toutes vos questions sportives</p>
        </div>
        
        <div class="contact-content">
            <div class="contact-info">
                <h2 class="info-title">Informations de Contact</h2>
                
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-content">
                        <h4>Téléphone</h4>
                        <p>+212 5 22 33 44 55</p>
                        <p>Lun - Ven: 8h00 - 20h00</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>contact@sportstyle.ma</p>
                        <p>support@sportstyle.ma</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h4>Adresse</h4>
                        <p>Complexe Sportif Al Amal</p>
                        <p>Casablanca, Maroc</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">🕒</div>
                    <div class="info-content">
                        <h4>Horaires d'Ouverture</h4>
                        <p>Lundi - Vendredi: 8h00 - 20h00</p>
                        <p>Samedi: 9h00 - 18h00</p>
                        <p>Dimanche: 10h00 - 16h00</p>
                    </div>
                </div>
            </div>
            
            
       
        
    </div>
    
    <footer>
        <div class="pied">&copy; 2025 Sport Style. Tous droits réservés.</div>
    </footer>
</body>
</html>