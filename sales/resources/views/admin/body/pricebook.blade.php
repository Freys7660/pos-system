<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Book Management</title>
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
                    <h3 class="mb-0">Price Book Management</h3>
                    <button id="addPriceBookBtn" class="btn btn-success" data-bs-toggle="collapse" href="#priceBookFormCollapse" role="button" aria-expanded="false" aria-controls="priceBookFormCollapse">
                        Add New Price Book
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Price Book Form Section -->
                <div class="collapse mb-4" id="priceBookFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Price Book</h4>
                        <form id="priceBookForm">
                            <input type="hidden" id="priceBookId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="priceBookName" class="form-label">Price Book Name</label>
                                    <input type="text" class="form-control" id="priceBookName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                        <option value="Archived">Archived</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="startDate" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="startDate" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="endDate" class="form-label">End Date</label>
                                    <input type="date" class="form-control" id="endDate">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Price Book</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Price Book List Section -->
                <h4 class="mb-3">All Price Books</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Status</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="priceBookTableBody">
                            <!-- Price Book rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this price book? This action cannot be undone.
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
        // Array to store price book data (simulating a database)
        let priceBooks = [
            { id: 1, name: "Standard Price List", status: "Active", startDate: "2024-01-01", endDate: "", description: "General pricing for all products." },
            { id: 2, name: "Wholesale Price List", status: "Active", startDate: "2024-03-01", endDate: "2024-12-31", description: "Special pricing for wholesale partners." },
            { id: 3, name: "Archived 2023 Q4", status: "Archived", startDate: "2023-10-01", endDate: "2023-12-31", description: "Historical pricing from the last quarter of 2023." }
        ];

        let currentId = 3;
        let priceBookToEditId = null;
        let priceBookToDeleteId = null;

        const priceBookForm = document.getElementById('priceBookForm');
        const priceBookFormCollapse = new bootstrap.Collapse(document.getElementById('priceBookFormCollapse'), { toggle: false });
        const priceBookTableBody = document.getElementById('priceBookTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the price book table
        function renderPriceBooks() {
            priceBookTableBody.innerHTML = '';
            priceBooks.forEach(priceBook => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${priceBook.id}</th>
                    <td>${priceBook.name}</td>
                    <td>${priceBook.status}</td>
                    <td>${priceBook.startDate}</td>
                    <td>${priceBook.endDate || 'N/A'}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadPriceBookForEdit(${priceBook.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${priceBook.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                priceBookTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            priceBookToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (priceBookToDeleteId !== null) {
                deletePriceBook(priceBookToDeleteId);
                deleteModal.hide();
                priceBookToDeleteId = null;
            }
        });

        // Function to delete a price book
        function deletePriceBook(id) {
            priceBooks = priceBooks.filter(priceBook => priceBook.id !== id);
            renderPriceBooks();
        }

        // Function to populate the form with price book data for editing
        function loadPriceBookForEdit(id) {
            const priceBook = priceBooks.find(pb => pb.id === id);
            if (priceBook) {
                priceBookToEditId = priceBook.id;
                formTitle.textContent = 'Update Price Book';
                document.getElementById('priceBookId').value = priceBook.id;
                document.getElementById('priceBookName').value = priceBook.name;
                document.getElementById('status').value = priceBook.status;
                document.getElementById('startDate').value = priceBook.startDate;
                document.getElementById('endDate').value = priceBook.endDate;
                document.getElementById('description').value = priceBook.description;
                
                // Show the form if it's hidden
                priceBookFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            priceBookForm.reset();
            priceBookToEditId = null;
            formTitle.textContent = 'Add a New Price Book';
            document.getElementById('priceBookId').value = '';
            priceBookFormCollapse.hide();
        }

        // Handle form submission
        priceBookForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const name = document.getElementById('priceBookName').value;
            const status = document.getElementById('status').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const description = document.getElementById('description').value;

            if (priceBookToEditId) {
                // Update existing price book
                const priceBook = priceBooks.find(pb => pb.id === priceBookToEditId);
                if (priceBook) {
                    priceBook.name = name;
                    priceBook.status = status;
                    priceBook.startDate = startDate;
                    priceBook.endDate = endDate;
                    priceBook.description = description;
                }
            } else {
                // Add new price book
                currentId++;
                const newPriceBook = {
                    id: currentId,
                    name: name,
                    status: status,
                    startDate: startDate,
                    endDate: endDate,
                    description: description
                };
                priceBooks.push(newPriceBook);
            }

            // Re-render the table and reset the form
            renderPriceBooks();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderPriceBooks();
        });
    </script>

</body>
</html>


