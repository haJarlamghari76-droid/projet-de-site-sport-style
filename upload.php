<?php
header('Content-Type: application/json; charset=utf-8');

try {
    // Vérifier si un fichier a été uploadé
    if (!isset($_FILES['productImage'])) {
        throw new Exception('Aucun fichier reçu');
    }
    
    $file = $_FILES['productImage'];
    
    // Vérifier les erreurs d'upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Erreur lors du téléchargement du fichier');
    }
    
    // Vérifier la taille (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Fichier trop volumineux (maximum 5MB)');
    }
    
    // Vérifier le type de fichier
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = mime_content_type($file['tmp_name']);
    
    if (!in_array($fileType, $allowedTypes)) {
        throw new Exception('Type de fichier non autorisé. Types acceptés: JPG, PNG, GIF, WEBP');
    }
    
    // Créer le dossier images s'il n'existe pas
    $uploadDir = 'images/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Générer un nom de fichier unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = 'product_' . uniqid() . '.' . $extension;
    $filePath = $uploadDir . $fileName;
    
    // Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        echo json_encode([
            'success' => true,
            'fileName' => $fileName,
            'message' => '✅ Image téléchargée avec succès'
        ]);
    } else {
        throw new Exception('Erreur lors du déplacement du fichier');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>