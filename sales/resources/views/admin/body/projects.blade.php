<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Management</title>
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
                    <h3 class="mb-0">Project Management</h3>
                    <button id="addProjectBtn" class="btn btn-success" data-bs-toggle="collapse" href="#projectFormCollapse" role="button" aria-expanded="false" aria-controls="projectFormCollapse">
                        Add New Project
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Project Form Section -->
                <div class="collapse mb-4" id="projectFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Project</h4>
                        <form id="projectForm">
                            <input type="hidden" id="projectId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="projectName" class="form-label">Project Name</label>
                                    <input type="text" class="form-control" id="projectName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="manager" class="form-label">Project Manager</label>
                                    <input type="text" class="form-control" id="manager" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="startDate" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="startDate" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="endDate" class="form-label">End Date</label>
                                    <input type="date" class="form-control" id="endDate" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select class="form-select" id="priority" required>
                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>
                                        <option value="Critical">Critical</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Planning">Planning</option>
                                        <option value="In Progress">In Progress</option>
                                        <option value="Completed">Completed</option>
                                        <option value="On Hold">On Hold</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Project</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Project List Section -->
                <h4 class="mb-3">All Projects</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Manager</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col">Priority</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="projectTableBody">
                            <!-- Project rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this project? This action cannot be undone.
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
        // Array to store project data (simulating a database)
        let projects = [
            { id: 1, projectName: "Website Redesign", manager: "Jane Doe", startDate: "2024-06-01", endDate: "2024-09-30", priority: "High", status: "In Progress", description: "Complete a full redesign of the company website to improve user experience." },
            { id: 2, projectName: "Q3 Marketing Campaign", manager: "John Smith", startDate: "2024-07-15", endDate: "2024-10-31", priority: "Medium", status: "Planning", description: "Develop and execute a new marketing campaign for the third quarter." },
            { id: 3, projectName: "System Infrastructure Upgrade", manager: "Alice Johnson", startDate: "2024-08-01", endDate: "2024-08-15", priority: "Critical", status: "On Hold", description: "Upgrade all internal servers and network infrastructure to modern standards." }
        ];

        let currentId = 3;
        let projectToEditId = null;
        let projectToDeleteId = null;

        const projectForm = document.getElementById('projectForm');
        const projectFormCollapse = new bootstrap.Collapse(document.getElementById('projectFormCollapse'), { toggle: false });
        const projectTableBody = document.getElementById('projectTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the project table
        function renderProjects() {
            projectTableBody.innerHTML = '';
            projects.forEach(project => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${project.id}</th>
                    <td>${project.projectName}</td>
                    <td>${project.manager}</td>
                    <td>${project.startDate}</td>
                    <td>${project.endDate}</td>
                    <td>${project.priority}</td>
                    <td>${project.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadProjectForEdit(${project.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${project.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                projectTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            projectToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (projectToDeleteId !== null) {
                deleteProject(projectToDeleteId);
                deleteModal.hide();
                projectToDeleteId = null;
            }
        });

        // Function to delete a project
        function deleteProject(id) {
            projects = projects.filter(project => project.id !== id);
            renderProjects();
        }

        // Function to populate the form with project data for editing
        function loadProjectForEdit(id) {
            const project = projects.find(p => p.id === id);
            if (project) {
                projectToEditId = project.id;
                formTitle.textContent = 'Update Project';
                document.getElementById('projectId').value = project.id;
                document.getElementById('projectName').value = project.projectName;
                document.getElementById('manager').value = project.manager;
                document.getElementById('startDate').value = project.startDate;
                document.getElementById('endDate').value = project.endDate;
                document.getElementById('priority').value = project.priority;
                document.getElementById('status').value = project.status;
                document.getElementById('description').value = project.description;
                
                // Show the form if it's hidden
                projectFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            projectForm.reset();
            projectToEditId = null;
            formTitle.textContent = 'Add a New Project';
            document.getElementById('projectId').value = '';
            projectFormCollapse.hide();
        }

        // Handle form submission
        projectForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const projectName = document.getElementById('projectName').value;
            const manager = document.getElementById('manager').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const priority = document.getElementById('priority').value;
            const status = document.getElementById('status').value;
            const description = document.getElementById('description').value;

            if (projectToEditId) {
                // Update existing project
                const project = projects.find(p => p.id === projectToEditId);
                if (project) {
                    project.projectName = projectName;
                    project.manager = manager;
                    project.startDate = startDate;
                    project.endDate = endDate;
                    project.priority = priority;
                    project.status = status;
                    project.description = description;
                }
            } else {
                // Add new project
                currentId++;
                const newProject = {
                    id: currentId,
                    projectName: projectName,
                    manager: manager,
                    startDate: startDate,
                    endDate: endDate,
                    priority: priority,
                    status: status,
                    description: description
                };
                projects.push(newProject);
            }

            // Re-render the table and reset the form
            renderProjects();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderProjects();
        });
    </script>

</body>
</html>


