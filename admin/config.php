<?php
/**
 * Admin Configuration
 * Session management and security settings
 */

session_start();

// Default admin credentials (CHANGE THESE!)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'password123');

// Session timeout (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Check if session exists and is still valid
if (isset($_SESSION['admin_login'])) {
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        // Session expired
        session_destroy();
        header('Location: login.php?expired=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
} else if (isset($_COOKIE['PHPSESSID'])) {
    // No session data but cookie exists - clear it
    setcookie('PHPSESSID', '', time() - 3600, '/');
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true;
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/**
 * Logout user
 */
function logout() {
    session_destroy();
    header('Location: login.php?logged_out=1');
    exit;
}

/**
 * Validate login credentials
 */
function validateLogin($username, $password) {
    return $username === ADMIN_USERNAME && $password === ADMIN_PASSWORD;
}

/**
 * Set login session
 */
function setLoginSession() {
    $_SESSION['admin_login'] = true;
    $_SESSION['last_activity'] = time();
    $_SESSION['login_time'] = time();
}

?>
