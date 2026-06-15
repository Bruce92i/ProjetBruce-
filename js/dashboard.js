document.addEventListener('DOMContentLoaded', function() {
    // Check if the user is logged in
    if (localStorage.getItem('isLoggedIn') !== 'true') {
        window.location.href = 'login.html';
    }

    // Navigation links
    const productsLink = document.getElementById('productsLink');
    const ordersLink = document.getElementById('ordersLink');
    const logoutButton = document.getElementById('logoutButton');
    const contentDiv = document.getElementById('content');

    // Handle logout
    logoutButton.addEventListener('click', function() {
        localStorage.removeItem('isLoggedIn');
        fetch('../backend/api/logout.php', { method: 'POST' })
            .then(() => {
                window.location.href = '../pages/login.html';
            });
    });

    // Navigation logic
    productsLink.addEventListener('click', (e) => {
        e.preventDefault();
        setActiveLink(productsLink);
        loadProducts();
    });

    ordersLink.addEventListener('click', (e) => {
        e.preventDefault();
        setActiveLink(ordersLink);
        loadOrders();
    });

    function setActiveLink(activeLink) {
        document.querySelectorAll('.sidebar-nav a').forEach(link => {
            link.classList.remove('active');
        });
        activeLink.classList.add('active');
    }

    // --- Product Management ---
    function loadProducts() {
        fetch('../backend/api/get_all_products.php')
            .then(response => response.json())
            .then(data => {
                if (data.records) {
                    let tableHtml = `
                        <h2>Gérer les Produits</h2>
                        <button id="addProductBtn" class="btn btn-primary">Ajouter un Nouveau Produit</button>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Prix</th>
                                    <th>Quantité</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>`;
                    data.records.forEach(product => {
                        tableHtml += `
                            <tr>
                                <td>${product.nom}</td>
                                <td>${product.pu}</td>
                                <td>${product.qte}</td>
                                <td>
                                    <button class="btn btn-edit editBtn" data-id="${product.id_march}">Modifier</button>
                                    <button class="btn btn-delete deleteBtn" data-id="${product.id_march}">Supprimer</button>
                                </td>
                            </tr>`;
                    });
                    tableHtml += `</tbody></table>`;
                    contentDiv.innerHTML = tableHtml;

                    document.getElementById('addProductBtn').addEventListener('click', showAddForm);
                    document.querySelectorAll('.editBtn').forEach(btn => btn.addEventListener('click', showEditForm));
                    document.querySelectorAll('.deleteBtn').forEach(btn => btn.addEventListener('click', deleteProduct));
                } else {
                    contentDiv.innerHTML = '<h2>Gérer les Produits</h2><p>Aucun produit trouvé.</p><button id="addProductBtn" class="btn btn-primary">Ajouter un Nouveau Produit</button>';
                    document.getElementById('addProductBtn').addEventListener('click', showAddForm);
                }
            });
    }

    function showAddForm() {
        const formHtml = `
            <h2>Ajouter un Nouveau Produit</h2>
            <form id="addForm">
                <input type="text" id="addName" placeholder="Nom" required>
                <textarea id="addDescription" placeholder="Description" required></textarea>
                <input type="text" id="addPointure" placeholder="Pointures (séparées par des virgules)" required>
                <input type="number" id="addPrice" placeholder="Prix" step="0.01" required>
                <input type="number" id="addQuantity" placeholder="Quantité" required>
                
                <h3>Image Initiale</h3>
                <p>Vous pourrez ajouter plus d'images après la création du produit.</p>
                <input type="file" id="addImageFile" required>
                <input type="text" id="addImageColor" placeholder="Couleur (ex: red, #ff0000)" required>

                <hr>
                <button type="submit" class="btn btn-primary">Enregistrer le Produit</button>
                <button type="button" id="cancelBtn" class="btn btn-cancel">Annuler</button>
            </form>`;
        contentDiv.innerHTML = formHtml;
        document.getElementById('addForm').addEventListener('submit', addProduct);
        document.getElementById('cancelBtn').addEventListener('click', loadProducts);
    }

    function addProduct(event) {
        event.preventDefault();
        const productData = {
            nom: document.getElementById('addName').value,
            description: document.getElementById('addDescription').value,
            pointure: document.getElementById('addPointure').value,
            pu: document.getElementById('addPrice').value,
            qte: document.getElementById('addQuantity').value
        };

        // 1. Create the product
        fetch('http://localhost/ProjetBruce/backend/api/create_product.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(productData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const newProductId = data.id_march;
                const imageFile = document.getElementById('addImageFile').files[0];
                const color = document.getElementById('addImageColor').value;

                if (imageFile) {
                    
                    const formData = new FormData();
                    formData.append('id_march', newProductId);
                    formData.append('image', imageFile);
                    formData.append('couleur', color);

                    return fetch('../backend/api/upload_image.php', {
                        method: 'POST',
                        body: formData
                    });
                }
            } else {
                throw new Error(data.message || 'Failed to create product');
            }
        })
        .then(response => {
            if (response) {
                return response.json();
            }
        })
        .then(data => {
            if (data) {
                alert(data.message);
            }
            loadProducts(); // Reload the product list
        })
        .catch(error => {
            alert('Error: ' + error.message);
            loadProducts();
        });
    }

    function showEditForm(event) {
        const productId = event.target.dataset.id;
        fetch(`../backend/api/get_all_products.php?id=${productId}`)
            .then(response => response.json())
            .then(data => {
                const product = data.records.find(p => p.id_march == productId);
                if (product) {
                    let imagesHtml = '<div class="current-images">';
                    product.images.forEach(image => {
                        imagesHtml += `
                            <div class="image-container">
                                <img src="../${image.url}" alt="${product.nom}" width="100">
                                <button class="btn btn-delete deleteImageBtn" data-image-id="${image.id_image}">Supprimer</button>
                            </div>`;
                    });
                    imagesHtml += '</div>';

                    const formHtml = `
                        <h2>Modifier le Produit</h2>
                        <form id="editForm">
                            <input type="hidden" id="editId" value="${product.id_march}">
                            <input type="text" id="editName" placeholder="Nom" value="${product.nom}" required>
                            <textarea id="editDescription" placeholder="Description" required>${product.description}</textarea>
                            <input type="text" id="editPointure" placeholder="Pointures (séparées par des virgules)" value="${product.pointure}" required>
                            <input type="number" id="editPrice" placeholder="Prix" step="0.01" value="${product.pu}" required>
                            <input type="number" id="editQuantity" placeholder="Quantité" value="${product.qte}" required>
                            
                            <h3>Images Actuelles</h3>
                            ${imagesHtml}

                            <h3>Ajouter une Nouvelle Image</h3>
                            <input type="file" id="addImageFile">
                            <input type="text" id="addImageColor" placeholder="Couleur (ex: red, #ff0000)">
                            <button type="button" id="uploadImageBtn" class="btn btn-primary">Télécharger l'Image</button>
                            <hr>
                            <button type="submit" class="btn btn-primary">Enregistrer les Modifications</button>
                            <button type="button" id="cancelBtn" class="btn btn-cancel">Annuler</button>
                        </form>`;
                    contentDiv.innerHTML = formHtml;
                    document.getElementById('editForm').addEventListener('submit', editProduct);
                    document.getElementById('cancelBtn').addEventListener('click', loadProducts);
                    document.getElementById('uploadImageBtn').addEventListener('click', uploadImage);
                    document.querySelectorAll('.deleteImageBtn').forEach(btn => btn.addEventListener('click', deleteImage));
                }
            });
    }

    function editProduct(event) {
        event.preventDefault();
        const productData = {
            id_march: document.getElementById('editId').value,
            nom: document.getElementById('editName').value,
            description: document.getElementById('editDescription').value,
            pointure: document.getElementById('editPointure').value,
            pu: document.getElementById('editPrice').value,
            qte: document.getElementById('editQuantity').value
        };
        fetch('http://localhost/ProjetBruce/backend/api/update_product.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(productData)
        }).then(() => loadProducts());
    }

    function deleteProduct(event) {
        const productId = event.target.dataset.id;
        if (confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')) {
            fetch('../backend/api/delete_product.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_march: productId })
            })
            .then(async response => {
                if (!response.ok) {
              
                    let errorMsg = 'Erreur lors de la suppression du produit.';
                    try {
                        const data = await response.json();
                        if (data && data.message) errorMsg = data.message;
                    } catch (e) {}
                    throw new Error(errorMsg);
                }
                loadProducts();
            })
            .catch(error => {
                console.error('Error:', error.message);
                alert(error.message);
            });
        }
    }

  
