<?php
// Include database connection
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
start_session_if_not_started();

// Buffer the output
ob_start();

// Initialize variables
$error = '';
$success = '';
$step = isset($_GET['step']) ? $_GET['step'] : '1';
$email = isset($_POST['email']) ? sanitize($conn, $_POST['email']) : '';
$code = isset($_POST['code']) ? sanitize($conn, $_POST['code']) : '';

// First, make sure the reset_codes table exists
$conn->query("CREATE TABLE IF NOT EXISTS reset_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Handle Step 1: Request reset code
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_code'])) {
    $email = sanitize($conn, $_POST['email']);
    
    if (empty($email)) {
        $error = 'Please enter your email address.';
    } else {
        // Check if email exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // Delete any existing codes for this email
            $delete_sql = "DELETE FROM reset_codes WHERE email = ?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("s", $email);
            $delete_stmt->execute();
            
            // Generate a random 6-digit code
            $reset_code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // Store the code
            $insert_sql = "INSERT INTO reset_codes (email, code) VALUES (?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ss", $email, $reset_code);
            
            if ($insert_stmt->execute()) {
                // In a real application, this code would be emailed to the user
                $success = "A password reset code has been generated. In a real application, this would be emailed to you.<br><br>
                           <div class='alert alert-info'>
                               <strong>Your Reset Code:</strong> $reset_code
                           </div>
                           <form method='post' action='reset.php?step=2'>
                               <input type='hidden' name='email' value='$email'>
                               <div class='d-grid'>
                                   <button type='submit' class='btn btn-success mt-3'>Continue to Password Reset</button>
                               </div>
                           </form>";
                $step = '1.5'; // Show success message but no form
            } else {
                $error = 'An error occurred. Please try again.';
            }
        } else {
            // Don't reveal that the email doesn't exist for security reasons
            $success = "If an account with that email exists, a password reset code has been sent to it.";
            $step = '1.5'; // Show success message but no form
        }
    }
}

// Handle Step 2: Verify code and show password reset form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_code'])) {
    $email = sanitize($conn, $_POST['email']);
    $code = sanitize($conn, $_POST['code']);
    
    if (empty($email) || empty($code)) {
        $error = 'Please enter both email and verification code.';
        $step = '2'; // Stay on step 2
    } else {
        // Verify the code
        $check_sql = "SELECT id FROM reset_codes WHERE email = ? AND code = ? AND created_at > NOW() - INTERVAL 1 HOUR";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $email, $code);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // Code is valid, show password reset form
            $step = '3';
        } else {
            $error = 'Invalid or expired verification code. Please try again.';
            $step = '2'; // Stay on step 2
        }
    }
}

// Handle Step 3: Reset password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $email = sanitize($conn, $_POST['email']);
    $code = sanitize($conn, $_POST['code']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($password) || empty($confirm_password)) {
        $error = 'Please enter both password fields.';
        $step = '3'; // Stay on step 3
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
        $step = '3'; // Stay on step 3
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
        $step = '3'; // Stay on step 3
    } else {
        // Verify the code again
        $check_sql = "SELECT id FROM reset_codes WHERE email = ? AND code = ? AND created_at > NOW() - INTERVAL 1 HOUR";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $email, $code);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // Code is valid, update password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET password = ? WHERE email = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ss", $hashed_password, $email);
            
            if ($update_stmt->execute()) {
                // Delete the used code
                $delete_sql = "DELETE FROM reset_codes WHERE email = ?";
                $delete_stmt = $conn->prepare($delete_sql);
                $delete_stmt->bind_param("s", $email);
                $delete_stmt->execute();
                
                $success = 'Your password has been successfully reset. You can now <a href="auth.php">log in</a> with your new password.';
                $step = '4'; // Show success message
            } else {
                $error = 'An error occurred while resetting your password. Please try again.';
                $step = '3'; // Stay on step 3
            }
        } else {
            $error = 'Invalid or expired verification code. Please try again.';
            $step = '2'; // Go back to step 2
        }
    }
}

// Set page title
$page_title = 'Password Reset';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Flora</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: var(--light-color);
        }
        main {
            flex: 1;
        }
        .auth-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-logo img {
            max-width: 150px;
        }
        .auth-footer {
            text-align: center;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="images/Logo.jpg" alt="Flora Logo" height="60">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main>
        <div class="container">
            <div class="auth-container shadow rounded bg-white">
                <div class="auth-logo">
                    <a href="index.php">
                        <img src="images/Logo.jpg" alt="Flora Logo">
                    </a>
                </div>
                
                <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if ($step == '1'): ?>
                <!-- Step 1: Request Reset Code -->
                <h4 class="mb-4">Forgot Your Password?</h4>
                <p class="text-muted mb-4">Enter your email address below to receive a password reset code.</p>
                
                <form method="POST" class="needs-validation" novalidate>
                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">
                                Please enter your email address.
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="request_code" class="btn btn-success">Send Reset Code</button>
                    </div>
                </form>
                <?php endif; ?>
                
                <?php if ($step == '2'): ?>
                <!-- Step 2: Enter Reset Code -->
                <h4 class="mb-4">Enter Reset Code</h4>
                <p class="text-muted mb-4">Please enter the code that was sent to your email address.</p>
                
                <form method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                    
                    <div class="mb-4">
                        <label for="code" class="form-label">Reset Code</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="text" class="form-control" id="code" name="code" required>
                            <div class="invalid-feedback">
                                Please enter the reset code.
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="verify_code" class="btn btn-success">Verify Code</button>
                    </div>
                </form>
                <?php endif; ?>
                
                <?php if ($step == '3'): ?>
                <!-- Step 3: Reset Password -->
                <h4 class="mb-4">Reset Your Password</h4>
                <p class="text-muted mb-4">Please enter your new password below.</p>
                
                <form method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                    <input type="hidden" name="code" value="<?php echo htmlspecialchars($code); ?>">
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                            <div class="invalid-feedback">
                                Password must be at least 6 characters long.
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <div class="invalid-feedback">
                                Please confirm your new password.
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="reset_password" class="btn btn-success">Reset Password</button>
                    </div>
                </form>
                <?php endif; ?>
                
                <div class="auth-footer">
                    <a href="auth.php" class="text-decoration-none text-muted">
                        <i class="fas fa-arrow-left me-1"></i> Back to Sign In
                    </a>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Flora. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form validation
        (function() {
            'use strict';
            
            // Fetch all the forms we want to apply custom validation styles to
            const forms = document.querySelectorAll('.needs-validation');
            
            // Loop over them and prevent submission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    
                    // Check if passwords match in reset form
                    if (form.querySelector('#password') && form.querySelector('#confirm_password')) {
                        const password = form.querySelector('#password').value;
                        const confirm = form.querySelector('#confirm_password').value;
                        
                        if (password !== confirm) {
                            form.querySelector('#confirm_password').setCustomValidity('Passwords do not match');
                            event.preventDefault();
                            event.stopPropagation();
                        } else {
                            form.querySelector('#confirm_password').setCustomValidity('');
                        }
                    }
                    
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>