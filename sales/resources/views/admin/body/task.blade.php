<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management</title>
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
                    <h3 class="mb-0">Task Management</h3>
                    <button id="addTaskBtn" class="btn btn-success" data-bs-toggle="collapse" href="#taskFormCollapse" role="button" aria-expanded="false" aria-controls="taskFormCollapse">
                        Add New Task
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Task Form Section -->
                <div class="collapse mb-4" id="taskFormCollapse">
                    <div class="card card-body bg-light">
                        <h4 id="formTitle">Add a New Task</h4>
                        <form id="taskForm">
                            <input type="hidden" id="taskId">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="taskTitle" class="form-label">Task Title</label>
                                    <input type="text" class="form-control" id="taskTitle" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="assignee" class="form-label">Assignee</label>
                                    <input type="text" class="form-control" id="assignee" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="dueDate" class="form-label">Due Date</label>
                                    <input type="date" class="form-control" id="dueDate" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select class="form-select" id="priority" required>
                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" required>
                                        <option value="To Do">To Do</option>
                                        <option value="In Progress">In Progress</option>
                                        <option value="Done">Done</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Task</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Task List Section -->
                <h4 class="mb-3">All Tasks</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Assignee</th>
                                <th scope="col">Due Date</th>
                                <th scope="col">Priority</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="taskTableBody">
                            <!-- Task rows will be dynamically inserted here -->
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
                    Are you sure you want to delete this task? This action cannot be undone.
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
        // Array to store task data (simulating a database)
        let tasks = [
            { id: 1, taskTitle: "Fix login page bug", assignee: "Jane Doe", dueDate: "2024-08-10", priority: "High", status: "In Progress", description: "The login button is not working on mobile devices." },
            { id: 2, taskTitle: "Write marketing copy for Q3 campaign", assignee: "John Smith", dueDate: "2024-08-05", priority: "Medium", status: "To Do", description: "Create compelling copy for social media and email marketing." },
            { id: 3, taskTitle: "Review Q2 financial report", assignee: "Alice Johnson", dueDate: "2024-07-31", priority: "Low", status: "Done", description: "Check all figures and prepare presentation for the board meeting." }
        ];

        let currentId = 3;
        let taskToEditId = null;
        let taskToDeleteId = null;

        const taskForm = document.getElementById('taskForm');
        const taskFormCollapse = new bootstrap.Collapse(document.getElementById('taskFormCollapse'), { toggle: false });
        const taskTableBody = document.getElementById('taskTableBody');
        const formTitle = document.getElementById('formTitle');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to render the task table
        function renderTasks() {
            taskTableBody.innerHTML = '';
            tasks.forEach(task => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <th scope="row">${task.id}</th>
                    <td>${task.taskTitle}</td>
                    <td>${task.assignee}</td>
                    <td>${task.dueDate}</td>
                    <td>${task.priority}</td>
                    <td>${task.status}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="loadTaskForEdit(${task.id})">
                            <i data-lucide="pencil" style="width:16px; height:16px;"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteModal(${task.id})">
                            <i data-lucide="trash-2" style="width:16px; height:16px;"></i> Delete
                        </button>
                    </td>
                `;
                taskTableBody.appendChild(row);
            });
            // Re-render Lucide icons
            lucide.createIcons();
        }

        // Function to show the delete confirmation modal
        function showDeleteModal(id) {
            taskToDeleteId = id;
            deleteModal.show();
        }

        // Function to handle the actual deletion
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (taskToDeleteId !== null) {
                deleteTask(taskToDeleteId);
                deleteModal.hide();
                taskToDeleteId = null;
            }
        });

        // Function to delete a task
        function deleteTask(id) {
            tasks = tasks.filter(task => task.id !== id);
            renderTasks();
        }

        // Function to populate the form with task data for editing
        function loadTaskForEdit(id) {
            const task = tasks.find(t => t.id === id);
            if (task) {
                taskToEditId = task.id;
                formTitle.textContent = 'Update Task';
                document.getElementById('taskId').value = task.id;
                document.getElementById('taskTitle').value = task.taskTitle;
                document.getElementById('assignee').value = task.assignee;
                document.getElementById('dueDate').value = task.dueDate;
                document.getElementById('priority').value = task.priority;
                document.getElementById('status').value = task.status;
                document.getElementById('description').value = task.description;
                
                // Show the form if it's hidden
                taskFormCollapse.show();
            }
        }

        // Function to reset the form
        function resetForm() {
            taskForm.reset();
            taskToEditId = null;
            formTitle.textContent = 'Add a New Task';
            document.getElementById('taskId').value = '';
            taskFormCollapse.hide();
        }

        // Handle form submission
        taskForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const taskTitle = document.getElementById('taskTitle').value;
            const assignee = document.getElementById('assignee').value;
            const dueDate = document.getElementById('dueDate').value;
            const priority = document.getElementById('priority').value;
            const status = document.getElementById('status').value;
            const description = document.getElementById('description').value;

            if (taskToEditId) {
                // Update existing task
                const task = tasks.find(t => t.id === taskToEditId);
                if (task) {
                    task.taskTitle = taskTitle;
                    task.assignee = assignee;
                    task.dueDate = dueDate;
                    task.priority = priority;
                    task.status = status;
                    task.description = description;
                }
            } else {
                // Add new task
                currentId++;
                const newTask = {
                    id: currentId,
                    taskTitle: taskTitle,
                    assignee: assignee,
                    dueDate: dueDate,
                    priority: priority,
                    status: status,
                    description: description
                };
                tasks.push(newTask);
            }

            // Re-render the table and reset the form
            renderTasks();
            resetForm();
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderTasks();
        });
    </script>

</body>
</html>


