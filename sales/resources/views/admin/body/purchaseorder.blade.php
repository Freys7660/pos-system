<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order Management</title>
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
    </style>
</head>
<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Purchase Order Management</h3>
                    <button id="addOrderBtn" class="btn btn-success" data-bs-toggle="collapse" href="#orderFormCollapse" role="button" aria-expanded="false" aria-controls="orderFormCollapse">
                        Add New Purchase Order
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Purchase Order Form Section -->
                <div class="collapse mb-4" id="orderFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Purchase Order</h4>
                        <form id="orderForm">
                            <input type="hidden" id="orderId">
                            <div class="mb-3">
                                <label for="supplierName" class="form-label">Supplier Name</label>
                                <input type="text" class="form-control" id="supplierName" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="productName" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="productName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" class="form-control" id="quantity" min="1" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="purchaseDate" class="form-label">Purchase Date</label>
                                    <input type="date" class="form-control" id="purchaseDate" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Pending">Pending</option>
                                        <option value="Received">Received</option>
                                        <option value="Invoiced">Invoiced</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Order</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Purchase Order List Section -->
                <h4 class="mb-3">All Purchase Orders</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Supplier</th>
                                <th scope="col">Product</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Purchase Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="orderTableBody">
                            <!-- Order rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this purchase order? This action cannot be undone.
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
        // Array to store purchase order data (simulating a database)
        let purchaseOrders = [
            { id: 1, supplier: "Global Suppliers", product: "Server Rack", quantity: 5, date: "2024-07-25", status: "Received" },
            { id: 2, supplier: "Tech Parts Co.", product: "Ethernet Cable (100m)", quantity: 10, date: "2024-08-01", status: "Pending" },
            { id: 3, supplier: "Office Essentials", product: "Printer Paper (Box)", quantity: 50, date: "2024-07-30", status: "Invoiced" }
        ];

        let currentId = 3;
        let orderToEditId = null;
        let orderToDeleteId = null;

        const orderForm = document.getElementById('orderForm');
        const orderFormCollapse = new bootstrap.Collapse(document.getElementById('orderFormCollapse'), { toggle: false });
        const orderTableBody = document.getElementById('orderTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the purchase order table
        function renderOrders() {
            orderTableBody.innerHTML = '';
            purchaseOrders.forEach(order => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${order.id}</th>
                    <td>${order.supplier}</td>
                    <td>${order.product}</td>
                    <td>${order.quantity}</td>
                    <td>${order.date}</td>
                    <td>${order.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadOrderForEdit(${order.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${order.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                orderTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            orderToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (orderToDeleteId !== null) {
                deleteOrder(orderToDeleteId);
                deleteModal.hide();
                orderToDeleteId = null;
            }
        });

        // Function to delete a purchase order
        function deleteOrder(id) {
            purchaseOrders = purchaseOrders.filter(order => order.id !== id);
            renderOrders();
        }

        // Function to populate the form with order data for editing
        function loadOrderForEdit(id) {
            const order = purchaseOrders.find(o => o.id === id);
            if (order) {
                orderToEditId = order.id;
                formTitle.textContent = 'Update Purchase Order';
                document.getElementById('orderId').value = order.id;
                document.getElementById('supplierName').value = order.supplier;
                document.getElementById('productName').value = order.product;
                document.getElementById('quantity').value = order.quantity;
                document.getElementById('purchaseDate').value = order.date;
                document.getElementById('status').value = order.status;
                
                // Show the form if it's hidden
                orderFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            orderForm.reset();
            orderToEditId = null;
            formTitle.textContent = 'Add a New Purchase Order';
            document.getElementById('orderId').value = '';
            orderFormCollapse.hide();
        }

        // Handle form submission
        orderForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const supplier = document.getElementById('supplierName').value;
            const product = document.getElementById('productName').value;
            const quantity = parseInt(document.getElementById('quantity').value);
            const date = document.getElementById('purchaseDate').value;
            const status = document.getElementById('status').value;

            if (orderToEditId) {
                // Update existing order
                const order = purchaseOrders.find(o => o.id === orderToEditId);
                if (order) {
                    order.supplier = supplier;
                    order.product = product;
                    order.quantity = quantity;
                    order.date = date;
                    order.status = status;
                }
            } else {
                // Add new order
                currentId++;
                const newOrder = {
                    id: currentId,
                    supplier: supplier,
                    product: product,
                    quantity: quantity,
                    date: date,
                    status: status
                };
                purchaseOrders.push(newOrder);
            }

            // Re-render the table and reset the form
            renderOrders();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderOrders();
        });
    </script>

</body>
</html>


