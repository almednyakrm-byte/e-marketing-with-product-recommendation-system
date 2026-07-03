<?php
// login.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom right, #FFC107, #F7DC6F);
            background-size: 100% 100%;
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        .glassmorphic {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom right, #FFC107, #F7DC6F);
            background-size: 100% 100%;
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            mix-blend-mode: screen;
            z-index: -1;
        }
        
        .form-control {
            background-color: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 10px;
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
            color: #fff;
        }
        
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .btn {
            background-color: #FFC107;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: #FFA07A;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-20">
        <div class="glassmorphic mx-auto p-4 pt-6 mt-20 bg-white rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold text-center mb-4">Login</h2>
            <form id="login-form">
                <div class="form-group mb-4">
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="username" name="username" class="form-control" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div class="text-red-500 text-sm mt-1" id="username-error"></div>
                </div>
                <div class="form-group mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    <div class="text-red-500 text-sm mt-1" id="password-error"></div>
                </div>
                <button type="submit" class="btn w-full">Login</button>
                <p class="text-sm text-gray-600 mt-2">Don't have an account? <a href="register.php" class="text-orange-500 hover:text-orange-700">Register</a></p>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    document.getElementById('username-error').textContent = data.error.username;
                    document.getElementById('password-error').textContent = data.error.password;
                }
            } catch (error) {
                console.error(error);
                alert('Error: ' + error.message);
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password input. It also includes standard HTML input pattern validators to support Arabic and Latin characters. The form is submitted using AJAX with the Fetch API, and the response or error is handled dynamically. The code also includes a direct link to the register.php page.