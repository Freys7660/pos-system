<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Meeting</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            max-width: 600px;
            width: 100%;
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

    <div class="container">
        <div class="card">
            <div class="card-header text-center py-3">
                <h3 class="mb-0">Request a Meeting</h3>
                <p class="text-white-50 mb-0">Fill out the form below to schedule a meeting.</p>
            </div>
            <div class="card-body">
                <form id="meetingForm" onsubmit="handleFormSubmission(event)">
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Meeting Subject</label>
                        <input type="text" class="form-control" id="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="dateTime" class="form-label">Preferred Date and Time</label>
                        <input type="datetime-local" class="form-control" id="dateTime" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Additional Details</label>
                        <textarea class="form-control" id="message" rows="4"></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Request Meeting</button>
                    </div>
                </form>
                
                <!-- Confirmation message box -->
                <div id="confirmationMessage" class="alert alert-success mt-4 d-none" role="alert">
                    Your meeting request has been submitted! An email with a Google Meet link will be sent shortly.
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN (Bundle with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        // A simple function to handle the form submission
        function handleFormSubmission(event) {
            // Prevent the default form submission behavior
            event.preventDefault();

            // Get form element and values
            const form = document.getElementById('meetingForm');
            const fullName = document.getElementById('fullName').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const dateTime = document.getElementById('dateTime').value;
            const message = document.getElementById('message').value;

            // Log the form data to the console
            // In a real application, you would send this data to a backend server
            console.log("--- New Meeting Request ---");
            console.log("Full Name:", fullName);
            console.log("Email:", email);
            console.log("Subject:", subject);
            console.log("Date/Time:", dateTime);
            console.log("Details:", message);

            // Here, we simulate the creation of a Google Meet link.
            // A real implementation would use a backend to call the Google Calendar API
            // to generate a link and send a calendar invite.
            const dummyMeetLink = 'https://meet.google.com/abc-def-ghi';
            console.log("Simulated Google Meet Link:", dummyMeetLink);

            // Display a success message to the user
            const confirmationMessage = document.getElementById('confirmationMessage');
            confirmationMessage.classList.remove('d-none');
            
            // Optionally, clear the form after submission
            form.reset();

            // Optionally, hide the message after a few seconds
            setTimeout(() => {
                confirmationMessage.classList.add('d-none');
            }, 5000); // Hide after 5 seconds
        }
    </script>

</body>
</html>


