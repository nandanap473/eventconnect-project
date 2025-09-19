<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        /* Ensure the body and html take up the full height of the page */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Karma;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Fullscreen Video Background */
        .video-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            position: relative;
            z-index: 1;
        }

        .navbar a {
            margin: 0 15px;
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1; /* This allows the container to grow and push the footer down */
            position: relative;
            z-index: 1;
        }

        .login-box {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
        }

        .login-box i {
            font-size: 50px;
            margin-bottom: 20px;
            color: #4CAF50;
        }

        .login-box label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-weight: bold;
        }

        .login-box input[type="text"],
        .login-box input[type="password"],
        .login-box select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .login-box button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
        }

        .login-box button:hover {
            background-color: #45a049;
        }

        /* Footer styling */
        .footer {
            text-align: center;
            padding: 20px;
            background-color: white;
            border-top: 1px solid #ddd;
            position: relative;
            z-index: 1;
            width: 100%;
            margin-top: auto;  /* Ensures the footer is pushed to the bottom */
        }

        /* Footer links styling */
        .footer a {
            text-decoration: none;
            color: #aaa;  /* Lighter color for subtle links */
            margin: 0 10px;
            font-size: 14px;  /* Smaller text size */
        }

        .footer a:hover {
            color: #888;  /* Slightly darker on hover */
        }

        .error {
            color: red;
            margin-top: 10px;
        }
    </style>

    <script>
        // Optional JavaScript validation before form submission
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('loginForm');
            form.addEventListener('submit', function (event) {
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;

                if (email === '' || password === '') {
                    event.preventDefault(); // Prevent form submission
                    showErrorMessage('All fields are required!');
                } else if (!email.includes('@')) {
                    event.preventDefault();
                    showErrorMessage('Please enter a valid email address!');
                }
            });

            function showErrorMessage(message) {
                const errorContainer = document.querySelector('.error');
                errorContainer.textContent = message;
            }
        });
    </script>
</head>
<body>

    <!-- Video Background -->
    <video class="video-bg" autoplay muted loop>
        <source src="http://localhost/eventconnect\Registration\photos\signvideo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="navbar">
        <a href="home2.html">HOME</a>
        <a href="aboutus.html">ABOUT US</a>
        <a href="log2.html">REGISTER</a>
    </div>

    <div class="container">
        <div class="login-box">
            <i class="fas fa-user-circle"></i>
            <form id="loginForm" action="http://localhost/eventconnect\Registration\signin1.php" method="POST">
                <label for="userType">Login as:</label>
                <select id="userType" name="userType" required>
                    <option value="customer">Customer</option>
                    <option value="planner">Event Planner</option>
                </select>

                <label for="email">Username (Email):</label>
                <input type="text" id="email" name="email" placeholder="Enter your email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>

                <button type="submit">Login</button>
                <div class="error">
                <?php if (isset($_GET['error'])): ?>
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    <?php endif; ?>
                </div>
            </form>
            <!-- Forgot Password Link -->
            <p><a href="forgot_password.html">Forgot Password?</a></p>
        </div>
    </div>

    <div class="footer">
        <p>EventConnect Copyright © 2024 All Rights Reserved</p>
        <p>
            <a href="#">Terms & Conditions</a> | 
            <a href="#">Privacy Policy</a>
        </p>
    </div>

</body>
</html>
