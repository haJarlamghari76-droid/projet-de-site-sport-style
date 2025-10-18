<?php
// test_system.php - Fichier de diagnostic complet
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test du Système</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>🔧 Test du Système Sport Style</h1>
        
        <?php
        // Test de la base de données
        echo "<h3 class='mt-4'>1. Test Base de Données</h3>";
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=sport_style;charset=utf8", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "<div class='alert alert-success'>✅ Connexion BD réussie</div>";
            
            // Test de la table products
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
            $result = $stmt->fetch();
            echo "<div class='alert alert-info'>📊 Table 'products' existe (" . $result['count'] . " produits)</div>";
            
            // Afficher les produits
            $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 5");
            $products = $stmt->fetchAll();
            
            if ($products) {
                echo "<h5>Derniers produits:</h5>";
                foreach ($products as $product) {
                    echo "<div class='card mb-2'>";
                    echo "<div class='card-body'>";
                    echo "<strong>#" . $product['id'] . " " . $product['name'] . "</strong><br>";
                    echo "Catégorie: " . $product['category'] . " | Prix: " . $product['price'] . " DH";
                    echo "</div></div>";
                }
            }
            
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>❌ Erreur BD: " . $e->getMessage() . "</div>";
        }

        // Test des fichiers
        echo "<h3 class='mt-4'>2. Test des Fichiers</h3>";
        $files = ['products.php', 'upload.php', 'admin.php'];
        foreach ($files as $file) {
            if (file_exists($file)) {
                echo "<div class='alert alert-success'>✅ Fichier $file existe</div>";
            } else {
                echo "<div class='alert alert-danger'>❌ Fichier $file manquant</div>";
            }
        }

        // Test du dossier images
        echo "<h3 class='mt-4'>3. Test des Permissions</h3>";
        if (!is_dir('images')) {
            if (mkdir('images', 0755)) {
                echo "<div class='alert alert-success'>✅ Dossier 'images' créé</div>";
            } else {
                echo "<div class='alert alert-danger'>❌ Impossible de créer le dossier 'images'</div>";
            }
        } else {
            echo "<div class='alert alert-success'>✅ Dossier 'images' existe</div>";
            if (is_writable('images')) {
                echo "<div class='alert alert-success'>✅ Dossier 'images' accessible en écriture</div>";
            } else {
                echo "<div class='alert alert-danger'>❌ Dossier 'images' non accessible en écriture</div>";
            }
        }
        ?>

        <h3 class='mt-4'>4. Test d'Ajout de Produit</h3>
        <div class="card">
            <div class="card-body">
                <form id="testForm">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" class="form-control mb-2" name="name" placeholder="Nom du produit" value="Test Produit" required>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select mb-2" name="category" required>
                                <option value="Test">Test</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control mb-2" name="price" placeholder="Prix" value="99.99" step="0.01" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control mb-2" name="quantity" placeholder="Quantité" value="10" required>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary">Tester</button>
                        </div>
                    </div>
                </form>
                <div id="testResult" class="mt-3"></div>
            </div>
        </div>

        <h3 class='mt-4'>5. Logs des Erreurs</h3>
        <div class="card">
            <div class="card-body">
                <button onclick="checkErrors()" class="btn btn-warning">Vérifier les erreurs PHP</button>
                <div id="errorLog" class="mt-3"></div>
            </div>
        </div>
    </div>

    <script>
        // Test d'ajout de produit
        document.getElementById('testForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const resultDiv = document.getElementById('testResult');
            resultDiv.innerHTML = '<div class="alert alert-info">⏳ Test en cours...</div>';

            const formData = new FormData(this);
            const testData = {
                name: formData.get('name'),
                category: formData.get('category'),
                price: parseFloat(formData.get('price')),
                quantity: parseInt(formData.get('quantity')),
                brand: 'Test Brand',
                description: 'Description de test'
            };

            try {
                const response = await fetch('products.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(testData)
                });

                const data = await response.json();
                console.log('Réponse test:', data);

                if (data.success) {
                    resultDiv.innerHTML = `<div class="alert alert-success">
                        ✅ TEST RÉUSSI!<br>
                        Message: ${data.message}<br>
                        ID: ${data.id}
                    </div>`;
                } else {
                    resultDiv.innerHTML = `<div class="alert alert-danger">
                        ❌ TEST ÉCHOUÉ<br>
                        Erreur: ${data.error}
                    </div>`;
                }
            } catch (error) {
                resultDiv.innerHTML = `<div class="alert alert-danger">
                    ❌ ERREUR: ${error.message}
                </div>`;
            }
        });

        function checkErrors() {
            const errorLog = document.getElementById('errorLog');
            errorLog.innerHTML = '<div class="alert alert-info">Vérification des erreurs...</div>';
            
            // Test products.php
            fetch('products.php')
                .then(response => response.text())
                .then(data => {
                    if (data.includes('<b>') || data.includes('<br>')) {
                        errorLog.innerHTML = `<div class="alert alert-danger">
                            ❌ products.php contient des erreurs HTML:<br>
                            <pre>${data.substring(0, 500)}</pre>
                        </div>`;
                    } else {
                        errorLog.innerHTML = '<div class="alert alert-success">✅ Aucune erreur HTML détectée</div>';
                    }
                })
                .catch(error => {
                    errorLog.innerHTML = `<div class="alert alert-danger">❌ Erreur: ${error.message}</div>`;
                });
        }
    </script>
</body>
</html>