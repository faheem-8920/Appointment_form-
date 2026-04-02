<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment Form</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        
        body {
            background: #f2f6fc;
            font-family: "Poppins", sans-serif;
        }

        
        .card {
            border: none;
            border-radius: 12px;
        }

        .card-header {
            border-radius: 12px 12px 0 0 !important;
            padding: 20px;
        }

       
        .form-label {
            font-weight: 600;
            color: #333;
        }

       
        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #cfd6e1;
            padding: 10px 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4a8bff;
            box-shadow: 0 0 0 0.2rem rgba(74, 139, 255, 0.25);
        }

        
        .btn-primary {
            background: #4a8bff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #2d6ce1;
        }

        textarea.form-control {
            resize: none;
            min-height: 100px;
        }

        
        .card.shadow {
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12) !important;
        }

        @media (max-width: 576px) {
            .card {
                margin: 10px;
            }
        }
    </style>
</head>

<body>

<form action="/submit" method="POST">
    @csrf
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Book a Doctor Appointment</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+92 334 567 890" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <select name="department" class="form-select" required>
                        <option selected disabled>Select Department</option>
                        <option>Cardiology</option>
                        <option>Dermatology</option>
                        <option>Orthopedics</option>
                        <option>Pediatrics</option>
                        <option>General Medicine</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Doctor</label>
                    <select name="doctor_name" class="form-select" required>
                        <option selected disabled>Select Doctor</option>
                        <option value="1">Dr. John Smith</option>
                        <option value="2">Dr. Maria Johnson</option>
                        <option value="3">Dr. Ahmed Khan</option>
                        <option value="4">Dr. Laura White</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Preferred Date</label>
                    <input type="date" name="app_date" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
