<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Management</title>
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
                    <h3 class="mb-0">Vendor Management</h3>
                    <button id="addVendorBtn" class="btn btn-success" data-bs-toggle="collapse" href="#vendorFormCollapse" role="button" aria-expanded="false" aria-controls="vendorFormCollapse">
                        Add New Vendor
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Vendor Form Section -->
                <div class="collapse mb-4" id="vendorFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Vendor</h4>
                        <form id="vendorForm">
                            <input type="hidden" id="vendorId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="vendorName" class="form-label">Vendor Name</label>
                                    <input type="text" class="form-control" id="vendorName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contactPerson" class="form-label">Contact Person</label>
                                    <input type="text" class="form-control" id="contactPerson" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" required>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="On Hold">On Hold</option>
                                </select>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Vendor</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Vendor List Section -->
                <h4 class="mb-3">All Vendors</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Vendor Name</th>
                                <th scope="col">Contact Person</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="vendorTableBody">
                            <!-- Vendor rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this vendor? This action cannot be undone.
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
        // Array to store vendor data (simulating a database)
        let vendors = [
            { id: 1, name: "Global Suppliers Ltd.", contact: "Jane Doe", email: "jane.doe@globalsup.com", phone: "555-1234", status: "Active" },
            { id: 2, name: "Tech Parts Co.", contact: "John Smith", email: "john.s@techparts.net", phone: "555-5678", status: "On Hold" },
            { id: 3, name: "Office Express", contact: "Alice Williams", email: "alice.w@officeexp.org", phone: "555-8765", status: "Active" }
        ];

        let currentId = 3;
        let vendorToEditId = null;
        let vendorToDeleteId = null;

        const vendorForm = document.getElementById('vendorForm');
        const vendorFormCollapse = new bootstrap.Collapse(document.getElementById('vendorFormCollapse'), { toggle: false });
        const vendorTableBody = document.getElementById('vendorTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the vendor table
        function renderVendors() {
            vendorTableBody.innerHTML = '';
            vendors.forEach(vendor => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${vendor.id}</th>
                    <td>${vendor.name}</td>
                    <td>${vendor.contact}</td>
                    <td>${vendor.email}</td>
                    <td>${vendor.phone}</td>
                    <td>${vendor.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadVendorForEdit(${vendor.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${vendor.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                vendorTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            vendorToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (vendorToDeleteId !== null) {
                deleteVendor(vendorToDeleteId);
                deleteModal.hide();
                vendorToDeleteId = null;
            }
        });

        // Function to delete a vendor
        function deleteVendor(id) {
            vendors = vendors.filter(vendor => vendor.id !== id);
            renderVendors();
        }

        // Function to populate the form with vendor data for editing
        function loadVendorForEdit(id) {
            const vendor = vendors.find(v => v.id === id);
            if (vendor) {
                vendorToEditId = vendor.id;
                formTitle.textContent = 'Update Vendor';
                document.getElementById('vendorId').value = vendor.id;
                document.getElementById('vendorName').value = vendor.name;
                document.getElementById('contactPerson').value = vendor.contact;
                document.getElementById('email').value = vendor.email;
                document.getElementById('phone').value = vendor.phone;
                document.getElementById('status').value = vendor.status;
                
                // Show the form if it's hidden
                vendorFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            vendorForm.reset();
            vendorToEditId = null;
            formTitle.textContent = 'Add a New Vendor';
            document.getElementById('vendorId').value = '';
            vendorFormCollapse.hide();
        }

        // Handle form submission
        vendorForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const name = document.getElementById('vendorName').value;
            const contact = document.getElementById('contactPerson').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const status = document.getElementById('status').value;

            if (vendorToEditId) {
                // Update existing vendor
                const vendor = vendors.find(v => v.id === vendorToEditId);
                if (vendor) {
                    vendor.name = name;
                    vendor.contact = contact;
                    vendor.email = email;
                    vendor.phone = phone;
                    vendor.status = status;
                }
            } else {
                // Add new vendor
                currentId++;
                const newVendor = {
                    id: currentId,
                    name: name,
                    contact: contact,
                    email: email,
                    phone: phone,
                    status: status
                };
                vendors.push(newVendor);
            }

            // Re-render the table and reset the form
            renderVendors();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderVendors();
        });
    </script>

</body>
</html>


