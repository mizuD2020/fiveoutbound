<?php
/**
 * Check Admin Status for Frontend Editing
 */

session_start();

/**
 * Check if user is logged in as admin
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true;
}

/**
 * Get admin status as JSON (for AJAX calls)
 */
function getAdminStatus() {
    return json_encode([
        'isAdmin' => isAdminLoggedIn()
    ]);
}

?>
