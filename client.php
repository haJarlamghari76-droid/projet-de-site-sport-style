<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique - Sport Style</title>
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
        
        .user-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .action-btn {
            background: #1a237e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .action-btn:hover {
            background: #e53935;
            transform: translateY(-2px);
        }
        
        .badge {
            background: #e53935;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        
        .filters-container {
            max-width: 1200px;
            margin: 0 auto 30px;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
        }
        
        .search-bar {
            flex: 1;
            min-width: 250px;
        }
        
        .search-bar input {
            width: 100%;
            padding: 12px 20px;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 1rem;
        }
        
        .products-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .section-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1a237e;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .product-image {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-category {
            color: #e53935;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .product-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1a237e;
            margin-bottom: 10px;
        }
        
        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: #e53935;
            margin-bottom: 10px;
        }
        
        .stock-info {
            font-size: 0.9rem;
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        .stock-available {
            color: #4caf50;
        }
        
        .stock-out {
            color: #e53935;
        }
        
        .product-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .product-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .add-to-cart {
            background-color: #1a237e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
            flex: 1;
            margin-right: 10px;
        }
        
        .add-to-cart:hover {
            background-color: #283593;
        }
        
        .add-to-cart:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        
        .view-details {
            background: none;
            border: 1px solid #1a237e;
            color: #1a237e;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
        }
        
        .view-details:hover {
            background-color: #1a237e;
            color: white;
        }
        
        .pied {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #ddd;
            width: 100%;
            text-align: center;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            color: #666;
        }
        
        .user-info {
            background: #1a237e;
            color: white;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .out-of-stock .product-image {
            opacity: 0.6;
            filter: grayscale(50%);
        }

        .out-of-stock::before {
            content: "RUPTURE DE STOCK";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            background: rgba(229, 57, 53, 0.9);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 1.1rem;
            z-index: 10;
            pointer-events: none;
        }

        .favorite-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 24px;
            color: #ccc;
            transition: color 0.3s;
            padding: 5px;
            margin-right: 10px;
        }
        
        .favorite-btn:hover {
            color: #e53935;
        }
        
        .favorite-btn.active {
            color: #e53935;
        }
        
        .heart-icon {
            width: 24px;
            height: 24px;
            display: inline-block;
            position: relative;
        }
        
        .heart-icon::before,
        .heart-icon::after {
            content: "";
            position: absolute;
            top: 0;
            width: 12px;
            height: 20px;
            border-radius: 12px 12px 0 0;
            background: currentColor;
        }
        
        .heart-icon::before {
            left: 12px;
            transform: rotate(-45deg);
            transform-origin: 0 100%;
        }
        
        .heart-icon::after {
            left: 0;
            transform: rotate(45deg);
            transform-origin: 100% 100%;
        }

        .category-filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .category-btn {
            background: #e3f2fd;
            border: 1px solid #1a237e;
            color: #1a237e;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-btn.active {
            background: #1a237e;
            color: white;
        }

        .loading-spinner {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px;
        }

        .error-message {
            grid-column: 1 / -1;
            text-align: center;
            color: #e53935;
            padding: 50px;
            font-size: 1.1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* MODALS */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: #1a237e;
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }

        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #e53935;
        }

        .modal-body {
            padding: 20px;
        }

        /* CART STYLES */
        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            gap: 15px;
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            color: #1a237e;
            margin-bottom: 5px;
        }

        .cart-item-price {
            color: #e53935;
            font-weight: 600;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            background: #f8f9fa;
            border: 1px solid #ddd;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .quantity-btn:hover {
            background: #e53935;
            color: white;
        }

        .cart-item-quantity {
            font-weight: 600;
            min-width: 30px;
            text-align: center;
        }

        .remove-btn {
            background: #e53935;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .cart-total {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 0 0 12px 12px;
            text-align: right;
            font-size: 1.2rem;
            font-weight: 600;
            color: #1a237e;
        }

        .checkout-btn {
            background: #e53935;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
            transition: background 0.3s;
        }

        .checkout-btn:hover {
            background: #c62828;
        }

        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .empty-cart {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        /* FAVORITES STYLES */
        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .favorite-item {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .favorite-item-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .remove-favorite {
            background: #e53935;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
        }

        /* ORDERS STYLES */
        .orders-list {
            padding: 20px;
        }

        .order-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #1a237e;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .order-id {
            font-weight: 600;
            color: #1a237e;
            font-size: 1.1rem;
        }

        .order-date {
            color: #666;
            font-size: 0.9rem;
        }

        .order-status {
            background: #4caf50;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .order-status.pending {
            background: #ff9800;
        }

        .order-status.cancelled {
            background: #f44336;
        }

        .order-items {
            margin-bottom: 15px;
        }

        .order-item {
            display: flex;
            justify-content: between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item-name {
            flex: 1;
            font-weight: 500;
        }

        .order-item-quantity {
            color: #666;
            margin: 0 10px;
        }

        .order-item-price {
            color: #e53935;
            font-weight: 600;
        }

        .order-total {
            text-align: right;
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a237e;
            border-top: 2px solid #eee;
            padding-top: 10px;
        }

        /* Styles pour les détails de produit */
        .product-details-modal .modal-content {
            max-width: 900px;
        }

        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 20px;
        }

        .product-details-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .product-details-info h3 {
            font-size: 1.8rem;
            color: #1a237e;
            margin-bottom: 10px;
        }

        .product-details-category {
            color: #e53935;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .product-details-price {
            font-size: 2rem;
            font-weight: 700;
            color: #e53935;
            margin-bottom: 15px;
        }

        .product-details-stock {
            font-size: 1.1rem;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .product-details-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .product-details-brand {
            color: #1a237e;
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* Styles pour le choix de paiement */
        .payment-options {
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .payment-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1a237e;
            margin-bottom: 15px;
        }

        .payment-methods {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .payment-method {
            flex: 1;
            min-width: 120px;
        }

        .payment-method input[type="radio"] {
            display: none;
        }

        .payment-method label {
            display: block;
            padding: 15px;
            background: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .payment-method input[type="radio"]:checked + label {
            border-color: #1a237e;
            background: #e3f2fd;
            color: #1a237e;
        }

        .payment-icon {
            font-size: 1.5rem;
            margin-bottom: 5px;
            display: block;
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
                <li><a href="client.php">Boutique</a></li>
                <li><a href="about.php">À propos</a></li>
                <li><a href="service.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php">Déconnexion</a></li>
            </ul>
            <div class="user-actions">
                <button class="action-btn" onclick="openFavorites()">
                    ❤️ Favoris <span class="badge" id="favoritesCount">0</span>
                </button>
                <button class="action-btn" onclick="openCart()">
                    🛒 Panier <span class="badge" id="cartCount">0</span>
                </button>
                <button class="action-btn" onclick="openOrders()">
                    📦 Mes Commandes <span class="badge" id="ordersCount">0</span>
                </button>
            </div>
        </nav>
    </header>
    
    <div class="user-info">
        Bienvenue, <strong><?php echo htmlspecialchars($user['name']); ?></strong> ! 
        <?php 
        if (isset($user['created_at'])) {
            $accountAge = time() - strtotime($user['created_at']);
            if ($accountAge < 3600) {
                echo '<span style="color: #4caf50;">(Nouveau sportif)</span>';
            }
        }
        ?>
    </div>
    
    <div class="filters-container">
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Rechercher un équipement...">
        </div>
        <div class="category-filter" id="categoryFilter">
            <button class="category-btn active" data-category="all">Tous</button>
            <button class="category-btn" data-category="Running">Running</button>
            <button class="category-btn" data-category="Fitness">Fitness</button>
            <button class="category-btn" data-category="Football">Football</button>
            <button class="category-btn" data-category="Basketball">Basketball</button>
            <button class="category-btn" data-category="Tennis">Tennis</button>
            <button class="category-btn" data-category="Natation">Natation</button>
            <button class="category-btn" data-category="Vêtements">Vêtements</button>
            <button class="category-btn" data-category="Accessoires">Accessoires</button>
        </div>
    </div>
    
    <div class="products-container">
        <h2 class="section-title">Nos Équipements Sportifs</h2>
        <div class="products-grid" id="productsGrid">
            <div class="loading-spinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement des équipements...</p>
            </div>
        </div>
    </div>

    <!-- Modal Panier -->
    <div id="cartModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🛒 Mon Panier</h2>
                <span class="close" onclick="closeCart()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="cartItems"></div>
                <div class="cart-total">
                    Total: <span id="cartTotal">0.00</span> DH
                </div>
                <div class="payment-options" id="paymentSection" style="display: none;">
                    <div class="payment-title">💳 Méthode de Paiement</div>
                    <div class="payment-methods">
                        <div class="payment-method">
                            <input type="radio" id="cash" name="payment" value="cash" checked>
                            <label for="cash">
                                <span class="payment-icon">💵</span>
                                Paiement Cash
                            </label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" id="card" name="payment" value="card">
                            <label for="card">
                                <span class="payment-icon">💳</span>
                                Paiement Carte
                            </label>
                        </div>
                    </div>
                </div>
                <button class="checkout-btn" onclick="proceedToCheckout()" id="checkoutBtn">Commander Maintenant</button>
            </div>
        </div>
    </div>

    <!-- Modal Favoris -->
    <div id="favoritesModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>❤️ Mes Favoris</h2>
                <span class="close" onclick="closeFavorites()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="favoritesList" class="favorites-grid"></div>
            </div>
        </div>
    </div>

    <!-- Modal Commandes -->
    <div id="ordersModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📦 Mes Commandes</h2>
                <span class="close" onclick="closeOrders()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="ordersList" class="orders-list"></div>
            </div>
        </div>
    </div>

    <!-- Modal Détails Produit -->
    <div id="productDetailsModal" class="modal product-details-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📋 Détails du Produit</h2>
                <span class="close" onclick="closeProductDetails()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="productDetailsContent" class="product-details">
                    <!-- Contenu chargé dynamiquement -->
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="pied">&copy; 2025 Sport Style. Tous droits réservés.</div>
    </footer>
    
    <script>
        let productsLoaded = false;
        let currentCategory = 'all';
        let allProducts = [];
        let isLoading = false;

        // Chargement des produits
        async function loadProducts() {
            if (isLoading) return;
            isLoading = true;
            
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = `
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement des équipements...</p>
                </div>
            `;

            try {
                console.log('🔄 Chargement des produits...');
                const response = await fetch('products.php');
                
                if (!response.ok) {
                    throw new Error(`Erreur HTTP: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('📦 Données reçues:', data);
                
                grid.innerHTML = '';
                
                if (data.error) {
                    grid.innerHTML = '<div class="error-message">Erreur: ' + data.error + '</div>';
                    return;
                }
                
                if (!Array.isArray(data)) {
                    console.error('Réponse non-tableau:', data);
                    grid.innerHTML = '<div class="error-message">Format de données invalide du serveur</div>';
                    return;
                }
                
                if (data.length === 0) {
                    grid.innerHTML = '<div class="error-message">Aucun équipement disponible pour le moment.</div>';
                    return;
                }

                allProducts = data;
                
                let productsHTML = '';
                data.forEach(product => {
                    const imageUrl = product.image ? `images/${product.image}` : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSIzMCIgeT0iMzUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+🏃‍♂️</dGV4dD4KPC9zdmc+';
                    const isOutOfStock = product.quantity <= 0;
                    const stockStatus = isOutOfStock ? 
                        '<div class="stock-info stock-out">🔴 Rupture de stock</div>' : 
                        `<div class="stock-info stock-available">🟢 ${product.quantity} en stock</div>`;
                    
                    productsHTML += `
                        <div class="product-card ${isOutOfStock ? 'out-of-stock' : ''}" 
                             data-category="${product.category}"
                             data-name="${product.name.toLowerCase()}"
                             style="opacity: 0; transform: translateY(20px); transition: all 0.5s ease;">
                            <img src="${imageUrl}" alt="${product.name}" class="product-image" 
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSIzMCIgeT0iMzUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+🏃‍♂️</dGV4dD4KPC9zdmc+'">
                            <div class="product-info">
                                <div class="product-category">${product.category}</div>
                                <h3 class="product-title">${product.name}</h3>
                                <div class="product-price">${parseFloat(product.price).toFixed(2)} DH</div>
                                ${stockStatus}
                                ${product.description ? `<div class="product-description">${product.description}</div>` : ''}
                                <div class="product-actions">
                                    <button class="favorite-btn" onclick="toggleFavorite(this, ${product.id})">
                                        <span class="heart-icon"></span>
                                    </button>
                                    <button class="add-to-cart" onclick="addToCart(${product.id})" ${isOutOfStock ? 'disabled' : ''}>
                                        ${isOutOfStock ? 'Rupture de stock' : 'Ajouter au panier'}
                                    </button>
                                    <button class="view-details" onclick="viewDetails(${product.id})">Détails</button>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                grid.innerHTML = productsHTML;
                productsLoaded = true;
                
                setTimeout(() => {
                    const cards = document.querySelectorAll('.product-card');
                    cards.forEach((card, index) => {
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 100);
                    });
                }, 100);
                
                loadFavorites();
                updateCartCount();
                updateFavoritesCount();
                updateOrdersCount();
                console.log('✅ Produits chargés avec succès');
                
            } catch (error) {
                console.error('❌ Erreur:', error);
                grid.innerHTML = '<div class="error-message">Erreur de chargement des équipements: ' + error.message + '</div>';
            } finally {
                isLoading = false;
            }
        }

        // Gestion du Panier
        function getCart() {
            return JSON.parse(localStorage.getItem('cart') || '[]');
        }

        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
        }

        function updateCartCount() {
            const cart = getCart();
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = totalItems;
        }

        function addToCart(productId) {
            const cart = getCart();
            const product = allProducts.find(p => p.id == productId);
            
            if (!product) {
                alert('❌ Produit non trouvé');
                return;
            }

            // Vérifier le stock
            const existingItem = cart.find(item => item.id == productId);
            const requestedQuantity = existingItem ? existingItem.quantity + 1 : 1;
            
            if (product.quantity < requestedQuantity) {
                alert(`❌ Stock insuffisant!\nStock disponible: ${product.quantity}`);
                return;
            }

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: productId,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1
                });
            }
            
            saveCart(cart);
            
            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = '✅ Ajouté!';
            btn.style.background = '#4caf50';
            
            setTimeout(() => {
                btn.textContent = originalText;
                btn.style.background = '';
            }, 1000);
        }

        function openCart() {
            const modal = document.getElementById('cartModal');
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const checkoutBtn = document.getElementById('checkoutBtn');
            const paymentSection = document.getElementById('paymentSection');
            
            const cart = getCart();
            
            if (cart.length === 0) {
                cartItems.innerHTML = '<div class="empty-cart">🛒 Votre panier est vide</div>';
                cartTotal.textContent = '0.00';
                checkoutBtn.disabled = true;
                paymentSection.style.display = 'none';
            } else {
                let itemsHTML = '';
                let total = 0;
                let hasStockIssues = false;
                
                cart.forEach(item => {
                    const product = allProducts.find(p => p.id == item.id);
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    const imageUrl = item.image ? `images/${item.image}` : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSI0MCIgeT0iNDUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+🏃‍♂️</dGV4dD4KPC9zdmc+';
                    
                    // Vérifier le stock pour chaque article
                    const stockAvailable = product ? product.quantity >= item.quantity : false;
                    if (!stockAvailable) {
                        hasStockIssues = true;
                    }
                    
                    itemsHTML += `
                        <div class="cart-item">
                            <img src="${imageUrl}" alt="${item.name}" class="cart-item-image">
                            <div class="cart-item-details">
                                <div class="cart-item-name">${item.name}</div>
                                <div class="cart-item-price">${parseFloat(item.price).toFixed(2)} DH</div>
                                ${!stockAvailable ? '<div class="stock-out" style="font-size: 0.8rem;">❌ Stock insuffisant</div>' : ''}
                            </div>
                            <div class="cart-item-controls">
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                                <span class="cart-item-quantity">${item.quantity}</span>
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                                <button class="remove-btn" onclick="removeFromCart(${item.id})">🗑️</button>
                            </div>
                        </div>
                    `;
                });
                
                cartItems.innerHTML = itemsHTML;
                cartTotal.textContent = total.toFixed(2);
                checkoutBtn.disabled = hasStockIssues || cart.length === 0;
                paymentSection.style.display = hasStockIssues ? 'none' : 'block';
            }
            
            modal.style.display = 'block';
        }

        function closeCart() {
            document.getElementById('cartModal').style.display = 'none';
        }

        function updateQuantity(productId, change) {
            const cart = getCart();
            const item = cart.find(item => item.id == productId);
            
            if (item) {
                const newQuantity = item.quantity + change;
                
                // Vérifier le stock avant de mettre à jour la quantité
                const product = allProducts.find(p => p.id == productId);
                if (change > 0 && product && newQuantity > product.quantity) {
                    alert(`❌ Stock insuffisant!\nStock disponible: ${product.quantity}`);
                    return;
                }
                
                if (newQuantity <= 0) {
                    removeFromCart(productId);
                } else {
                    item.quantity = newQuantity;
                    saveCart(cart);
                    openCart();
                }
            }
        }

        function removeFromCart(productId) {
            const cart = getCart().filter(item => item.id != productId);
            saveCart(cart);
            openCart();
        }

        // Gestion des Commandes
        function getOrders() {
            return JSON.parse(localStorage.getItem('orders') || '[]');
        }

        function saveOrders(orders) {
            localStorage.setItem('orders', JSON.stringify(orders));
            updateOrdersCount();
        }

        function updateOrdersCount() {
            const orders = getOrders();
            document.getElementById('ordersCount').textContent = orders.length;
        }

        // Fonction pour procéder au paiement
        async function proceedToCheckout() {
            const cart = getCart();
            if (cart.length === 0) {
                alert('❌ Votre panier est vide!');
                return;
            }
            
            // Récupérer la méthode de paiement sélectionnée
            const paymentMethod = document.querySelector('input[name="payment"]:checked').value;
            
            // Vérifier le stock avant de passer commande
            try {
                for (const item of cart) {
                    const product = allProducts.find(p => p.id == item.id);
                    if (!product) {
                        alert(`❌ Produit "${item.name}" non trouvé`);
                        return;
                    }
                    if (product.quantity < item.quantity) {
                        alert(`❌ Stock insuffisant pour "${item.name}"\nStock disponible: ${product.quantity}\nQuantité demandée: ${item.quantity}`);
                        return;
                    }
                }

                // Mettre à jour les quantités dans la base de données
                const updatePromises = cart.map(item => {
                    const product = allProducts.find(p => p.id == item.id);
                    return fetch(`products.php?id=${item.id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            name: product.name,
                            category: product.category,
                            price: product.price,
                            quantity: product.quantity - item.quantity,
                            brand: product.brand || '',
                            description: product.description || '',
                            image: product.image || ''
                        })
                    });
                });

                const results = await Promise.all(updatePromises);
                
                // Vérifier si toutes les mises à jour ont réussi
                for (const result of results) {
                    const data = await result.json();
                    if (!data.success) {
                        throw new Error(data.error || 'Erreur lors de la mise à jour du stock');
                    }
                }

                const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                
                // Créer une nouvelle commande avec méthode de paiement
                const orders = getOrders();
                const newOrder = {
                    id: 'CMD-' + Date.now(),
                    date: new Date().toLocaleString('fr-FR'),
                    status: 'completed',
                    items: [...cart],
                    total: total,
                    paymentMethod: paymentMethod // Ajout de la méthode de paiement
                };
                
                orders.unshift(newOrder);
                saveOrders(orders);
                
                // Message de confirmation selon la méthode de paiement
                let paymentMessage = '';
                if (paymentMethod === 'cash') {
                    paymentMessage = '\n💵 Paiement en espèces à la livraison';
                } else {
                    paymentMessage = '\n💳 Paiement par carte - Merci pour votre confiance';
                }
                
                alert(`✅ Commande passée!\nNuméro: ${newOrder.id}\nTotal: ${total.toFixed(2)} DH${paymentMessage}\n\nMerci pour votre achat!`);
                
                // Vider le panier et recharger les produits
                localStorage.removeItem('cart');
                closeCart();
                updateCartCount();
                loadProducts(); // Recharger pour avoir les nouvelles quantités
                
            } catch (error) {
                console.error('Erreur lors de la commande:', error);
                alert('❌ Erreur lors de la commande: ' + error.message);
            }
        }

        function openOrders() {
            const modal = document.getElementById('ordersModal');
            const ordersList = document.getElementById('ordersList');
            const orders = getOrders();
            
            if (orders.length === 0) {
                ordersList.innerHTML = '<div class="empty-cart">📦 Aucune commande passée</div>';
            } else {
                let ordersHTML = '';
                
                orders.forEach(order => {
                    const paymentIcon = order.paymentMethod === 'cash' ? '💵' : '💳';
                    const paymentText = order.paymentMethod === 'cash' ? 'Espèces' : 'Carte';
                    
                    ordersHTML += `
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <div class="order-id">Commande ${order.id}</div>
                                    <div class="order-date">${order.date}</div>
                                    <div class="order-payment" style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                                        ${paymentIcon} ${paymentText}
                                    </div>
                                </div>
                                <div class="order-status ${order.status}">
                                    ${order.status === 'completed' ? '✅ Livré' : 
                                      order.status === 'pending' ? '⏳ En cours' : 
                                      '❌ Annulé'}
                                </div>
                            </div>
                            <div class="order-items">
                                ${order.items.map(item => `
                                    <div class="order-item">
                                        <div class="order-item-name">${item.name}</div>
                                        <div class="order-item-quantity">x${item.quantity}</div>
                                        <div class="order-item-price">${(item.price * item.quantity).toFixed(2)} DH</div>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="order-total">
                                Total: ${order.total.toFixed(2)} DH
                            </div>
                        </div>
                    `;
                });
                
                ordersList.innerHTML = ordersHTML;
            }
            
            modal.style.display = 'block';
        }

        function closeOrders() {
            document.getElementById('ordersModal').style.display = 'none';
        }

        // Gestion des Favoris
        function getFavorites() {
            return JSON.parse(localStorage.getItem('favorites') || '[]');
        }

        function saveFavorites(favorites) {
            localStorage.setItem('favorites', JSON.stringify(favorites));
            updateFavoritesCount();
        }

        function updateFavoritesCount() {
            const favorites = getFavorites();
            document.getElementById('favoritesCount').textContent = favorites.length;
        }

        function toggleFavorite(button, productId) {
            const favorites = getFavorites();
            const index = favorites.indexOf(productId);
            
            if (index > -1) {
                favorites.splice(index, 1);
                button.classList.remove('active');
            } else {
                favorites.push(productId);
                button.classList.add('active');
            }
            
            saveFavorites(favorites);
        }

        function loadFavorites() {
            const favorites = getFavorites();
            favorites.forEach(productId => {
                const favoriteBtn = document.querySelector(`.favorite-btn[onclick="toggleFavorite(this, ${productId})"]`);
                if (favoriteBtn) {
                    favoriteBtn.classList.add('active');
                }
            });
        }

        function openFavorites() {
            const modal = document.getElementById('favoritesModal');
            const favoritesList = document.getElementById('favoritesList');
            const favorites = getFavorites();
            
            if (favorites.length === 0) {
                favoritesList.innerHTML = '<div class="empty-cart">❤️ Aucun produit en favoris</div>';
            } else {
                let favoritesHTML = '';
                
                favorites.forEach(productId => {
                    const product = allProducts.find(p => p.id == productId);
                    if (product) {
                        const imageUrl = product.image ? `images/${product.image}` : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgdmlld0JveD0iMCAwIDIwMCAxNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMTUwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSIxMDAiIHk9Ijc1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiPuKXjzwvdGV4dD4KPC9zdmc+';
                        const isOutOfStock = product.quantity <= 0;
                        
                        favoritesHTML += `
                            <div class="favorite-item">
                                <img src="${imageUrl}" alt="${product.name}" class="favorite-item-image">
                                <h4>${product.name}</h4>
                                <div class="product-price">${parseFloat(product.price).toFixed(2)} DH</div>
                                <div class="stock-info ${isOutOfStock ? 'stock-out' : 'stock-available'}">
                                    ${isOutOfStock ? '🔴 Rupture' : '🟢 En stock'}
                                </div>
                                <button class="add-to-cart" onclick="addToCart(${product.id})" ${isOutOfStock ? 'disabled' : ''}>
                                    ${isOutOfStock ? 'Rupture de stock' : 'Ajouter au panier'}
                                </button>
                                <button class="remove-favorite" onclick="removeFavorite(${product.id})">Retirer des favoris</button>
                            </div>
                        `;
                    }
                });
                
                favoritesList.innerHTML = favoritesHTML;
            }
            
            modal.style.display = 'block';
        }

        function closeFavorites() {
            document.getElementById('favoritesModal').style.display = 'none';
        }

        function removeFavorite(productId) {
            const favorites = getFavorites().filter(id => id != productId);
            saveFavorites(favorites);
            
            const favoriteBtn = document.querySelector(`.favorite-btn[onclick="toggleFavorite(this, ${productId})"]`);
            if (favoriteBtn) {
                favoriteBtn.classList.remove('active');
            }
            
            openFavorites();
        }

        // Fonction pour afficher les détails du produit
        function viewDetails(productId) {
            const product = allProducts.find(p => p.id == productId);
            if (!product) {
                alert('❌ Produit non trouvé');
                return;
            }

            const modal = document.getElementById('productDetailsModal');
            const content = document.getElementById('productDetailsContent');
            
            const imageUrl = product.image ? `images/${product.image}` : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSIzMCIgeT0iMzUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+🏃‍♂️</dGV4dD4KPC9zdmc+';
            const isOutOfStock = product.quantity <= 0;
            
            content.innerHTML = `
                <div class="product-details-image-container">
                    <img src="${imageUrl}" alt="${product.name}" class="product-details-image"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSIzMCIgeT0iMzUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+🏃‍♂️</dGV4dD4KPC9zdmc+'">
                </div>
                <div class="product-details-info">
                    <h3>${product.name}</h3>
                    <div class="product-details-category">${product.category}</div>
                    <div class="product-details-price">${parseFloat(product.price).toFixed(2)} DH</div>
                    <div class="product-details-stock ${isOutOfStock ? 'stock-out' : 'stock-available'}">
                        ${isOutOfStock ? '🔴 Rupture de stock' : `🟢 ${product.quantity} unités disponibles`}
                    </div>
                    ${product.brand ? `<div class="product-details-brand"><strong>Marque:</strong> ${product.brand}</div>` : ''}
                    ${product.description ? `<div class="product-details-description"><strong>Description:</strong><br>${product.description}</div>` : '<div class="product-details-description">Aucune description disponible.</div>'}
                    <div class="product-actions" style="margin-top: 20px;">
                        <button class="favorite-btn" onclick="toggleFavorite(this, ${product.id})">
                            <span class="heart-icon"></span>
                        </button>
                        <button class="add-to-cart" onclick="addToCart(${product.id}); closeProductDetails();" ${isOutOfStock ? 'disabled' : ''} style="flex: 2;">
                            ${isOutOfStock ? 'Rupture de stock' : 'Ajouter au panier'}
                        </button>
                    </div>
                </div>
            `;
            
            // Charger l'état favori
            const favorites = getFavorites();
            const favoriteBtn = content.querySelector('.favorite-btn');
            if (favorites.includes(productId)) {
                favoriteBtn.classList.add('active');
            }
            
            modal.style.display = 'block';
        }

        function closeProductDetails() {
            document.getElementById('productDetailsModal').style.display = 'none';
        }

        // Filtrage par catégorie
        function filterByCategory(category) {
            currentCategory = category;
            
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.category === category) {
                    btn.classList.add('active');
                }
            });
            
            const products = document.querySelectorAll('.product-card');
            let visibleCount = 0;
            
            products.forEach((product, index) => {
                const productCategory = product.dataset.category;
                
                if (category === 'all' || productCategory === category) {
                    product.style.display = 'block';
                    setTimeout(() => {
                        product.style.opacity = '1';
                        product.style.transform = 'translateY(0)';
                    }, index * 50);
                    visibleCount++;
                } else {
                    product.style.opacity = '0';
                    product.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        product.style.display = 'none';
                    }, 300);
                }
            });

            if (visibleCount === 0) {
                const grid = document.getElementById('productsGrid');
                const existingMessage = grid.querySelector('.no-products-message');
                if (!existingMessage) {
                    const message = document.createElement('div');
                    message.className = 'error-message no-products-message';
                    message.textContent = 'Aucun produit trouvé dans cette catégorie.';
                    grid.appendChild(message);
                }
            } else {
                const message = document.querySelector('.no-products-message');
                if (message) message.remove();
            }
        }

        // Recherche en temps réel
        let searchTimeout;
        document.getElementById('searchInput').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const searchTerm = this.value.toLowerCase().trim();
                filterProducts(searchTerm);
            }, 300);
        });

        function filterProducts(searchTerm) {
            const products = document.querySelectorAll('.product-card');
            let visibleCount = 0;

            products.forEach((product, index) => {
                const productName = product.dataset.name;
                const productCategory = product.dataset.category.toLowerCase();
                const matchesSearch = !searchTerm || 
                    productName.includes(searchTerm) || 
                    productCategory.includes(searchTerm);
                const matchesCategory = currentCategory === 'all' || 
                    product.dataset.category === currentCategory;

                if (matchesSearch && matchesCategory) {
                    product.style.display = 'block';
                    setTimeout(() => {
                        product.style.opacity = '1';
                        product.style.transform = 'translateY(0)';
                    }, index * 50);
                    visibleCount++;
                } else {
                    product.style.opacity = '0';
                    product.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        product.style.display = 'none';
                    }, 300);
                }
            });

            if (visibleCount === 0) {
                const grid = document.getElementById('productsGrid');
                const noResults = document.createElement('div');
                noResults.className = 'error-message';
                noResults.textContent = 'Aucun produit ne correspond à votre recherche.';
                if (!grid.querySelector('.error-message:not(.no-products-message)')) {
                    grid.appendChild(noResults);
                }
            } else {
                const errorMessage = grid.querySelector('.error-message:not(.no-products-message)');
                if (errorMessage) {
                    errorMessage.remove();
                }
            }
        }

        // Initialisation des événements
        function initializeEvents() {
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const category = this.dataset.category;
                    filterByCategory(category);
                });
            });

            window.addEventListener('click', function(event) {
                const cartModal = document.getElementById('cartModal');
                const favoritesModal = document.getElementById('favoritesModal');
                const ordersModal = document.getElementById('ordersModal');
                const productDetailsModal = document.getElementById('productDetailsModal');
                
                if (event.target === cartModal) closeCart();
                if (event.target === favoritesModal) closeFavorites();
                if (event.target === ordersModal) closeOrders();
                if (event.target === productDetailsModal) closeProductDetails();
            });

            console.log('🎯 Événements initialisés');
        }

        // Charger les produits au démarrage
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Page client chargée');
            loadProducts();
            initializeEvents();
        });
    </script>
</body>
</html>