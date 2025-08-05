<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solution Management</title>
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
                    <h3 class="mb-0">Solution Management</h3>
                    <button id="addSolutionBtn" class="btn btn-success" data-bs-toggle="collapse" href="#solutionFormCollapse" role="button" aria-expanded="false" aria-controls="solutionFormCollapse">
                        Add New Solution
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Solution Form Section -->
                <div class="collapse mb-4" id="solutionFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Solution</h4>
                        <form id="solutionForm">
                            <input type="hidden" id="solutionId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="solutionSubject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="solutionSubject" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Draft">Draft</option>
                                        <option value="Published">Published</option>
                                        <option value="Archived">Archived</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="solutionDetails" class="form-label">Solution Details</label>
                                <textarea class="form-control" id="solutionDetails" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Solution</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Solution List Section -->
                <h4 class="mb-3">All Solutions</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Status</th>
                                <th scope="col">Last Modified</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="solutionTableBody">
                            <!-- Solution rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this solution? This action cannot be undone.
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
        // Array to store solution data (simulating a database)
        let solutions = [
            { id: 1, subject: "Troubleshooting Login Issues", details: "Step 1: Clear cache. Step 2: Reset password. Step 3: Check server logs.", status: "Published", description: "Common fix for user login problems.", lastModified: "2024-07-29" },
            { id: 2, subject: "Product Integration Guide", details: "Detailed steps for integrating with our API.", status: "Draft", description: "In-progress documentation for new API integration.", lastModified: "2024-07-28" },
            { id: 3, subject: "Billing Cycle Explained", details: "A full breakdown of how our billing cycles work and common questions.", status: "Published", description: "FAQ document for customer billing inquiries.", lastModified: "2024-07-25" }
        ];

        let currentId = 3;
        let solutionToEditId = null;
        let solutionToDeleteId = null;

        const solutionForm = document.getElementById('solutionForm');
        const solutionFormCollapse = new bootstrap.Collapse(document.getElementById('solutionFormCollapse'), { toggle: false });
        const solutionTableBody = document.getElementById('solutionTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the solution table
        function renderSolutions() {
            solutionTableBody.innerHTML = '';
            solutions.forEach(solution => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${solution.id}</th>
                    <td>${solution.subject}</td>
                    <td>${solution.status}</td>
                    <td>${solution.lastModified}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadSolutionForEdit(${solution.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${solution.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                solutionTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            solutionToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (solutionToDeleteId !== null) {
                deleteSolution(solutionToDeleteId);
                deleteModal.hide();
                solutionToDeleteId = null;
            }
        });

        // Function to delete a solution
        function deleteSolution(id) {
            solutions = solutions.filter(solution => solution.id !== id);
            renderSolutions();
        }

        // Function to populate the form with solution data for editing
        function loadSolutionForEdit(id) {
            const solution = solutions.find(s => s.id === id);
            if (solution) {
                solutionToEditId = solution.id;
                formTitle.textContent = 'Update Solution';
                document.getElementById('solutionId').value = solution.id;
                document.getElementById('solutionSubject').value = solution.subject;
                document.getElementById('solutionDetails').value = solution.details;
                document.getElementById('status').value = solution.status;
                document.getElementById('description').value = solution.description;
                
                // Show the form if it's hidden
                solutionFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            solutionForm.reset();
            solutionToEditId = null;
            formTitle.textContent = 'Add a New Solution';
            document.getElementById('solutionId').value = '';
            solutionFormCollapse.hide();
        }

        // Handle form submission
        solutionForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const subject = document.getElementById('solutionSubject').value;
            const details = document.getElementById('solutionDetails').value;
            const status = document.getElementById('status').value;
            const description = document.getElementById('description').value;

            if (solutionToEditId) {
                // Update existing solution
                const solution = solutions.find(s => s.id === solutionToEditId);
                if (solution) {
                    solution.subject = subject;
                    solution.details = details;
                    solution.status = status;
                    solution.description = description;
                    solution.lastModified = new Date().toISOString().slice(0, 10);
                }
            } else {
                // Add new solution
                currentId++;
                const newSolution = {
                    id: currentId,
                    subject: subject,
                    details: details,
                    status: status,
                    description: description,
                    lastModified: new Date().toISOString().slice(0, 10)
                };
                solutions.push(newSolution);
            }

            // Re-render the table and reset the form
            renderSolutions();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderSolutions();
        });
    </script>

</body>
</html>


