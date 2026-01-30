<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Your custom styles can be added here if needed -->
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background-color: #f5f5f5;

            background-image: url('images/istockphoto-1175031702-612x612.jpg');
            /* Replace 'path/to/your/image.jpg' with the actual path to your image file */
            background-size: cover;
            /* This property ensures that the background image covers the entire container */
            background-position: center;
            /* This property centers the background image */
            background-repeat: no-repeat;
        }

        .container {
            display: flex;
            max-width: 500px;
            width: 100%;
            margin: auto;
        }

        .left-container {
            flex: 1;
            padding: 20px;
            background-color: #FBFCFC;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* .right-container {
            flex: 1;
            
            align-items: center;
            justify-content: center;
        }

        .right-container img {
            max-width: 100%;
            height: auto;
        } */

        .card-title {
            font-size: 30px;
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .card-sub-title {
            margin-top: 10px;
            margin-bottom: 35px;
            font-size: 15px;
            text-align: center;
            color: #333;
            font-weight: bold;
        }

        .form-label {
            font-weight: bold;
            color: #555;
        }

        .form-control {
            border: 1px solid #ccc;
            border-radius: 5px;
            /* box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1); */
            margin-top: 10px;
            margin-bottom: 15px;
            padding: 10px;
            width: 95%;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px;
            cursor: pointer;
            margin-top: 25px;
            margin-bottom: 15px;
            width: 100%;
            border-radius: 5px;
            color: #FBFCFC;
            font-size: 15px;
            font-weight: bold;

        }

        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="left-container">
            <div class="card">
                <div class="card-body">
                    <h2 style="text-align: center; color: #007bff;">Welcome to TicketBuddy</h2>
                    <h4 class="card-title">Create Your Account</h4>
                    <p class="card-sub-title">Create a new account to view and manage your tickets</p>
                    <form id="signupForm" action="create-registered-user-bkend.php" method="post"
                        class="row g-3 needs-validation" novalidate>

                        <div class="mb-3">
                            <label for="fname" class="form-label">First Name</label></br>
                            <input type="text" class="form-control" name="fname" placeholder="Enter your first name"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="lname" class="form-label">Last Name</label></br>
                            <input type="text" class="form-control" name="lname" placeholder="Enter your last name"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label></br>
                            <input type="email" class="form-control" name="email" placeholder="Enter your email address"
                                required>
                        </div>
                        <div class="row">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label></br>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Enter a Strong Password" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3">
                                <label for="confirm-password" class="form-label">Confirm Password</label></br>
                                <input type="password" class="form-control" name="confirm-password"
                                    placeholder="Confirm your password" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary btn-block"
                                onclick="validateAndSubmit()">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- <div class="right-container">
            <img src="images\istockphoto-1175031702-612x612.jpg" alt="Image" />
        </div> -->
    </div>
    <script>
        function validateAndSubmit() {
            var form = document.getElementById('signupForm');
            var isValid = form.checkValidity();

            switch (true) {
                case !isValid:
                    displayError("Please fill out all required fields correctly.");
                    event.preventDefault();
                    break;

                case !isPasswordStrong(form.elements['password'].value):
                    displayError("Password should be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, and one number.");
                    event.preventDefault();
                    break;

                case form.elements['password'].value !== form.elements['confirm-password'].value:
                    displayError("Passwords do not match.");
                    event.preventDefault();
                    break;

                case !isValidEmail(form.elements['email'].value):
                    displayError("Please enter a valid email address.");
                    event.preventDefault();
                    break;

                case checkDuplicateEmail(form.elements['email'].value):
                    displayError("Email address is already registered.");
                    event.preventDefault();
                    break;

                default:
                    form.submit();
                    break;
            }
        }

        function isPasswordStrong(password) {
            var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
            return passwordRegex.test(password);
        }
        function isValidEmail(email) {
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        function displayError(message) {
            alert(message);
        }

        // function redirectToLogin() {
        //     window.location.href = 'login.php';
        // }
    </script>
</body>

</html>