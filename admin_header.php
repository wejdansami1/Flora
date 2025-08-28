<?php
// Start session
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: index.php');
    exit();
}

// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Get current admin info
$admin_id = $_SESSION['user_id'];
$admin_username = $_SESSION['username'];

// Get current page for navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Buffer the output
ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flora Admin - Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Admin Layout -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-dark admin-sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <a href="../index.php" target="_blank">
                            <img src="../images/Logo.jpg" alt="Flora Logo" height="50">
                        </a>
                    </div>
                    
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-white">
                        <span>Management</span>
                    </h6>
                    
                    <ul class="nav flex-column admin-menu">
                        <li class="admin-menu-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                            <a href="dashboard.php" class="admin-menu-link">
                                <span class="admin-menu-icon"><i class="fas fa-tachometer-alt"></i></span>
                                Dashboard
                            </a>
                        </li>
                        <li class="admin-menu-item <?php echo ($current_page == 'manage_products.php') ? 'active' : ''; ?>">
                            <a href="manage_products.php" class="admin-menu-link">
                                <span class="admin-menu-icon"><i class="fas fa-leaf"></i></span>
                                Products
                            </a>
                        </li>
                    </ul>
                    
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-white">
                        <span>Account</span>
                    </h6>
                    
                    <ul class="nav flex-column admin-menu">
                        <li class="admin-menu-item">
                            <a href="../profile.php" target="_blank" class="admin-menu-link">
                                <span class="admin-menu-icon"><i class="fas fa-user"></i></span>
                                My Profile
                            </a>
                        </li>
                        <li class="admin-menu-item">
                            <a href="../index.php" target="_blank" class="admin-menu-link">
                                <span class="admin-menu-icon"><i class="fas fa-store"></i></span>
                                View Store
                            </a>
                        </li>
                        <li class="admin-menu-item">
                            <a href="logout.php" class="admin-menu-link">
                                <span class="admin-menu-icon"><i class="fas fa-sign-out-alt"></i></span>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <!-- Mobile sidebar toggle -->
                        <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target=".admin-sidebar">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        
                        <span class="navbar-text d-none d-md-block">
                            <i class="fas fa-user-shield me-2"></i> Welcome, <?php echo $admin_username; ?>
                        </span>
                        
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="../index.php" target="_blank" data-bs-toggle="tooltip" title="View Website">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php" data-bs-toggle="tooltip" title="Logout">
                                    <i class="fas fa-sign-out-alt"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
                
                <!-- Flash messages -->
                <?php
                $flash_message = getFlashMessage();
                if ($flash_message): 
                ?>
                <div class="alert alert-<?php echo $flash_message['type']; ?> alert-dismissible fade show mt-3" role="alert">
                    <?php echo $flash_message['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>