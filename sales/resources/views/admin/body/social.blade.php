<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Management</title>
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
                    <h3 class="mb-0">Social Management</h3>
                    <button id="addSocialBtn" class="btn btn-success" data-bs-toggle="collapse" href="#socialFormCollapse" role="button" aria-expanded="false" aria-controls="socialFormCollapse">
                        Add New Social Item
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Social Form Section -->
                <div class="collapse mb-4" id="socialFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Social Item</h4>
                        <form id="socialForm">
                            <input type="hidden" id="socialId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="socialTitle" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="socialTitle" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="author" class="form-label">Author/User</label>
                                    <input type="text" class="form-control" id="author" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="platform" class="form-label">Platform</label>
                                    <select class="form-select" id="platform" required>
                                        <option value="Twitter">Twitter</option>
                                        <option value="Facebook">Facebook</option>
                                        <option value="Instagram">Instagram</option>
                                        <option value="LinkedIn">LinkedIn</option>
                                        <option value="Eventbrite">Eventbrite</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Draft">Draft</option>
                                        <option value="Published">Published</option>
                                        <option value="Scheduled">Scheduled</option>
                                        <option value="Cancelled">Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="socialDate" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="socialDate" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content/Description</label>
                                <textarea class="form-control" id="content" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Social Item</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Social List Section -->
                <h4 class="mb-3">All Social Items</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">Platform</th>
                                <th scope="col">Status</th>
                                <th scope="col">Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="socialTableBody">
                            <!-- Social item rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this social item? This action cannot be undone.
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
        // Array to store social data (simulating a database)
        let socialItems = [
            { id: 1, title: "Announcing Q3 Earnings", author: "Corporate Account", platform: "Twitter", status: "Published", socialDate: "2024-07-30", content: "We're excited to announce record-breaking earnings for Q3!" },
            { id: 2, title: "Company Picnic", author: "HR Team", platform: "Eventbrite", status: "Scheduled", socialDate: "2024-08-15", content: "Join us for our annual company picnic at Central Park. RSVP by August 10th." },
            { id: 3, title: "Product Update Video", author: "Marketing Dept", platform: "LinkedIn", status: "Draft", socialDate: "2024-08-05", content: "A new video showcasing our latest product features is in the works." }
        ];

        let currentId = 3;
        let socialToEditId = null;
        let socialToDeleteId = null;

        const socialForm = document.getElementById('socialForm');
        const socialFormCollapse = new bootstrap.Collapse(document.getElementById('socialFormCollapse'), { toggle: false });
        const socialTableBody = document.getElementById('socialTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the social table
        function renderSocialItems() {
            socialTableBody.innerHTML = '';
            socialItems.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${item.id}</th>
                    <td>${item.title}</td>
                    <td>${item.author}</td>
                    <td>${item.platform}</td>
                    <td>${item.status}</td>
                    <td>${item.socialDate}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadSocialItemForEdit(${item.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${item.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                socialTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            socialToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (socialToDeleteId !== null) {
                deleteSocialItem(socialToDeleteId);
                deleteModal.hide();
                socialToDeleteId = null;
            }
        });

        // Function to delete a social item
        function deleteSocialItem(id) {
            socialItems = socialItems.filter(item => item.id !== id);
            renderSocialItems();
        }

        // Function to populate the form with social item data for editing
        function loadSocialItemForEdit(id) {
            const item = socialItems.find(s => s.id === id);
            if (item) {
                socialToEditId = item.id;
                formTitle.textContent = 'Update Social Item';
                document.getElementById('socialId').value = item.id;
                document.getElementById('socialTitle').value = item.title;
                document.getElementById('author').value = item.author;
                document.getElementById('platform').value = item.platform;
                document.getElementById('status').value = item.status;
                document.getElementById('socialDate').value = item.socialDate;
                document.getElementById('content').value = item.content;
                
                // Show the form if it's hidden
                socialFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            socialForm.reset();
            socialToEditId = null;
            formTitle.textContent = 'Add a New Social Item';
            document.getElementById('socialId').value = '';
            socialFormCollapse.hide();
        }

        // Handle form submission
        socialForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const title = document.getElementById('socialTitle').value;
            const author = document.getElementById('author').value;
            const platform = document.getElementById('platform').value;
            const status = document.getElementById('status').value;
            const socialDate = document.getElementById('socialDate').value;
            const content = document.getElementById('content').value;

            if (socialToEditId) {
                // Update existing social item
                const item = socialItems.find(s => s.id === socialToEditId);
                if (item) {
                    item.title = title;
                    item.author = author;
                    item.platform = platform;
                    item.status = status;
                    item.socialDate = socialDate;
                    item.content = content;
                }
            } else {
                // Add new social item
                currentId++;
                const newItem = {
                    id: currentId,
                    title: title,
                    author: author,
                    platform: platform,
                    status: status,
                    socialDate: socialDate,
                    content: content
                };
                socialItems.push(newItem);
            }

            // Re-render the table and reset the form
            renderSocialItems();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderSocialItems();
        });
    </script>

</body>
</html>


