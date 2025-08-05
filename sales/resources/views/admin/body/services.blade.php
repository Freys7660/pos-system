<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Management</title>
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
                    <h3 class="mb-0">Service Management</h3>
                    <button id="addServiceBtn" class="btn btn-success" data-bs-toggle="collapse" href="#serviceFormCollapse" role="button" aria-expanded="false" aria-controls="serviceFormCollapse">
                        Add New Service
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Service Form Section -->
                <div class="collapse mb-4" id="serviceFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Service</h4>
                        <form id="serviceForm">
                            <input type="hidden" id="serviceId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="serviceName" class="form-label">Service Name</label>
                                    <input type="text" class="form-control" id="serviceName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="provider" class="form-label">Provider</label>
                                    <input type="text" class="form-control" id="provider" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="serviceType" class="form-label">Type</label>
                                    <select class="form-select" id="serviceType" required>
                                        <option value="Consulting">Consulting</option>
                                        <option value="Development">Development</option>
                                        <option value="Maintenance">Maintenance</option>
                                        <option value="Support">Support</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Active">Active</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Suspended">Suspended</option>
                                        <option value="Archived">Archived</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="startDate" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="startDate" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Service</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Service List Section -->
                <h4 class="mb-3">All Services</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Service Name</th>
                                <th scope="col">Provider</th>
                                <th scope="col">Type</th>
                                <th scope="col">Status</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="serviceTableBody">
                            <!-- Service rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this service? This action cannot be undone.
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
        // Array to store service data (simulating a database)
        let services = [
            { id: 1, serviceName: "Website Development", provider: "WebSolutions Inc.", serviceType: "Development", status: "Active", startDate: "2024-06-15", description: "Full-stack development of a new e-commerce website." },
            { id: 2, serviceName: "IT Support Contract", provider: "TechFix LLC", serviceType: "Support", status: "Pending", startDate: "2024-08-01", description: "Monthly contract for desktop and network support." },
            { id: 3, serviceName: "Cloud Migration Consulting", provider: "Cloudy Co.", serviceType: "Consulting", status: "Active", startDate: "2024-07-20", description: "Consultation and planning for migrating infrastructure to the cloud." }
        ];

        let currentId = 3;
        let serviceToEditId = null;
        let serviceToDeleteId = null;

        const serviceForm = document.getElementById('serviceForm');
        const serviceFormCollapse = new bootstrap.Collapse(document.getElementById('serviceFormCollapse'), { toggle: false });
        const serviceTableBody = document.getElementById('serviceTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the service table
        function renderServices() {
            serviceTableBody.innerHTML = '';
            services.forEach(service => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${service.id}</th>
                    <td>${service.serviceName}</td>
                    <td>${service.provider}</td>
                    <td>${service.serviceType}</td>
                    <td>${service.status}</td>
                    <td>${service.startDate}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadServiceForEdit(${service.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${service.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                serviceTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            serviceToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (serviceToDeleteId !== null) {
                deleteService(serviceToDeleteId);
                deleteModal.hide();
                serviceToDeleteId = null;
            }
        });

        // Function to delete a service
        function deleteService(id) {
            services = services.filter(service => service.id !== id);
            renderServices();
        }

        // Function to populate the form with service data for editing
        function loadServiceForEdit(id) {
            const service = services.find(s => s.id === id);
            if (service) {
                serviceToEditId = service.id;
                formTitle.textContent = 'Update Service';
                document.getElementById('serviceId').value = service.id;
                document.getElementById('serviceName').value = service.serviceName;
                document.getElementById('provider').value = service.provider;
                document.getElementById('serviceType').value = service.serviceType;
                document.getElementById('status').value = service.status;
                document.getElementById('startDate').value = service.startDate;
                document.getElementById('description').value = service.description;
                
                // Show the form if it's hidden
                serviceFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            serviceForm.reset();
            serviceToEditId = null;
            formTitle.textContent = 'Add a New Service';
            document.getElementById('serviceId').value = '';
            serviceFormCollapse.hide();
        }

        // Handle form submission
        serviceForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const serviceName = document.getElementById('serviceName').value;
            const provider = document.getElementById('provider').value;
            const serviceType = document.getElementById('serviceType').value;
            const status = document.getElementById('status').value;
            const startDate = document.getElementById('startDate').value;
            const description = document.getElementById('description').value;

            if (serviceToEditId) {
                // Update existing service
                const service = services.find(s => s.id === serviceToEditId);
                if (service) {
                    service.serviceName = serviceName;
                    service.provider = provider;
                    service.serviceType = serviceType;
                    service.status = status;
                    service.startDate = startDate;
                    service.description = description;
                }
            } else {
                // Add new service
                currentId++;
                const newService = {
                    id: currentId,
                    serviceName: serviceName,
                    provider: provider,
                    serviceType: serviceType,
                    status: status,
                    startDate: startDate,
                    description: description
                };
                services.push(newService);
            }

            // Re-render the table and reset the form
            renderServices();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderServices();
        });
    </script>

</body>
</html>


