<?php
/**
 * Database Connection Configuration
 * FiveOutBound Project
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'fiveoutbound');
define('DB_PORT', 3306);

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    error_log('Database Connection Error: ' . $conn->connect_error);
    die('Database connection failed. Please try again later.');
}

// Set charset to UTF-8
$conn->set_charset("UTF8MB4");

// Enable error reporting in development (disable in production)
$conn->report_mode = MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT;

// Helper function to fetch all results as associative array
function fetchAll($result) {
    $data = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

// Helper function to fetch single row
function fetchOne($result) {
    return $result ? $result->fetch_assoc() : null;
}

// Helper function to get last insert ID
function getLastInsertId() {
    global $conn;
    return $conn->insert_id;
}

// Helper function to execute query safely
function executeQuery($sql, $params = []) {
    global $conn;
    
    if (!empty($params)) {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log('Prepare Error: ' . $conn->error . ' | SQL: ' . $sql);
            return false;
        }
        
        // Bind parameters
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        
        $stmt->bind_param($types, ...$params);
        
        if (!$stmt->execute()) {
            error_log('Execute Error: ' . $stmt->error . ' | SQL: ' . $sql);
            return false;
        }
        
        return $stmt->get_result();
    } else {
        $result = $conn->query($sql);
        if (!$result && $conn->errno) {
            error_log('Query Error: ' . $conn->error . ' | SQL: ' . $sql);
            return false;
        }
        return $result;
    }
}

// Helper function to execute insert/update/delete
function executeUpdate($sql, $params = []) {
    global $conn;
    
    if (!empty($params)) {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log('Prepare Error: ' . $conn->error . ' | SQL: ' . $sql);
            return false;
        }
        
        // Bind parameters
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        
        $stmt->bind_param($types, ...$params);
        
        if (!$stmt->execute()) {
            error_log('Execute Error: ' . $stmt->error . ' | SQL: ' . $sql);
            return false;
        }
        
        return $stmt->affected_rows;
    } else {
        if (!$conn->query($sql)) {
            error_log('Query Error: ' . $conn->error . ' | SQL: ' . $sql);
            return false;
        }
        return $conn->affected_rows;
    }
}

?>
