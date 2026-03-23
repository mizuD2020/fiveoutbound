<?php
/**
 * Settings Functions
 * Get and manage settings data
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Get all settings
 */
function getSettings() {
    global $conn;
    
    $sql = "SELECT * FROM settings LIMIT 1";
    $result = executeQuery($sql);
    
    return fetchOne($result);
}

/**
 * Get specific setting
 */
function getSetting($key) {
    global $conn;
    
    $settings = getSettings();
    
    if ($settings && isset($settings[$key])) {
        return $settings[$key];
    }
    
    return null;
}

/**
 * Update settings
 */
function updateSettings($data) {
    global $conn;
    
    // Check if settings exist
    $existing = getSettings();
    
    if (!$existing) {
        // Insert new settings
        $columns = [];
        $values = [];
        $placeholders = [];
        
        foreach ($data as $key => $value) {
            $columns[] = $key;
            $values[] = $value;
            $placeholders[] = '?';
        }
        
        $sql = "INSERT INTO settings (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        return executeUpdate($sql, $values) > 0;
    } else {
        // Update existing settings
        $updates = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $updates[] = "$key = ?";
            $values[] = $value;
        }
        
        $values[] = $existing['id']; // Add ID for WHERE clause
        
        $sql = "UPDATE settings SET " . implode(', ', $updates) . " WHERE id = ?";
        return executeUpdate($sql, $values) > 0;
    }
}

?>
