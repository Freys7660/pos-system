<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Management</title>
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
                    <h3 class="mb-0">Invoice Management</h3>
                    <button id="addInvoiceBtn" class="btn btn-success" data-bs-toggle="collapse" href="#invoiceFormCollapse" role="button" aria-expanded="false" aria-controls="invoiceFormCollapse">
                        Add New Invoice
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Invoice Form Section -->
                <div class="collapse mb-4" id="invoiceFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Invoice</h4>
                        <form id="invoiceForm">
                            <input type="hidden" id="invoiceId">
                            <div class="mb-3">
                                <label for="customerName" class="form-label">Customer Name</label>
                                <input type="text" class="form-control" id="customerName" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="invoiceNumber" class="form-label">Invoice Number</label>
                                    <input type="text" class="form-control" id="invoiceNumber" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Amount ($)</label>
                                    <input type="number" class="form-control" id="amount" min="0.01" step="0.01" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="invoiceDate" class="form-label">Invoice Date</label>
                                    <input type="date" class="form-control" id="invoiceDate" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="dueDate" class="form-label">Due Date</label>
                                    <input type="date" class="form-control" id="dueDate" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Paid">Paid</option>
                                    <option value="Overdue">Overdue</option>
                                </select>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Invoice</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Invoice List Section -->
                <h4 class="mb-3">All Invoices</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Invoice #</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Date</th>
                                <th scope="col">Due Date</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="invoiceTableBody">
                            <!-- Invoice rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this invoice? This action cannot be undone.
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
        // Array to store invoice data (simulating a database)
        let invoices = [
            { id: 1, customer: "Acme Inc.", invoiceNumber: "INV-001", amount: 250.75, invoiceDate: "2024-07-28", dueDate: "2024-08-28", status: "Paid" },
            { id: 2, customer: "Widgets Corp.", invoiceNumber: "INV-002", amount: 1500.00, invoiceDate: "2024-07-30", dueDate: "2024-08-30", status: "Pending" },
            { id: 3, customer: "Innovate Ltd.", invoiceNumber: "INV-003", amount: 50.00, invoiceDate: "2024-07-15", dueDate: "2024-08-15", status: "Overdue" }
        ];

        let currentId = 3;
        let invoiceToEditId = null;
        let invoiceToDeleteId = null;

        const invoiceForm = document.getElementById('invoiceForm');
        const invoiceFormCollapse = new bootstrap.Collapse(document.getElementById('invoiceFormCollapse'), { toggle: false });
        const invoiceTableBody = document.getElementById('invoiceTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the invoice table
        function renderInvoices() {
            invoiceTableBody.innerHTML = '';
            invoices.forEach(invoice => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${invoice.id}</th>
                    <td>${invoice.invoiceNumber}</td>
                    <td>${invoice.customer}</td>
                    <td>${invoice.invoiceDate}</td>
                    <td>${invoice.dueDate}</td>
                    <td>$${invoice.amount.toFixed(2)}</td>
                    <td>${invoice.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadInvoiceForEdit(${invoice.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${invoice.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                invoiceTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            invoiceToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (invoiceToDeleteId !== null) {
                deleteInvoice(invoiceToDeleteId);
                deleteModal.hide();
                invoiceToDeleteId = null;
            }
        });

        // Function to delete an invoice
        function deleteInvoice(id) {
            invoices = invoices.filter(invoice => invoice.id !== id);
            renderInvoices();
        }

        // Function to populate the form with invoice data for editing
        function loadInvoiceForEdit(id) {
            const invoice = invoices.find(i => i.id === id);
            if (invoice) {
                invoiceToEditId = invoice.id;
                formTitle.textContent = 'Update Invoice';
                document.getElementById('invoiceId').value = invoice.id;
                document.getElementById('customerName').value = invoice.customer;
                document.getElementById('invoiceNumber').value = invoice.invoiceNumber;
                document.getElementById('amount').value = invoice.amount;
                document.getElementById('invoiceDate').value = invoice.invoiceDate;
                document.getElementById('dueDate').value = invoice.dueDate;
                document.getElementById('status').value = invoice.status;
                
                // Show the form if it's hidden
                invoiceFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            invoiceForm.reset();
            invoiceToEditId = null;
            formTitle.textContent = 'Add a New Invoice';
            document.getElementById('invoiceId').value = '';
            invoiceFormCollapse.hide();
        }

        // Handle form submission
        invoiceForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const customer = document.getElementById('customerName').value;
            const invoiceNumber = document.getElementById('invoiceNumber').value;
            const amount = parseFloat(document.getElementById('amount').value);
            const invoiceDate = document.getElementById('invoiceDate').value;
            const dueDate = document.getElementById('dueDate').value;
            const status = document.getElementById('status').value;

            if (invoiceToEditId) {
                // Update existing invoice
                const invoice = invoices.find(i => i.id === invoiceToEditId);
                if (invoice) {
                    invoice.customer = customer;
                    invoice.invoiceNumber = invoiceNumber;
                    invoice.amount = amount;
                    invoice.invoiceDate = invoiceDate;
                    invoice.dueDate = dueDate;
                    invoice.status = status;
                }
            } else {
                // Add new invoice
                currentId++;
                const newInvoice = {
                    id: currentId,
                    customer: customer,
                    invoiceNumber: invoiceNumber,
                    amount: amount,
                    invoiceDate: invoiceDate,
                    dueDate: dueDate,
                    status: status
                };
                invoices.push(newInvoice);
            }

            // Re-render the table and reset the form
            renderInvoices();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderInvoices();
        });
    </script>

</body>
</html>


