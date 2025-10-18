<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Config();
    $db = $database->getConnection();
    
    $action = $_POST['action'] ?? 'login';
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email'] ?? '');
    
    if ($action == 'register') {
        registerUser($db, $name, $phone, $email);
    } else {
        loginUser($db, $name, $phone);
    }
} else {
    header('Location: index.php');
    exit;
}

function registerUser($db, $name, $phone, $email) {
    $checkQuery = "SELECT * FROM users WHERE name = :name OR phone = :phone";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(':name', $name);
    $checkStmt->bindParam(':phone', $phone);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        echo "<script>
            alert('❌ Ce nom ou téléphone est déjà utilisé');
            window.location.href = 'index.php';
        </script>";
        exit;
    }
    
    $query = "INSERT INTO users (name, phone, role) VALUES (:name, :phone, 'client')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':phone', $phone);
    
    if ($stmt->execute()) {
        $userId = $db->lastInsertId();
        $getUserQuery = "SELECT * FROM users WHERE id = :id";
        $getUserStmt = $db->prepare($getUserQuery);
        $getUserStmt->bindParam(':id', $userId);
        $getUserStmt->execute();
        $user = $getUserStmt->fetch(PDO::FETCH_ASSOC);
        
        $_SESSION['user'] = $user;
        
        echo "<script>
            alert('✅ Compte créé avec succès ! Bienvenue $name');
            window.location.href = 'client.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Erreur lors de la création du compte');
            window.location.href = 'index.php';
        </script>";
    }
}

function loginUser($db, $name, $phone) {
    $query = "SELECT * FROM users WHERE name = :name AND phone = :phone";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['user'] = $user;
        
        if ($user['role'] == 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: client.php');
        }
        exit();
    } else {
        echo "<script>
            alert('❌ Identifiants incorrects');
            window.location.href = 'index.php';
        </script>";
    }
}
?>