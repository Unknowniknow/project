<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .show-password {
            text-align: right;
            margin-top: 10px;
            margin-bottom: 15px; /* adds space between checkbox and login button */
            font-size: 14px;
        }

        .show-password input[type="checkbox"] {
            margin-right: 5px;
        }

        .login-form input[type="text"],
        .login-form input[type="password"] {
            margin-bottom: 10px;
        }
    </style>
</head>
<body class="login-body">

    <div class="login-container">
        <h2>Admin Login</h2>

        <!-- Display error message if present -->
        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <form action="php/login.php" method="POST" class="login-form">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" id="password" placeholder="Password" required>

            <!-- Show Password aligned and spaced -->
            <div class="show-password">
                <label>
                    <input type="checkbox" id="togglePassword">
                    Show Password
                </label>
            </div>

            <input type="hidden" name="role" value="admin">
            <button type="submit" class="btn">Login</button>
        </form>

        <a href="index.html" class="back-link">← Back to Role Selection</a>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('change', function () {
            passwordInput.type = this.checked ? 'text' : 'password';
        });
    </script>

</body>
</html>
