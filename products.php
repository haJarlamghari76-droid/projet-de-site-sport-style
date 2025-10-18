<?php
header('Content-Type: application/json; charset=utf-8');
ob_start();

// Configuration de la base de données
$host = 'localhost';
$dbname = 'sport_style';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $response = ['error' => 'Erreur de connexion à la base de données: ' . $e->getMessage()];
    ob_clean();
    echo json_encode($response);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // LISTER les produits
    try {
        if (isset($_GET['id'])) {
            // Récupérer un produit spécifique
            $productId = intval($_GET['id']);
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                ob_clean();
                echo json_encode($product, JSON_UNESCAPED_UNICODE);
            } else {
                ob_clean();
                echo json_encode(['error' => 'Produit non trouvé']);
            }
        } else {
            // Récupérer tous les produits
            $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ob_clean();
            echo json_encode($products, JSON_UNESCAPED_UNICODE);
        }
    } catch (Exception $e) {
        ob_clean();
        echo json_encode(['error' => 'Erreur lecture: ' . $e->getMessage()]);
    }
    exit;
}

if ($method === 'POST') {
    // AJOUTER un produit
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        ob_clean();
        echo json_encode(['error' => 'Données JSON invalides']);
        exit;
    }
    
    // Validation des champs obligatoires
    if (empty($input['name']) || empty($input['category']) || !isset($input['price']) || !isset($input['quantity'])) {
        ob_clean();
        echo json_encode(['error' => 'Tous les champs obligatoires doivent être remplis']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, price, quantity, brand, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $success = $stmt->execute([
            trim($input['name']),
            trim($input['category']),
            floatval($input['price']),
            intval($input['quantity']),
            isset($input['brand']) ? trim($input['brand']) : '',
            isset($input['description']) ? trim($input['description']) : '',
            isset($input['image']) ? trim($input['image']) : ''
        ]);
        
        if ($success) {
            $lastId = $pdo->lastInsertId();
            
            ob_clean();
            echo json_encode([
                'success' => true,
                'message' => '✅ Produit ajouté avec succès!',
                'id' => $lastId
            ]);
        } else {
            ob_clean();
            echo json_encode(['error' => '❌ Erreur lors de l\'ajout du produit']);
        }
    } catch (PDOException $e) {
        ob_clean();
        echo json_encode(['error' => '❌ Erreur base de données: ' . $e->getMessage()]);
    }
    exit;
}

if ($method === 'PUT') {
    // MODIFIER un produit
    if (!isset($_GET['id'])) {
        ob_clean();
        echo json_encode(['error' => 'ID produit manquant']);
        exit;
    }
    
    $productId = intval($_GET['id']);
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        ob_clean();
        echo json_encode(['error' => 'Données JSON invalides']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, quantity = ?, brand = ?, description = ?, image = ? WHERE id = ?");
        
        $success = $stmt->execute([
            trim($input['name']),
            trim($input['category']),
            floatval($input['price']),
            intval($input['quantity']),
            isset($input['brand']) ? trim($input['brand']) : '',
            isset($input['description']) ? trim($input['description']) : '',
            isset($input['image']) ? trim($input['image']) : '',
            $productId
        ]);
        
        if ($success) {
            ob_clean();
            echo json_encode([
                'success' => true,
                'message' => '✅ Produit modifié avec succès!'
            ]);
        } else {
            ob_clean();
            echo json_encode(['error' => '❌ Erreur lors de la modification']);
        }
    } catch (PDOException $e) {
        ob_clean();
        echo json_encode(['error' => '❌ Erreur base de données: ' . $e->getMessage()]);
    }
    exit;
}

if ($method === 'DELETE') {
    // SUPPRIMER un produit
    if (!isset($_GET['id'])) {
        ob_clean();
        echo json_encode(['error' => 'ID produit manquant']);
        exit;
    }
    
    $productId = intval($_GET['id']);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $success = $stmt->execute([$productId]);
        
        if ($success) {
            ob_clean();
            echo json_encode([
                'success' => true,
                'message' => '✅ Produit supprimé avec succès!'
            ]);
        } else {
            ob_clean();
            echo json_encode(['error' => '❌ Erreur lors de la suppression']);
        }
    } catch (PDOException $e) {
        ob_clean();
        echo json_encode(['error' => '❌ Erreur base de données: ' . $e->getMessage()]);
    }
    exit;
}

ob_clean();
echo json_encode(['error' => 'Méthode non supportée']);
?>