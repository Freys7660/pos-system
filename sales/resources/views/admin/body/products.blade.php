<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/lucide.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #0d6efd;
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            border-radius: 0.5rem;
        }
        .btn-danger {
            border-radius: 0.5rem;
        }
        .btn-warning {
            border-radius: 0.5rem;
        }
        .form-control, .form-select {
            border-radius: 0.5rem;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            border-color: #0d6efd;
        }
        .table img {
            max-width: 70px;
            height: auto;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Product Management</h3>
                    <button id="addProductBtn" class="btn btn-success" data-bs-toggle="collapse" href="#productFormCollapse" role="button" aria-expanded="false" aria-controls="productFormCollapse">
                        Add New Product
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Product Form Section -->
                <div class="collapse mb-4" id="productFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Product</h4>
                        <form id="productForm">
                            <input type="hidden" id="productId">
                            <div class="mb-3">
                                <label for="productName" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="productName" required>
                            </div>
                            <div class="mb-3">
                                <label for="productDescription" class="form-label">Description</label>
                                <textarea class="form-control" id="productDescription" rows="3" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="productPrice" class="form-label">Price ($)</label>
                                    <input type="number" class="form-control" id="productPrice" min="0" step="0.01" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="productImage" class="form-label">Image URL</label>
                                    <input type="url" class="form-control" id="productImage" required>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Product</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Product List Section -->
                <h4 class="mb-3">All Products</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Image</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Price</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productTableBody">
                            <!-- Product rows will be dynamically inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this product? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN (Bundle with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        // Array to store product data (simulating a database)
        let products = [
            { id: 1, name: "Laptop", description: "Powerful and portable laptop for all your needs.", price: 1200.00, image: "https://placehold.co/100x70/0d6efd/ffffff?text=Laptop" },
            { id: 2, name: "Smartphone", description: "The latest smartphone with an amazing camera.", price: 800.00, image: "https://placehold.co/100x70/28a745/ffffff?text=Phone" },
            { id: 3, name: "Wireless Headphones", description: "Noise-cancelling headphones for immersive audio.", price: 150.50, image: "https://placehold.co/100x70/ffc107/333333?text=Headphones" }
        ];

        let currentId = 3;
        let productToEditId = null;
        let productToDeleteId = null;

        const productForm = document.getElementById('productForm');
        const productFormCollapse = new bootstrap.Collapse(document.getElementById('productFormCollapse'), { toggle: false });
        const productTableBody = document.getElementById('productTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the product table
        function renderProducts() {
            productTableBody.innerHTML = '';
            products.forEach(product => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${product.id}</th>
                    <td><img src="${product.image}" alt="${product.name}" class="img-fluid"></td>
                    <td>${product.name}</td>
                    <td>${product.description}</td>
                    <td>$${product.price.toFixed(2)}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadProductForEdit(${product.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${product.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                productTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            productToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (productToDeleteId !== null) {
                deleteProduct(productToDeleteId);
                deleteModal.hide();
                productToDeleteId = null;
            }
        });

        // Function to delete a product
        function deleteProduct(id) {
            products = products.filter(product => product.id !== id);
            renderProducts();
        }

        // Function to populate the form with product data for editing
        function loadProductForEdit(id) {
            const product = products.find(p => p.id === id);
            if (product) {
                productToEditId = product.id;
                formTitle.textContent = 'Update Product';
                document.getElementById('productId').value = product.id;
                document.getElementById('productName').value = product.name;
                document.getElementById('productDescription').value = product.description;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productImage').value = product.image;
                
                // Show the form if it's hidden
                productFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            productForm.reset();
            productToEditId = null;
            formTitle.textContent = 'Add a New Product';
            document.getElementById('productId').value = '';
            productFormCollapse.hide();
        }

        // Handle form submission
        productForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const name = document.getElementById('productName').value;
            const description = document.getElementById('productDescription').value;
            const price = parseFloat(document.getElementById('productPrice').value);
            const image = document.getElementById('productImage').value;

            if (productToEditId) {
                // Update existing product
                const product = products.find(p => p.id === productToEditId);
                if (product) {
                    product.name = name;
                    product.description = description;
                    product.price = price;
                    product.image = image;
                }
            } else {
                // Add new product
                currentId++;
                const newProduct = {
                    id: currentId,
                    name: name,
                    description: description,
                    price: price,
                    image: image
                };
                products.push(newProduct);
            }

            // Re-render the table and reset the form
            renderProducts();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderProducts();
        });
    </script>

</body>
</html>


