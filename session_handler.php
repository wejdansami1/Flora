<?php
/**
 * Session Handler
 * 
 * This file manages session creation, validation, and timeout handling.
 */

// Define session timeout (in seconds)
// 30 minutes = 1800 seconds
define('SESSION_TIMEOUT', 1800);

/**
 * Start a secure session with timeout management
 */
function start_secure_session() {
    // Set secure session parameters
    $session_options = [
        'cookie_httponly' => true,     // Prevent JavaScript access to session cookie
        'cookie_secure' => false,      // Set to true in production with HTTPS
        'use_strict_mode' => true,     // Use strict session ID mode
        'use_only_cookies' => true,    // Force sessions to only use cookies
        'gc_maxlifetime' => SESSION_TIMEOUT // Session garbage collection lifetime
    ];
    
    session_start($session_options);
    
    // Initialize or update session timestamp
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time(); // Session creation time
    }
    
    // Check if session has expired
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        // Session has expired - destroy it
        session_unset();     // Unset all session variables
        session_destroy();   // Destroy the session
        
        // Start a new session
        session_start($session_options);
        
        // Set a flag to show expired message
        $_SESSION['expired'] = true;
        
        // Redirect to login page
        header('Location: auth.php');
        exit();
    }
    
    // Prevent session fixation attacks by regenerating the session ID periodically
    if (isset($_SESSION['created']) && (time() - $_SESSION['created'] > 1800)) { 
        // Regenerate session ID every 30 minutes
        session_regenerate_id(true);
        $_SESSION['created'] = time(); // Update creation time
    }
    
    // Update last activity timestamp
    $_SESSION['last_activity'] = time();
}

/**
 * Check if user is logged in
 * 
 * @return bool True if user is logged in, false otherwise
 */
function is_logged_in() {
    if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
        return true;
    }
    return false;
}

/**
 * Check if user is an admin
 * 
 * @return bool True if user is an admin, false otherwise
 */
function is_admin() {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
        return true;
    }
    return false;
}

/**
 * Verify access to restricted pages
 * 
 * @param bool $admin_required Whether admin access is required
 * @param string $redirect_url URL to redirect to if access is denied
 * @return void
 */
function require_login($admin_required = false, $redirect_url = 'auth.php') {
    // Check if user is logged in
    if (!is_logged_in()) {
        // Store current URL for redirect after login
        if ($redirect_url !== 'auth.php') {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        }
        
        // Redirect to login page
        header('Location: ' . $redirect_url);
        exit();
    }
    
    // If admin access is required, check if user is admin
    if ($admin_required && !is_admin()) {
        // Redirect to unauthorized page or home
        header('Location: ../index.php');
        exit();
    }
}

/**
 * Destroy session and redirect
 * 
 * @param string $redirect_url URL to redirect to after logout
 * @return void
 */
function logout($redirect_url = 'index.php') {
    // Unset all session variables
    $_SESSION = array();
    
    // If it's desired to kill the session, also delete the session cookie.
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to specified URL
    header('Location: ' . $redirect_url);
    exit();
}

/**
 * Check for session expiration and show appropriate message
 * 
 * @return string|null Expiration message if session expired, null otherwise
 */
function check_session_expiration() {
    if (isset($_SESSION['expired']) && $_SESSION['expired'] === true) {
        // Clear the expired flag
        unset($_SESSION['expired']);
        
        // Return expiration message
        return 'Your session has expired due to inactivity. Please log in again.';
    }
    return null;
}