function loadOrders() {
    fetch('http://localhost/ProjetBruce/backend/api/get_all_orders.php')
        .then(response => response.json())
        .then(data => {
            if (data.records) {
                let tableHtml = `
                    <h2>Gérer les Commandes</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID Commande</th>
                                <th>Nom du Client</th>
                                <th>Date</th>
                             
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>`;
                data.records.forEach(order => {
                    const whatsappUrl = `https://wa.me/${order.telephone.replace(/^0/, '243')}`;
                    tableHtml += `
                        <tr>
                            <td>${order.id_com}</td>
                            <td>${order.nom_client}</td>
                            <td>${order.date_commande}</td>
                      
                            <td>
                                <button class="btn btn-detail viewOrderBtn" data-id="${order.id_com}">
                             Voir détail
                                </button>
                                <a href="${whatsappUrl}" target="_blank" class="whatsappBtn" title="Contacter sur WhatsApp">
                                    <img src="../img/whatsap.jpeg" alt="WhatsApp" style="width:24px;height:24px;vertical-align:middle;">
                                </a>
                            </td>
                        </tr>`;
                });
                tableHtml += `</tbody></table>`;
                contentDiv.innerHTML = tableHtml;
                document.querySelectorAll('.viewOrderBtn').forEach(btn => btn.addEventListener('click', viewOrderDetails));
            } else {
                console.log(data)
                contentDiv.innerHTML = "<p>Aucune commande trouvée.</p>";
            }
        });
}

    function viewOrderDetails(event) {
        const orderId = event.target.dataset.id;
        fetch(`../backend/api/get_order_details.php?id=${orderId}`)
            .then(response => response.json())
            .then(data => {
                let html = `
                <div class="order-detail-modal">
                    <div class="order-detail-header">
                        <h3>Détail de la commande #${orderId}</h3>
                        <button id="backBtn" class="btn btn-cancel" style="float:right;">Fermer</button>
                    </div>
                    <div class="order-detail-body">
                        <p><strong>Client :</strong> ${data.nom_client}</p>
                        <p><strong>Téléphone :</strong> ${data.telephone}</p>
                        <p><strong>Adresse :</strong> ${data.adresse}</p>
                        <p><strong>Date :</strong> ${data.date_commande}</p>
                        <p><strong>Statut paiement :</strong> <span class="${data.statut_paiement === 'Non payé' ? 'badge-unpaid' : 'badge-paid'}">${data.statut_paiement || 'Non payé'}</span></p>
                        <h4>Produits :</h4>
                        <ul class="order-products-list">
                            ${data.items.map(item => `<li>${item.nom} <span class="qty">x${item.quantite}</span> <span class="price">${item.prix_unitaire} CDF</span></li>`).join('')}
                        </ul>
                        <a href="https://wa.me/${data.telephone.replace(/^0/, '243')}" target="_blank" class="whatsappBtn" style="display:inline-block;margin:10px 0;">
                            <img src="/img/whatsap.jpeg" alt="WhatsApp" style="width:24px;height:24px;vertical-align:middle;">
                            Contacter sur WhatsApp
                        </a>
                    </div>
                </div>
                <div class="modal-overlay"></div>
                `;
                contentDiv.innerHTML += html;
                document.getElementById('backBtn').addEventListener('click', loadOrders);
            });
    }

    function uploadImage() {
        const productId = document.getElementById('editId').value;
        const imageFile = document.getElementById('addImageFile').files[0];
        const color = document.getElementById('addImageColor').value;

        if (!imageFile) {
            alert("Veuillez sélectionner un fichier image.");
            return;
        }

        const formData = new FormData();
        formData.append('id_march', productId);
        formData.append('image', imageFile);
        formData.append('couleur', color);

        fetch('http://localhost/ProjetBruce/backend/api/upload_image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            // Refresh the edit form to show the new image
            const fakeEvent = { target: { dataset: { id: productId } } };
            showEditForm(fakeEvent);
        })
        .catch(error => console.error('Error:', error));
    }

    function deleteImage(event) {
        const imageId = event.target.dataset.imageId;
        const productId = document.getElementById('editId').value;

        if (confirm("Êtes-vous sûr de vouloir supprimer cette image ?")) {
            fetch('http://localhost/ProjetBruce/backend/api/delete_image.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_image: imageId })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                
                const fakeEvent = { target: { dataset: { id: productId } } };
                showEditForm(fakeEvent);
            })
            .catch(error => console.error('Error:', error));
        }
    }

 
    loadProducts();
});