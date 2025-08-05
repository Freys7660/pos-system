<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Management</title>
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
                    <h3 class="mb-0">Case Management</h3>
                    <button id="addCaseBtn" class="btn btn-success" data-bs-toggle="collapse" href="#caseFormCollapse" role="button" aria-expanded="false" aria-controls="caseFormCollapse">
                        Open New Case
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Case Form Section -->
                <div class="collapse mb-4" id="caseFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Open a New Case</h4>
                        <form id="caseForm">
                            <input type="hidden" id="caseId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="caseSubject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="caseSubject" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="customer" class="form-label">Customer</label>
                                    <input type="text" class="form-control" id="customer" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select class="form-select" id="priority" required>
                                        <option value="High">High</option>
                                        <option value="Medium">Medium</option>
                                        <option value="Low">Low</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="New">New</option>
                                        <option value="In Progress">In Progress</option>
                                        <option value="Escalated">Escalated</option>
                                        <option value="Closed">Closed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" rows="3" required></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Case</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Case List Section -->
                <h4 class="mb-3">All Cases</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Priority</th>
                                <th scope="col">Status</th>
                                <th scope="col">Opened Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="caseTableBody">
                            <!-- Case rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this case? This action cannot be undone.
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
        // Array to store case data (simulating a database)
        let cases = [
            { id: 1, subject: "Unable to log in", customer: "Acme Corp", priority: "High", status: "New", description: "Customer is getting an error message when trying to log in.", openedDate: "2024-07-30" },
            { id: 2, subject: "Feature request for reporting", customer: "Innovate Ltd", priority: "Low", status: "In Progress", description: "Customer would like to be able to export custom reports.", openedDate: "2024-07-28" },
            { id: 3, subject: "Payment gateway error", customer: "Global Solutions", priority: "High", status: "Escalated", description: "Payment processing is failing for all transactions.", openedDate: "2024-07-29" }
        ];

        let currentId = 3;
        let caseToEditId = null;
        let caseToDeleteId = null;

        const caseForm = document.getElementById('caseForm');
        const caseFormCollapse = new bootstrap.Collapse(document.getElementById('caseFormCollapse'), { toggle: false });
        const caseTableBody = document.getElementById('caseTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the case table
        function renderCases() {
            caseTableBody.innerHTML = '';
            cases.forEach(caseItem => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${caseItem.id}</th>
                    <td>${caseItem.subject}</td>
                    <td>${caseItem.customer}</td>
                    <td>${caseItem.priority}</td>
                    <td>${caseItem.status}</td>
                    <td>${caseItem.openedDate}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadCaseForEdit(${caseItem.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${caseItem.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                caseTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            caseToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (caseToDeleteId !== null) {
                deleteCase(caseToDeleteId);
                deleteModal.hide();
                caseToDeleteId = null;
            }
        });

        // Function to delete a case
        function deleteCase(id) {
            cases = cases.filter(caseItem => caseItem.id !== id);
            renderCases();
        }

        // Function to populate the form with case data for editing
        function loadCaseForEdit(id) {
            const caseItem = cases.find(c => c.id === id);
            if (caseItem) {
                caseToEditId = caseItem.id;
                formTitle.textContent = 'Update Case';
                document.getElementById('caseId').value = caseItem.id;
                document.getElementById('caseSubject').value = caseItem.subject;
                document.getElementById('customer').value = caseItem.customer;
                document.getElementById('priority').value = caseItem.priority;
                document.getElementById('status').value = caseItem.status;
                document.getElementById('description').value = caseItem.description;
                
                // Show the form if it's hidden
                caseFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            caseForm.reset();
            caseToEditId = null;
            formTitle.textContent = 'Open a New Case';
            document.getElementById('caseId').value = '';
            caseFormCollapse.hide();
        }

        // Handle form submission
        caseForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const subject = document.getElementById('caseSubject').value;
            const customer = document.getElementById('customer').value;
            const priority = document.getElementById('priority').value;
            const status = document.getElementById('status').value;
            const description = document.getElementById('description').value;

            if (caseToEditId) {
                // Update existing case
                const caseItem = cases.find(c => c.id === caseToEditId);
                if (caseItem) {
                    caseItem.subject = subject;
                    caseItem.customer = customer;
                    caseItem.priority = priority;
                    caseItem.status = status;
                    caseItem.description = description;
                }
            } else {
                // Add new case
                currentId++;
                const newCase = {
                    id: currentId,
                    subject: subject,
                    customer: customer,
                    priority: priority,
                    status: status,
                    description: description,
                    openedDate: new Date().toISOString().slice(0, 10) // Set current date
                };
                cases.push(newCase);
            }

            // Re-render the table and reset the form
            renderCases();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderCases();
        });
    </script>

</body>
</html>


