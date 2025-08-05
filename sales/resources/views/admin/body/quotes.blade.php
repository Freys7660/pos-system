<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quote Management</title>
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
                    <h3 class="mb-0">Quote Management</h3>
                    <button id="addQuoteBtn" class="btn btn-success" data-bs-toggle="collapse" href="#quoteFormCollapse" role="button" aria-expanded="false" aria-controls="quoteFormCollapse">
                        Add New Quote
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Quote Form Section -->
                <div class="collapse mb-4" id="quoteFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Quote</h4>
                        <form id="quoteForm">
                            <input type="hidden" id="quoteId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="quoteName" class="form-label">Quote Name</label>
                                    <input type="text" class="form-control" id="quoteName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="customer" class="form-label">Customer</label>
                                    <input type="text" class="form-control" id="customer" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Amount ($)</label>
                                    <input type="number" class="form-control" id="amount" min="0.01" step="0.01" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="validUntil" class="form-label">Valid Until</label>
                                    <input type="date" class="form-control" id="validUntil" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" required>
                                    <option value="Draft">Draft</option>
                                    <option value="Sent">Sent</option>
                                    <option value="Accepted">Accepted</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Quote</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Quote List Section -->
                <h4 class="mb-3">All Quotes</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Quote Name</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Valid Until</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="quoteTableBody">
                            <!-- Quote rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this quote? This action cannot be undone.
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
        // Array to store quote data (simulating a database)
        let quotes = [
            { id: 1, name: "Project X Proposal", customer: "Acme Corp", amount: 15000.00, validUntil: "2024-09-30", status: "Sent" },
            { id: 2, name: "Consulting Services", customer: "Innovate Ltd", amount: 2500.50, validUntil: "2024-08-15", status: "Draft" },
            { id: 3, name: "Annual Maintenance Contract", customer: "Global Solutions", amount: 8000.00, validUntil: "2024-07-31", status: "Accepted" }
        ];

        let currentId = 3;
        let quoteToEditId = null;
        let quoteToDeleteId = null;

        const quoteForm = document.getElementById('quoteForm');
        const quoteFormCollapse = new bootstrap.Collapse(document.getElementById('quoteFormCollapse'), { toggle: false });
        const quoteTableBody = document.getElementById('quoteTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the quote table
        function renderQuotes() {
            quoteTableBody.innerHTML = '';
            quotes.forEach(quote => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${quote.id}</th>
                    <td>${quote.name}</td>
                    <td>${quote.customer}</td>
                    <td>$${quote.amount.toFixed(2)}</td>
                    <td>${quote.validUntil}</td>
                    <td>${quote.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadQuoteForEdit(${quote.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${quote.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                quoteTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            quoteToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (quoteToDeleteId !== null) {
                deleteQuote(quoteToDeleteId);
                deleteModal.hide();
                quoteToDeleteId = null;
            }
        });

        // Function to delete a quote
        function deleteQuote(id) {
            quotes = quotes.filter(quote => quote.id !== id);
            renderQuotes();
        }

        // Function to populate the form with quote data for editing
        function loadQuoteForEdit(id) {
            const quote = quotes.find(q => q.id === id);
            if (quote) {
                quoteToEditId = quote.id;
                formTitle.textContent = 'Update Quote';
                document.getElementById('quoteId').value = quote.id;
                document.getElementById('quoteName').value = quote.name;
                document.getElementById('customer').value = quote.customer;
                document.getElementById('amount').value = quote.amount;
                document.getElementById('validUntil').value = quote.validUntil;
                document.getElementById('status').value = quote.status;
                
                // Show the form if it's hidden
                quoteFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            quoteForm.reset();
            quoteToEditId = null;
            formTitle.textContent = 'Add a New Quote';
            document.getElementById('quoteId').value = '';
            quoteFormCollapse.hide();
        }

        // Handle form submission
        quoteForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const name = document.getElementById('quoteName').value;
            const customer = document.getElementById('customer').value;
            const amount = parseFloat(document.getElementById('amount').value);
            const validUntil = document.getElementById('validUntil').value;
            const status = document.getElementById('status').value;

            if (quoteToEditId) {
                // Update existing quote
                const quote = quotes.find(q => q.id === quoteToEditId);
                if (quote) {
                    quote.name = name;
                    quote.customer = customer;
                    quote.amount = amount;
                    quote.validUntil = validUntil;
                    quote.status = status;
                }
            } else {
                // Add new quote
                currentId++;
                const newQuote = {
                    id: currentId,
                    name: name,
                    customer: customer,
                    amount: amount,
                    validUntil: validUntil,
                    status: status
                };
                quotes.push(newQuote);
            }

            // Re-render the table and reset the form
            renderQuotes();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderQuotes();
        });
    </script>

</body>
</html>


