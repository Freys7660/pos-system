<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visit Management</title>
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
                    <h3 class="mb-0">Visit Management</h3>
                    <button id="addVisitBtn" class="btn btn-success" data-bs-toggle="collapse" href="#visitFormCollapse" role="button" aria-expanded="false" aria-controls="visitFormCollapse">
                        Add New Visit
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Visit Form Section -->
                <div class="collapse mb-4" id="visitFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Visit</h4>
                        <form id="visitForm">
                            <input type="hidden" id="visitId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="visitTitle" class="form-label">Visit Title</label>
                                    <input type="text" class="form-control" id="visitTitle" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="clientName" class="form-label">Client Name</label>
                                    <input type="text" class="form-control" id="clientName" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="visitDate" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="visitDate" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Planned">Planned</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Canceled">Canceled</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="purpose" class="form-label">Purpose</label>
                                    <select class="form-select" id="purpose" required>
                                        <option value="Sales Demo">Sales Demo</option>
                                        <option value="Follow-up">Follow-up</option>
                                        <option value="Support Call">Support Call</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Notes/Description</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Visit</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Visit List Section -->
                <h4 class="mb-3">All Visits</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Client</th>
                                <th scope="col">Date</th>
                                <th scope="col">Purpose</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="visitTableBody">
                            <!-- Visit rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this visit? This action cannot be undone.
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
        // Array to store visit data (simulating a database)
        let visits = [
            { id: 1, visitTitle: "Quarterly Review Meeting", clientName: "Acme Corp", visitDate: "2024-08-05", purpose: "Follow-up", status: "Planned", description: "Discuss Q2 performance and strategy for Q3." },
            { id: 2, visitTitle: "Initial Sales Demo", clientName: "Innovate Solutions", visitDate: "2024-07-29", purpose: "Sales Demo", status: "Completed", description: "Demonstrated the new product features to the sales team." },
            { id: 3, visitTitle: "On-site Support Visit", clientName: "Global Logistics", visitDate: "2024-08-01", purpose: "Support Call", status: "Completed", description: "Resolved a critical system issue with the on-site tech team." }
        ];

        let currentId = 3;
        let visitToEditId = null;
        let visitToDeleteId = null;

        const visitForm = document.getElementById('visitForm');
        const visitFormCollapse = new bootstrap.Collapse(document.getElementById('visitFormCollapse'), { toggle: false });
        const visitTableBody = document.getElementById('visitTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the visit table
        function renderVisits() {
            visitTableBody.innerHTML = '';
            visits.forEach(visit => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${visit.id}</th>
                    <td>${visit.visitTitle}</td>
                    <td>${visit.clientName}</td>
                    <td>${visit.visitDate}</td>
                    <td>${visit.purpose}</td>
                    <td>${visit.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadVisitForEdit(${visit.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${visit.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                visitTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            visitToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (visitToDeleteId !== null) {
                deleteVisit(visitToDeleteId);
                deleteModal.hide();
                visitToDeleteId = null;
            }
        });

        // Function to delete a visit
        function deleteVisit(id) {
            visits = visits.filter(visit => visit.id !== id);
            renderVisits();
        }

        // Function to populate the form with visit data for editing
        function loadVisitForEdit(id) {
            const visit = visits.find(v => v.id === id);
            if (visit) {
                visitToEditId = visit.id;
                formTitle.textContent = 'Update Visit';
                document.getElementById('visitId').value = visit.id;
                document.getElementById('visitTitle').value = visit.visitTitle;
                document.getElementById('clientName').value = visit.clientName;
                document.getElementById('visitDate').value = visit.visitDate;
                document.getElementById('purpose').value = visit.purpose;
                document.getElementById('status').value = visit.status;
                document.getElementById('description').value = visit.description;
                
                // Show the form if it's hidden
                visitFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            visitForm.reset();
            visitToEditId = null;
            formTitle.textContent = 'Add a New Visit';
            document.getElementById('visitId').value = '';
            visitFormCollapse.hide();
        }

        // Handle form submission
        visitForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const visitTitle = document.getElementById('visitTitle').value;
            const clientName = document.getElementById('clientName').value;
            const visitDate = document.getElementById('visitDate').value;
            const purpose = document.getElementById('purpose').value;
            const status = document.getElementById('status').value;
            const description = document.getElementById('description').value;

            if (visitToEditId) {
                // Update existing visit
                const visit = visits.find(v => v.id === visitToEditId);
                if (visit) {
                    visit.visitTitle = visitTitle;
                    visit.clientName = clientName;
                    visit.visitDate = visitDate;
                    visit.purpose = purpose;
                    visit.status = status;
                    visit.description = description;
                }
            } else {
                // Add new visit
                currentId++;
                const newVisit = {
                    id: currentId,
                    visitTitle: visitTitle,
                    clientName: clientName,
                    visitDate: visitDate,
                    purpose: purpose,
                    status: status,
                    description: description
                };
                visits.push(newVisit);
            }

            // Re-render the table and reset the form
            renderVisits();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderVisits();
        });
    </script>

</body>
</html>


