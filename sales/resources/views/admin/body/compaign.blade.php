<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign Management</title>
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
                    <h3 class="mb-0">Campaign Management</h3>
                    <button id="addCampaignBtn" class="btn btn-success" data-bs-toggle="collapse" href="#campaignFormCollapse" role="button" aria-expanded="false" aria-controls="campaignFormCollapse">
                        Add New Campaign
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Campaign Form Section -->
                <div class="collapse mb-4" id="campaignFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Campaign</h4>
                        <form id="campaignForm">
                            <input type="hidden" id="campaignId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="campaignName" class="form-label">Campaign Name</label>
                                    <input type="text" class="form-control" id="campaignName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="budget" class="form-label">Budget ($)</label>
                                    <input type="number" class="form-control" id="budget" min="0" step="0.01" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="startDate" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="startDate" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="endDate" class="form-label">End Date</label>
                                    <input type="date" class="form-control" id="endDate" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="goal" class="form-label">Goal/Description</label>
                                <textarea class="form-control" id="goal" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" required>
                                    <option value="Planned">Planned</option>
                                    <option value="Active">Active</option>
                                    <option value="Completed">Completed</option>
                                    <option value="Canceled">Canceled</option>
                                </select>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Campaign</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Campaign List Section -->
                <h4 class="mb-3">All Campaigns</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Budget</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="campaignTableBody">
                            <!-- Campaign rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this campaign? This action cannot be undone.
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
        // Array to store campaign data (simulating a database)
        let campaigns = [
            { id: 1, name: "Summer Sale 2024", budget: 5000.00, startDate: "2024-06-01", endDate: "2024-08-31", goal: "Increase Q3 sales by 20%", status: "Active" },
            { id: 2, name: "Holiday Campaign", budget: 10000.00, startDate: "2024-11-15", endDate: "2024-12-31", goal: "Achieve record holiday sales", status: "Planned" },
            { id: 3, name: "New Product Launch", budget: 2500.50, startDate: "2024-05-01", endDate: "2024-06-30", goal: "Generate buzz and pre-orders for new product", status: "Completed" }
        ];

        let currentId = 3;
        let campaignToEditId = null;
        let campaignToDeleteId = null;

        const campaignForm = document.getElementById('campaignForm');
        const campaignFormCollapse = new bootstrap.Collapse(document.getElementById('campaignFormCollapse'), { toggle: false });
        const campaignTableBody = document.getElementById('campaignTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the campaign table
        function renderCampaigns() {
            campaignTableBody.innerHTML = '';
            campaigns.forEach(campaign => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${campaign.id}</th>
                    <td>${campaign.name}</td>
                    <td>$${campaign.budget.toFixed(2)}</td>
                    <td>${campaign.startDate}</td>
                    <td>${campaign.endDate}</td>
                    <td>${campaign.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadCampaignForEdit(${campaign.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${campaign.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                campaignTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            campaignToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (campaignToDeleteId !== null) {
                deleteCampaign(campaignToDeleteId);
                deleteModal.hide();
                campaignToDeleteId = null;
            }
        });

        // Function to delete a campaign
        function deleteCampaign(id) {
            campaigns = campaigns.filter(campaign => campaign.id !== id);
            renderCampaigns();
        }

        // Function to populate the form with campaign data for editing
        function loadCampaignForEdit(id) {
            const campaign = campaigns.find(c => c.id === id);
            if (campaign) {
                campaignToEditId = campaign.id;
                formTitle.textContent = 'Update Campaign';
                document.getElementById('campaignId').value = campaign.id;
                document.getElementById('campaignName').value = campaign.name;
                document.getElementById('budget').value = campaign.budget;
                document.getElementById('startDate').value = campaign.startDate;
                document.getElementById('endDate').value = campaign.endDate;
                document.getElementById('goal').value = campaign.goal;
                document.getElementById('status').value = campaign.status;
                
                // Show the form if it's hidden
                campaignFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            campaignForm.reset();
            campaignToEditId = null;
            formTitle.textContent = 'Add a New Campaign';
            document.getElementById('campaignId').value = '';
            campaignFormCollapse.hide();
        }

        // Handle form submission
        campaignForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const name = document.getElementById('campaignName').value;
            const budget = parseFloat(document.getElementById('budget').value);
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const goal = document.getElementById('goal').value;
            const status = document.getElementById('status').value;

            if (campaignToEditId) {
                // Update existing campaign
                const campaign = campaigns.find(c => c.id === campaignToEditId);
                if (campaign) {
                    campaign.name = name;
                    campaign.budget = budget;
                    campaign.startDate = startDate;
                    campaign.endDate = endDate;
                    campaign.goal = goal;
                    campaign.status = status;
                }
            } else {
                // Add new campaign
                currentId++;
                const newCampaign = {
                    id: currentId,
                    name: name,
                    budget: budget,
                    startDate: startDate,
                    endDate: endDate,
                    goal: goal,
                    status: status
                };
                campaigns.push(newCampaign);
            }

            // Re-render the table and reset the form
            renderCampaigns();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderCampaigns();
        });
    </script>

</body>
</html>


