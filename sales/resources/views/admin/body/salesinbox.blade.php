<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Inbox Management</title>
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
                    <h3 class="mb-0">Sales Inbox Management</h3>
                    <button id="addInquiryBtn" class="btn btn-success" data-bs-toggle="collapse" href="#inquiryFormCollapse" role="button" aria-expanded="false" aria-controls="inquiryFormCollapse">
                        Add New Inquiry
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Sales Inquiry Form Section -->
                <div class="collapse mb-4" id="inquiryFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Sales Inquiry</h4>
                        <form id="inquiryForm">
                            <input type="hidden" id="inquiryId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customerName" class="form-label">Customer Name</label>
                                    <input type="text" class="form-control" id="customerName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="companyName" class="form-label">Company Name</label>
                                    <input type="text" class="form-control" id="companyName" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="emailAddress" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="emailAddress" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label">Inquiry Subject</label>
                                    <input type="text" class="form-control" id="subject" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="3" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="receivedDate" class="form-label">Received Date</label>
                                    <input type="date" class="form-control" id="receivedDate" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="New">New</option>
                                        <option value="Contacted">Contacted</option>
                                        <option value="In Progress">In Progress</option>
                                        <option value="Closed">Closed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Inquiry</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sales Inquiry List Section -->
                <h4 class="mb-3">All Sales Inquiries</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Company</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inquiryTableBody">
                            <!-- Inquiry rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this sales inquiry? This action cannot be undone.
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
        // Array to store sales inquiry data (simulating a database)
        let salesInquiries = [
            { id: 1, customer: "Alice Johnson", company: "Tech Solutions", email: "alice.j@example.com", subject: "Product inquiry", message: "Hello, I am interested in your software suite for our company.", receivedDate: "2024-08-01", status: "New" },
            { id: 2, customer: "Bob Williams", company: "Global Enterprises", email: "bob.w@example.com", subject: "Pricing information", message: "Could you please send me a quote for your professional plan?", receivedDate: "2024-07-29", status: "Contacted" },
            { id: 3, customer: "Charlie Davis", company: "Local Startups", email: "charlie.d@example.com", subject: "Partnership opportunity", message: "I would like to discuss a potential partnership between our companies.", receivedDate: "2024-07-25", status: "In Progress" }
        ];

        let currentId = 3;
        let inquiryToEditId = null;
        let inquiryToDeleteId = null;

        const inquiryForm = document.getElementById('inquiryForm');
        const inquiryFormCollapse = new bootstrap.Collapse(document.getElementById('inquiryFormCollapse'), { toggle: false });
        const inquiryTableBody = document.getElementById('inquiryTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the sales inquiry table
        function renderInquiries() {
            inquiryTableBody.innerHTML = '';
            salesInquiries.forEach(inquiry => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${inquiry.id}</th>
                    <td>${inquiry.customer}</td>
                    <td>${inquiry.company}</td>
                    <td>${inquiry.subject}</td>
                    <td>${inquiry.receivedDate}</td>
                    <td>${inquiry.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadInquiryForEdit(${inquiry.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${inquiry.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                inquiryTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            inquiryToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (inquiryToDeleteId !== null) {
                deleteInquiry(inquiryToDeleteId);
                deleteModal.hide();
                inquiryToDeleteId = null;
            }
        });

        // Function to delete a sales inquiry
        function deleteInquiry(id) {
            salesInquiries = salesInquiries.filter(inquiry => inquiry.id !== id);
            renderInquiries();
        }

        // Function to populate the form with inquiry data for editing
        function loadInquiryForEdit(id) {
            const inquiry = salesInquiries.find(i => i.id === id);
            if (inquiry) {
                inquiryToEditId = inquiry.id;
                formTitle.textContent = 'Update Sales Inquiry';
                document.getElementById('inquiryId').value = inquiry.id;
                document.getElementById('customerName').value = inquiry.customer;
                document.getElementById('companyName').value = inquiry.company;
                document.getElementById('emailAddress').value = inquiry.email;
                document.getElementById('subject').value = inquiry.subject;
                document.getElementById('message').value = inquiry.message;
                document.getElementById('receivedDate').value = inquiry.receivedDate;
                document.getElementById('status').value = inquiry.status;
                
                // Show the form if it's hidden
                inquiryFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            inquiryForm.reset();
            inquiryToEditId = null;
            formTitle.textContent = 'Add a New Sales Inquiry';
            document.getElementById('inquiryId').value = '';
            inquiryFormCollapse.hide();
        }

        // Handle form submission
        inquiryForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const customer = document.getElementById('customerName').value;
            const company = document.getElementById('companyName').value;
            const email = document.getElementById('emailAddress').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            const receivedDate = document.getElementById('receivedDate').value;
            const status = document.getElementById('status').value;

            if (inquiryToEditId) {
                // Update existing inquiry
                const inquiry = salesInquiries.find(i => i.id === inquiryToEditId);
                if (inquiry) {
                    inquiry.customer = customer;
                    inquiry.company = company;
                    inquiry.email = email;
                    inquiry.subject = subject;
                    inquiry.message = message;
                    inquiry.receivedDate = receivedDate;
                    inquiry.status = status;
                }
            } else {
                // Add new inquiry
                currentId++;
                const newInquiry = {
                    id: currentId,
                    customer: customer,
                    company: company,
                    email: email,
                    subject: subject,
                    message: message,
                    receivedDate: receivedDate,
                    status: status
                };
                salesInquiries.push(newInquiry);
            }

            // Re-render the table and reset the form
            renderInquiries();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderInquiries();
        });
    </script>

</body>
</html>


