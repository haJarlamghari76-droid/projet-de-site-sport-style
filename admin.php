<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Sport Style</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-brand .SPORT {
            font-weight: bold;
            color: #e53935;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 500;
        }
        .navbar-nav .nav-link {
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        .navbar-nav .nav-link:hover {
            color: #e53935 !important;
        }
        .navbar img.imagee {
            height: 40px;
            margin-right: 10px;
            border-radius: 50%;
        }
        .admin-panel {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 20px;
        }
        .admin-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn-custom {
            background: #1a237e;
            border: none;
        }
        .btn-custom:hover {
            background: #283593;
        }
        .table-responsive {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logout-btn {
            background: #e53935;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            text-decoration: none;
        }
        .logout-btn:hover {
            background: #c62828;
            color: white;
        }
        .product-image-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        .sport-category {
            background: #e3f2fd;
            color: #1a237e;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
        }
        .image-upload-container {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .image-upload-container:hover {
            border-color: #1a237e;
            background: #e3f2fd;
        }
        .image-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            display: none;
            margin: 10px auto;
        }
        .upload-icon {
            font-size: 3rem;
            color: #6c757d;
            margin-bottom: 10px;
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
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
<image  class="log" src="logo.png">
                <span class="logo"><span class="SPORT">Sport</span> Style - Admin</span>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="client.php">Boutique</a>
                <a class="nav-link" href="about.php">À propos</a>
                <a class="nav-link" href="service.php">Services</a>
                <a class="nav-link" href="contact.php">Contact</a>
                <a class="nav-link logout-btn" href="logout.php">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="admin-panel">
        <div class="container">
            <div class="admin-header">
                <h2>👋 Bienvenue, <?php echo htmlspecialchars($_SESSION['user']['name']); ?> (Administrateur)</h2>
                <p class="text-muted">Gestion des équipements sportifs</p>
            </div>

            <!-- Formulaire d'ajout/modification -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 id="formTitle">🏃‍♂️ Ajouter un Nouvel Équipement</h5>
                </div>
                <div class="card-body">
                    <form id="productForm" enctype="multipart/form-data">
                        <input type="hidden" id="productId">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom du produit *</label>
                                <input type="text" class="form-control" id="productName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Catégorie *</label>
                                <select class="form-select" id="productCategory" required>
                                    <option value="">Choisir une catégorie</option>
                                    <option value="Running">Running</option>
                                    <option value="Fitness">Fitness</option>
                                    <option value="Football">Football</option>
                                    <option value="Basketball">Basketball</option>
                                    <option value="Tennis">Tennis</option>
                                    <option value="Natation">Natation</option>
                                    <option value="Vêtements">Vêtements</option>
                                    <option value="Accessoires">Accessoires</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Prix (DH) *</label>
                                <input type="number" class="form-control" id="productPrice" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Quantité *</label>
                                <input type="number" class="form-control" id="productQuantity" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Marque</label>
                                <input type="text" class="form-control" id="productBrand" placeholder="Ex: Nike, Adidas">
                            </div>
                        </div>

                        <!-- Upload d'image -->
                        <div class="mb-3">
                            <label class="form-label">Image du produit</label>
                            <div class="image-upload-container" onclick="document.getElementById('imageUpload').click()">
                                <div class="upload-icon">📷</div>
                                <p class="mb-1">Cliquez pour télécharger une image</p>
                                <small class="text-muted">Formats: JPG, PNG, GIF, WEBP (max 5MB)</small>
                                <input type="file" id="imageUpload" accept="image/*" style="display: none" onchange="handleImageUpload(event)">
                                <img id="imagePreview" class="image-preview" alt="Aperçu de l'image">
                            </div>
                            <input type="hidden" id="productImage" name="productImage">
                            <div id="uploadStatus" class="mt-2"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="productDescription" rows="3" placeholder="Décrivez le produit..."></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-custom text-white flex-fill" id="submitBtn">
                                ➕ Ajouter l'Équipement
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="resetForm()" id="cancelBtn" style="display:none;">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des produits -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📋 Liste des Équipements Sportifs</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="loadProducts()">
                        🔄 Actualiser
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Catégorie</th>
                                    <th>Prix</th>
                                    <th>Quantité</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productsTable">
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Chargement des équipements...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let editingProductId = null;
        let isLoading = false;
        let currentImageFile = null;

        // Gestion de l'upload d'image
        function handleImageUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Vérification de la taille
            if (file.size > 5 * 1024 * 1024) {
                showUploadStatus('Fichier trop volumineux (max 5MB)', 'error');
                return;
            }

            // Aperçu de l'image
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.style.display = 'block';
                currentImageFile = file;
                showUploadStatus('Image sélectionnée - Cliquez sur Enregistrer pour uploader', 'info');
            };
            reader.readAsDataURL(file);
        }

        function showUploadStatus(message, type) {
            const statusDiv = document.getElementById('uploadStatus');
            statusDiv.innerHTML = `<div class="alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        }

        // Upload de l'image
        async function uploadImage() {
            if (!currentImageFile) {
                return document.getElementById('productImage').value || '';
            }

            const formData = new FormData();
            formData.append('productImage', currentImageFile);

            try {
                const response = await fetch('upload.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showUploadStatus('✅ Image téléchargée avec succès', 'success');
                    document.getElementById('productImage').value = result.fileName;
                    return result.fileName;
                } else {
                    showUploadStatus('❌ ' + result.error, 'error');
                    throw new Error(result.error);
                }
            } catch (error) {
                console.error('Erreur upload:', error);
                showUploadStatus('❌ Erreur lors du téléchargement', 'error');
                throw error;
            }
        }

        // Chargement des produits
        async function loadProducts() {
            if (isLoading) return;
            isLoading = true;
            
            const table = document.getElementById('productsTable');
            table.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement des équipements...</p>
                    </td>
                </tr>
            `;

            try {
                const response = await fetch('products.php');
                const products = await response.json();
                
                table.innerHTML = '';
                
                if (products.error) {
                    table.innerHTML = `<tr><td colspan="7" class="text-center text-danger py-4">${products.error}</td></tr>`;
                    return;
                }
                
                if (products.length === 0) {
                    table.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                📭 Aucun équipement trouvé
                            </td>
                        </tr>
                    `;
                    return;
                }
                
                products.forEach(product => {
                    const imageUrl = product.image ? `images/${product.image}` : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSIzMCIgeT0iMzUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+🏃‍♂️</dGV4dD4KPC9zdmc+';
                    const row = `
                        <tr>
                            <td class="fw-bold">#${product.id}</td>
                            <td>
                                <img src="${imageUrl}" alt="${product.name}" 
                                     class="product-image-preview" 
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiByeD0iOCIgZmlsbD0iI0Y4RjlGQSIvPgo8dGV4dCB4PSIzMCIgeT0iMzUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+🏃‍♂️</dGV4dD4KPC9zdmc+'">
                            </td>
                            <td>
                                <strong>${product.name}</strong>
                                ${product.brand ? `<br><small class="text-muted">${product.brand}</small>` : ''}
                            </td>
                            <td><span class="sport-category">${product.category}</span></td>
                            <td><strong class="text-success">${parseFloat(product.price).toFixed(2)} DH</strong></td>
                            <td>
                                <span class="badge ${product.quantity > 0 ? 'bg-success' : 'bg-danger'}">
                                    ${product.quantity} en stock
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-warning" onclick="editProduct(${product.id})" title="Modifier">
                                        ✏️ Modifier
                                    </button>
                                    <button class="btn btn-danger" onclick="deleteProduct(${product.id})" title="Supprimer">
                                        🗑️ Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                    table.innerHTML += row;
                });
            } catch (error) {
                console.error('Erreur:', error);
                table.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-danger py-4">
                            ❌ Erreur de chargement des équipements
                        </td>
                    </tr>
                `;
            } finally {
                isLoading = false;
            }
        }

        // Édition d'un produit
        async function editProduct(id) {
            if (isLoading) return;
            
            try {
                const response = await fetch(`products.php?id=${id}`);
                const product = await response.json();
                
                if (product.error) {
                    alert('❌ Erreur: ' + product.error);
                    return;
                }

                // Remplir le formulaire
                document.getElementById('productId').value = product.id;
                document.getElementById('productName').value = product.name;
                document.getElementById('productCategory').value = product.category;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productQuantity').value = product.quantity;
                document.getElementById('productBrand').value = product.brand || '';
                document.getElementById('productDescription').value = product.description || '';
                document.getElementById('productImage').value = product.image || '';
                
                // Afficher l'image existante
                if (product.image) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = `images/${product.image}`;
                    preview.style.display = 'block';
                }
                
                // Changer l'interface
                document.getElementById('formTitle').textContent = '✏️ Modifier l\'Équipement';
                document.getElementById('submitBtn').textContent = '💾 Modifier l\'Équipement';
                document.getElementById('submitBtn').className = 'btn btn-success text-white';
                document.getElementById('cancelBtn').style.display = 'block';
                
                editingProductId = id;
                
                // Scroll vers le formulaire
                document.getElementById('productForm').scrollIntoView({ behavior: 'smooth' });
                
            } catch (error) {
                alert('❌ Erreur: ' + error.message);
            }
        }

        // Suppression d'un produit
        async function deleteProduct(id) {
            if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer cet équipement ? Cette action est irréversible.')) {
                return;
            }

            try {
                const response = await fetch(`products.php?id=${id}`, {
                    method: 'DELETE'
                });
                const data = await response.json();
                
                if (data.success) {
                    alert('✅ ' + (data.message || 'Équipement supprimé avec succès!'));
                    loadProducts();
                } else {
                    alert('❌ Erreur: ' + data.error);
                }
            } catch (error) {
                alert('❌ Erreur: ' + error.message);
            }
        }

        // Réinitialisation du formulaire
        function resetForm() {
            document.getElementById('productForm').reset();
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('uploadStatus').innerHTML = '';
            currentImageFile = null;
            
            document.getElementById('formTitle').textContent = '🏃‍♂️ Ajouter un Nouvel Équipement';
            document.getElementById('submitBtn').textContent = '➕ Ajouter l\'Équipement';
            document.getElementById('submitBtn').className = 'btn btn-custom text-white';
            document.getElementById('cancelBtn').style.display = 'none';
            editingProductId = null;
        }

        // SOUMISSION DU FORMULAIRE - CORRIGÉE
        document.getElementById('productForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (isLoading) return;
            isLoading = true;
            
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = '⏳ Traitement en cours...';
            submitBtn.disabled = true;

            try {
                // 1. Upload de l'image si une nouvelle image est sélectionnée
                let imageName = document.getElementById('productImage').value;
                if (currentImageFile) {
                    console.log('📤 Upload de l\'image...');
                    imageName = await uploadImage();
                    console.log('✅ Image uploadée:', imageName);
                }

                // 2. Préparation des données
                const productData = {
                    name: document.getElementById('productName').value.trim(),
                    category: document.getElementById('productCategory').value,
                    price: parseFloat(document.getElementById('productPrice').value),
                    quantity: parseInt(document.getElementById('productQuantity').value),
                    brand: document.getElementById('productBrand').value.trim(),
                    description: document.getElementById('productDescription').value.trim(),
                    image: imageName || ''
                };

                console.log('📝 Données à envoyer:', productData);

                // 3. Validation
                if (!productData.name || !productData.category || isNaN(productData.price) || isNaN(productData.quantity)) {
                    throw new Error('Veuillez remplir tous les champs obligatoires (*)');
                }

                if (productData.price <= 0) {
                    throw new Error('Le prix doit être supérieur à 0');
                }

                if (productData.quantity < 0) {
                    throw new Error('La quantité ne peut pas être négative');
                }

                // 4. Déterminer l'URL et la méthode
                let url = 'products.php';
                let method = 'POST';

                if (editingProductId) {
                    url = `products.php?id=${editingProductId}`;
                    method = 'PUT';
                }

                console.log(`🌐 Envoi ${method} vers: ${url}`);

                // 5. Envoi des données
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(productData)
                });

                // 6. Vérification de la réponse
                if (!response.ok) {
                    throw new Error(`Erreur HTTP: ${response.status}`);
                }

                const data = await response.json();
                console.log('📥 Réponse du serveur:', data);

                if (data.error) {
                    throw new Error(data.error);
                }

                if (!data.success) {
                    throw new Error('Erreur inconnue du serveur');
                }

                // 7. SUCCÈS
                alert('✅ ' + (data.message || 'Produit enregistré avec succès!'));
                resetForm();
                loadProducts(); // Recharger la liste
                
            } catch (error) {
                console.error('💥 Erreur détaillée:', error);
                alert('❌ Erreur: ' + error.message);
            } finally {
                // 8. Réinitialiser le bouton
                isLoading = false;
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });

        // Chargement initial
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
        });
    </script>
</body>
</html>