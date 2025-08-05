<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forecast Management</title>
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
                    <h3 class="mb-0">Forecast Management</h3>
                    <button id="addForecastBtn" class="btn btn-success" data-bs-toggle="collapse" href="#forecastFormCollapse" role="button" aria-expanded="false" aria-controls="forecastFormCollapse">
                        Add New Forecast
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Forecast Form Section -->
                <div class="collapse mb-4" id="forecastFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Forecast</h4>
                        <form id="forecastForm">
                            <input type="hidden" id="forecastId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="forecastTitle" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="forecastTitle" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="owner" class="form-label">Owner</label>
                                    <input type="text" class="form-control" id="owner" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="period" class="form-label">Period</label>
                                    <input type="text" class="form-control" id="period" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="revenueTarget" class="form-label">Revenue Target</label>
                                    <input type="number" class="form-control" id="revenueTarget" step="0.01" min="0" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Draft">Draft</option>
                                        <option value="In Review">In Review</option>
                                        <option value="Approved">Approved</option>
                                        <option value="Archived">Archived</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Forecast</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Forecast List Section -->
                <h4 class="mb-3">All Forecasts</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Owner</th>
                                <th scope="col">Period</th>
                                <th scope="col">Revenue Target</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="forecastTableBody">
                            <!-- Forecast rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this forecast? This action cannot be undone.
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
        // Array to store forecast data (simulating a database)
        let forecasts = [
            { id: 1, title: "Q3 2024 Sales Forecast", owner: "Jane Doe", period: "Q3 2024", revenueTarget: 1500000, status: "In Review", description: "Projection for sales revenue in the third quarter of 2024." },
            { id: 2, title: "October Revenue Plan", owner: "John Smith", period: "October 2024", revenueTarget: 500000, status: "Draft", description: "Monthly forecast for October, focusing on new product launches." },
            { id: 3, title: "Annual 2024 Forecast", owner: "Alice Johnson", period: "2024", revenueTarget: 5800000, status: "Approved", description: "Company-wide annual revenue target for the fiscal year." }
        ];

        let currentId = 3;
        let forecastToEditId = null;
        let forecastToDeleteId = null;

        const forecastForm = document.getElementById('forecastForm');
        const forecastFormCollapse = new bootstrap.Collapse(document.getElementById('forecastFormCollapse'), { toggle: false });
        const forecastTableBody = document.getElementById('forecastTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the forecast table
        function renderForecasts() {
            forecastTableBody.innerHTML = '';
            forecasts.forEach(forecast => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${forecast.id}</th>
                    <td>${forecast.title}</td>
                    <td>${forecast.owner}</td>
                    <td>${forecast.period}</td>
                    <td>$${forecast.revenueTarget.toLocaleString()}</td>
                    <td>${forecast.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadForecastForEdit(${forecast.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${forecast.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                forecastTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            forecastToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (forecastToDeleteId !== null) {
                deleteForecast(forecastToDeleteId);
                deleteModal.hide();
                forecastToDeleteId = null;
            }
        });

        // Function to delete a forecast
        function deleteForecast(id) {
            forecasts = forecasts.filter(forecast => forecast.id !== id);
            renderForecasts();
        }

        // Function to populate the form with forecast data for editing
        function loadForecastForEdit(id) {
            const forecast = forecasts.find(f => f.id === id);
            if (forecast) {
                forecastToEditId = forecast.id;
                formTitle.textContent = 'Update Forecast';
                document.getElementById('forecastId').value = forecast.id;
                document.getElementById('forecastTitle').value = forecast.title;
                document.getElementById('owner').value = forecast.owner;
                document.getElementById('period').value = forecast.period;
                document.getElementById('revenueTarget').value = forecast.revenueTarget;
                document.getElementById('status').value = forecast.status;
                document.getElementById('description').value = forecast.description;
                
                // Show the form if it's hidden
                forecastFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            forecastForm.reset();
            forecastToEditId = null;
            formTitle.textContent = 'Add a New Forecast';
            document.getElementById('forecastId').value = '';
            forecastFormCollapse.hide();
        }

        // Handle form submission
        forecastForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const title = document.getElementById('forecastTitle').value;
            const owner = document.getElementById('owner').value;
            const period = document.getElementById('period').value;
            const revenueTarget = parseFloat(document.getElementById('revenueTarget').value);
            const status = document.getElementById('status').value;
            const description = document.getElementById('description').value;

            if (forecastToEditId) {
                // Update existing forecast
                const forecast = forecasts.find(f => f.id === forecastToEditId);
                if (forecast) {
                    forecast.title = title;
                    forecast.owner = owner;
                    forecast.period = period;
                    forecast.revenueTarget = revenueTarget;
                    forecast.status = status;
                    forecast.description = description;
                }
            } else {
                // Add new forecast
                currentId++;
                const newForecast = {
                    id: currentId,
                    title: title,
                    owner: owner,
                    period: period,
                    revenueTarget: revenueTarget,
                    status: status,
                    description: description
                };
                forecasts.push(newForecast);
            }

            // Re-render the table and reset the form
            renderForecasts();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderForecasts();
        });
    </script>

</body>
</html>


