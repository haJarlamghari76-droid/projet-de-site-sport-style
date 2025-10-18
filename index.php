<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport Style - Accueil</title>
    <style>
        /* STYLE SPORTIF */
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
        
        .hero{
            background: linear-gradient(rgba(26, 35, 126, 0.8), rgba(229, 57, 53, 0.8)), url(images/sport-bg.jpg);
            background-size: cover;
            background-position: center;
            height: 70vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 2rem;
            border-radius: 12px;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .hero p {
            margin: 60px;
            font-size: 1.3rem;
            max-width: 800px;
            margin-bottom: 2rem;
            color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        
        .formulair{
            margin: 60px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            background: white;
            padding: 40px;
        }
        
        .titre{
            font-size: 2.2rem;
            font-weight: 800;
            color: #1a237e;
            text-transform: uppercase;
            letter-spacing: 3px;
            position: relative;
            padding-right: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        
        .nom label {
            display: block;
            margin-bottom: 0.5rem;
            color: #1a237e;
            font-weight: 500;
        }
        
        .nom input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: border 0.3s ease;
        }
        
        .nom input:focus {
            border-color: #e53935;
            outline: none;
        }
        
        .form-btn {
            background-color: #1a237e;
            color: white;
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .form-btn:hover {
            background-color: #283593;
        }
        
        .form-btn-secondary {
            background-color: #e53935;
            color: white;
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .form-btn-secondary:hover {
            background-color: #c62828;
        }
        
        .pied{
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #ddd;
            width: 100%;
            text-align: center;
            color: #666;
        }
        
        .imagee{
            width: 100px;
            height: 100px;
            border: 2px solid #ebe8e2;
            background: white;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .form-toggle {
            text-align: center;
            margin: 20px 0;
        }
        
        .toggle-btn {
            background: none;
            border: none;
            color: #1a237e;
            cursor: pointer;
            text-decoration: underline;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .toggle-btn:hover {
            color: #e53935;
        }
        
        .hidden {
            display: none;
        }
        
        .sports-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 40px 60px;
        }
        
        .sport-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .sport-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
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
                <li><a href="about.php">À propos</a></li>
                <li><a href="service.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user'])): ?>
                <li><a href="logout.php">Déconnexion</a></li>
                <?php endif; ?>
            </ul>         
        </nav>
    </header>
    
    <section class="hero">
        <h1>DÉPASSEZ VOS LIMITES AVEC STYLE</h1>
        <p>ÉQUIPEMENT SPORTIF HAUTE PERFORMANCE ET LIVRAISON GRATUITE</p>
    </section>
    
    <div class="sports-highlights">
        <div class="sport-card">
            <div class="sport-icon">🏃‍♂️</div>
            <h3>Running</h3>
            <p>Chaussures et vêtements techniques</p>
        </div>
        <div class="sport-card">
            <div class="sport-icon">🏋️‍♂️</div>
            <h3>Fitness</h3>
            <p>Matériel et accessoires</p>
        </div>
        <div class="sport-card">
            <div class="sport-icon">⚽</div>
            <h3>Sports Collectifs</h3>
            <p>Équipements complets</p>
        </div>
        <div class="sport-card">
            <div class="sport-icon">🎾</div>
            <h3>Raquettes</h3>
            <p>Tennis, badminton, squash</p>
        </div>
    </div>
    
    <section class="formulair">
        <h2 class="titre" id="formTitle">Se connecter</h2>
        
        <!-- FORMULAIRE DE CONNEXION -->
        <div class="form-container" id="loginForm">
            <form action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="nom">
                    <label for="name">Votre nom *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="nom">
                    <label for="phone">Votre téléphone *</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <button type="submit" class="form-btn">Se connecter</button>
            </form>
            
            <div class="form-toggle">
                <p>Pas de compte ? <button class="toggle-btn" onclick="showRegister()">Créer un compte</button></p>
            </div>
        </div>
        
        <!-- FORMULAIRE D'INSCRIPTION -->
        <div class="form-container hidden" id="registerForm">
            <form action="auth.php" method="POST">
                <input type="hidden" name="action" value="register">
                <div class="nom">
                    <label for="reg_name">Votre nom complet *</label>
                    <input type="text" id="reg_name" name="name" required>
                </div>
                <div class="nom">
                    <label for="reg_phone">Votre téléphone *</label>
                    <input type="tel" id="reg_phone" name="phone" required>
                </div>
                <div class="nom">
                    <label for="reg_email">Votre email (optionnel)</label>
                    <input type="email" id="reg_email" name="email">
                </div>
                <button type="submit" class="form-btn-secondary">Créer mon compte</button>
            </form>
            
            <div class="form-toggle">
                <p>Déjà un compte ? <button class="toggle-btn" onclick="showLogin()">Se connecter</button></p>
            </div>
        </div>
    </section>
    
    <footer>
        <div class="pied">&copy; 2025 Sport Style. Tous droits réservés.</div>
    </footer>

    <script>
        function showRegister() {
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('registerForm').classList.remove('hidden');
            document.getElementById('formTitle').textContent = 'Créer un compte';
        }
        
        function showLogin() {
            document.getElementById('registerForm').classList.add('hidden');
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('formTitle').textContent = 'Se connecter';
        }
        
        // Validation du formulaire
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const name = this.querySelector('input[name="name"]').value;
                const phone = this.querySelector('input[name="phone"]').value;
                
                if (name.trim() === '' || phone.trim() === '') {
                    alert('Veuillez remplir tous les champs obligatoires');
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>