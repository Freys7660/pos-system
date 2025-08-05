<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Call Management</title>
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
                    <h3 class="mb-0">Call Management</h3>
                    <button id="addCallBtn" class="btn btn-success" data-bs-toggle="collapse" href="#callFormCollapse" role="button" aria-expanded="false" aria-controls="callFormCollapse">
                        Log New Call
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Call Form Section -->
                <div class="collapse mb-4" id="callFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Log a New Call</h4>
                        <form id="callForm">
                            <input type="hidden" id="callId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="callSubject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="callSubject" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="customer" class="form-label">Customer</label>
                                    <input type="text" class="form-control" id="customer" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="callDate" class="form-label">Call Date</label>
                                    <input type="date" class="form-control" id="callDate" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="callTime" class="form-label">Call Time</label>
                                    <input type="time" class="form-control" id="callTime" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="duration" class="form-label">Duration (min)</label>
                                    <input type="number" class="form-control" id="duration" min="0" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="purpose" class="form-label">Purpose/Notes</label>
                                <textarea class="form-control" id="purpose" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" required>
                                    <option value="Completed">Completed</option>
                                    <option value="Scheduled">Scheduled</option>
                                    <option value="Canceled">Canceled</option>
                                </select>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Call</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Call List Section -->
                <h4 class="mb-3">All Calls</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Date & Time</th>
                                <th scope="col">Duration (min)</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="callTableBody">
                            <!-- Call rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this call record? This action cannot be undone.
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
        // Array to store call data (simulating a database)
        let calls = [
            { id: 1, subject: "Follow-up on Proposal", customer: "Acme Corp", callDate: "2024-07-25", callTime: "10:30", duration: 30, purpose: "Discuss terms of the proposal.", status: "Completed" },
            { id: 2, subject: "Initial Contact", customer: "Innovate Ltd", callDate: "2024-07-28", callTime: "14:00", duration: 15, purpose: "Introduce our services.", status: "Scheduled" },
            { id: 3, subject: "Quarterly Review", customer: "Global Solutions", callDate: "2024-07-29", callTime: "11:00", duration: 60, purpose: "Review Q2 performance and plan Q3.", status: "Completed" }
        ];

        let currentId = 3;
        let callToEditId = null;
        let callToDeleteId = null;

        const callForm = document.getElementById('callForm');
        const callFormCollapse = new bootstrap.Collapse(document.getElementById('callFormCollapse'), { toggle: false });
        const callTableBody = document.getElementById('callTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the call table
        function renderCalls() {
            callTableBody.innerHTML = '';
            calls.forEach(call => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${call.id}</th>
                    <td>${call.subject}</td>
                    <td>${call.customer}</td>
                    <td>${call.callDate} ${call.callTime}</td>
                    <td>${call.duration}</td>
                    <td>${call.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadCallForEdit(${call.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${call.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                callTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            callToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (callToDeleteId !== null) {
                deleteCall(callToDeleteId);
                deleteModal.hide();
                callToDeleteId = null;
            }
        });

        // Function to delete a call record
        function deleteCall(id) {
            calls = calls.filter(call => call.id !== id);
            renderCalls();
        }

        // Function to populate the form with call data for editing
        function loadCallForEdit(id) {
            const call = calls.find(c => c.id === id);
            if (call) {
                callToEditId = call.id;
                formTitle.textContent = 'Update Call Record';
                document.getElementById('callId').value = call.id;
                document.getElementById('callSubject').value = call.subject;
                document.getElementById('customer').value = call.customer;
                document.getElementById('callDate').value = call.callDate;
                document.getElementById('callTime').value = call.callTime;
                document.getElementById('duration').value = call.duration;
                document.getElementById('purpose').value = call.purpose;
                document.getElementById('status').value = call.status;
                
                // Show the form if it's hidden
                callFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            callForm.reset();
            callToEditId = null;
            formTitle.textContent = 'Log a New Call';
            document.getElementById('callId').value = '';
            callFormCollapse.hide();
        }

        // Handle form submission
        callForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const subject = document.getElementById('callSubject').value;
            const customer = document.getElementById('customer').value;
            const callDate = document.getElementById('callDate').value;
            const callTime = document.getElementById('callTime').value;
            const duration = parseInt(document.getElementById('duration').value);
            const purpose = document.getElementById('purpose').value;
            const status = document.getElementById('status').value;

            if (callToEditId) {
                // Update existing call record
                const call = calls.find(c => c.id === callToEditId);
                if (call) {
                    call.subject = subject;
                    call.customer = customer;
                    call.callDate = callDate;
                    call.callTime = callTime;
                    call.duration = duration;
                    call.purpose = purpose;
                    call.status = status;
                }
            } else {
                // Add new call record
                currentId++;
                const newCall = {
                    id: currentId,
                    subject: subject,
                    customer: customer,
                    callDate: callDate,
                    callTime: callTime,
                    duration: duration,
                    purpose: purpose,
                    status: status
                };
                calls.push(newCall);
            }

            // Re-render the table and reset the form
            renderCalls();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderCalls();
        });
    </script>

</body>
</html>


