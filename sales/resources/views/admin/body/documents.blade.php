<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Management</title>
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
                    <h3 class="mb-0">Document Management</h3>
                    <button id="addDocumentBtn" class="btn btn-success" data-bs-toggle="collapse" href="#documentFormCollapse" role="button" aria-expanded="false" aria-controls="documentFormCollapse">
                        Add New Document
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Document Form Section -->
                <div class="collapse mb-4" id="documentFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Document</h4>
                        <form id="documentForm">
                            <input type="hidden" id="documentId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="documentTitle" class="form-label">Document Title</label>
                                    <input type="text" class="form-control" id="documentTitle" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="author" class="form-label">Author</label>
                                    <input type="text" class="form-control" id="author" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="documentType" class="form-label">Type</label>
                                    <select class="form-select" id="documentType" required>
                                        <option value="Report">Report</option>
                                        <option value="Proposal">Proposal</option>
                                        <option value="Manual">Manual</option>
                                        <option value="Policy">Policy</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="Draft">Draft</option>
                                        <option value="In Review">In Review</option>
                                        <option value="Final">Final</option>
                                        <option value="Archived">Archived</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="creationDate" class="form-label">Creation Date</label>
                                    <input type="date" class="form-control" id="creationDate" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description/Summary</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Document</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Document List Section -->
                <h4 class="mb-3">All Documents</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">Type</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="documentTableBody">
                            <!-- Document rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this document? This action cannot be undone.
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
        // Array to store document data (simulating a database)
        let documents = [
            { id: 1, title: "Q3 Performance Report", author: "Jane Doe", type: "Report", status: "Final", creationDate: "2024-07-25", description: "Detailed summary of Q3 financial performance and market analysis." },
            { id: 2, title: "New Employee Handbook", author: "John Smith", type: "Manual", status: "In Review", creationDate: "2024-07-28", description: "Draft version of the updated employee handbook policies." },
            { id: 3, title: "Project Alpha Proposal", author: "Alice Johnson", type: "Proposal", status: "Draft", creationDate: "2024-07-30", description: "Initial proposal for the upcoming Project Alpha initiative." }
        ];

        let currentId = 3;
        let documentToEditId = null;
        let documentToDeleteId = null;

        const documentForm = document.getElementById('documentForm');
        const documentFormCollapse = new bootstrap.Collapse(document.getElementById('documentFormCollapse'), { toggle: false });
        const documentTableBody = document.getElementById('documentTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the document table
        function renderDocuments() {
            documentTableBody.innerHTML = '';
            documents.forEach(document => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${document.id}</th>
                    <td>${document.title}</td>
                    <td>${document.author}</td>
                    <td>${document.type}</td>
                    <td>${document.status}</td>
                    <td>${document.creationDate}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadDocumentForEdit(${document.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${document.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                documentTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            documentToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (documentToDeleteId !== null) {
                deleteDocument(documentToDeleteId);
                deleteModal.hide();
                documentToDeleteId = null;
            }
        });

        // Function to delete a document
        function deleteDocument(id) {
            documents = documents.filter(document => document.id !== id);
            renderDocuments();
        }

        // Function to populate the form with document data for editing
        function loadDocumentForEdit(id) {
            const document = documents.find(d => d.id === id);
            if (document) {
                documentToEditId = document.id;
                formTitle.textContent = 'Update Document';
                document.getElementById('documentId').value = document.id;
                document.getElementById('documentTitle').value = document.title;
                document.getElementById('author').value = document.author;
                document.getElementById('documentType').value = document.type;
                document.getElementById('status').value = document.status;
                document.getElementById('creationDate').value = document.creationDate;
                document.getElementById('description').value = document.description;
                
                // Show the form if it's hidden
                documentFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            documentForm.reset();
            documentToEditId = null;
            formTitle.textContent = 'Add a New Document';
            document.getElementById('documentId').value = '';
            documentFormCollapse.hide();
        }

        // Handle form submission
        documentForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const title = document.getElementById('documentTitle').value;
            const author = document.getElementById('author').value;
            const type = document.getElementById('documentType').value;
            const status = document.getElementById('status').value;
            const creationDate = document.getElementById('creationDate').value;
            const description = document.getElementById('description').value;

            if (documentToEditId) {
                // Update existing document
                const document = documents.find(d => d.id === documentToEditId);
                if (document) {
                    document.title = title;
                    document.author = author;
                    document.type = type;
                    document.status = status;
                    document.creationDate = creationDate;
                    document.description = description;
                }
            } else {
                // Add new document
                currentId++;
                const newDocument = {
                    id: currentId,
                    title: title,
                    author: author,
                    type: type,
                    status: status,
                    creationDate: creationDate,
                    description: description
                };
                documents.push(newDocument);
            }

            // Re-render the table and reset the form
            renderDocuments();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderDocuments();
        });
    </script>

</body>
</html>


