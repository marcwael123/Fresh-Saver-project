<?php
session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'login';

// Clear the session variables after grabbing them so errors don't stick around forever
session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Saver</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            
            <div class="logo">
                <img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Fresh Saver Logo" class="custom-logo">    
            </div>

            <div class="form-box">
                <form id="login-form" action="authentication_page.php" method="post" class="auth-form <?= isActiveForm('login', $activeForm) ?>">
                    <h2>Welcome Back</h2>
                    <?= showError($errors['login']) ?>
                    <p class="subtitle">Log in to rescue food and save money.</p>
                    
                    <div class="input-group">
                        <label for="login-email">Email</label>
                        <input type="email" id="login-email" name="email" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-primary btn-full">Log In</button>
                    
                    <p class="switch-form">Don't have an account? <a href="#" onclick="event.preventDefault(); toggleForm('register')">Register here</a></p>
                </form>
            </div>
            
            <div class="form-box">
                <form id="register-form" action="authentication_page.php" method="post" class="auth-form <?= isActiveForm('register', $activeForm) ?>">
                    <h2>Create Account</h2>
                    <p class="subtitle">Join the movement to end food waste.</p>
                    <?= showError($errors['register']) ?>
                    
                    <div class="input-group">
                        <label for="reg-name">Full Name</label>
                        <input type="text" id="reg-name" name="name" placeholder="Enter your name" required>
                    </div>

                    <div class="input-group">
                        <label for="reg-email">Email</label>
                        <input type="email" id="reg-email" name="email" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="reg-password">Password</label>
                        <input type="password" id="reg-password" name="password" placeholder="Create a password" required>
                    </div>

                    <div class="input-group">
                        <label for="reg-role">I am a...</label>
                        <select id="reg-role" name="role" required>
                            <option value="shopper">Shopper (Looking for deals)</option>
                            <option value="vendor">Vendor (Supermarket/Store)</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="register" class="btn btn-primary btn-full">Create Account</button>
                    
                    <p class="switch-form">Already have an account? <a href="#" onclick="event.preventDefault(); toggleForm('login')">Log in</a></p>
                </form>
            </div>
            
        </div>
    </div>

    <script src="auth-script.js"></script>
</body>
</html>