<?php
/**
 * Messages Functions
 * Get and manage contact form submissions
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Save contact form message
 */
function saveContactMessage($first_name, $last_name, $email, $phone, $service, $message) {
    global $conn;
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'success' => false,
            'message' => 'Invalid email address'
        ];
    }
    
    // Sanitize input
    $first_name = trim(htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8'));
    $last_name = trim(htmlspecialchars($last_name, ENT_QUOTES, 'UTF-8'));
    $email = trim(strtolower($email));
    $phone = trim(htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'));
    $service = trim(htmlspecialchars($service, ENT_QUOTES, 'UTF-8'));
    $message = trim(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
    
    // Check required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($service) || empty($message)) {
        return [
            'success' => false,
            'message' => 'Please fill in all required fields'
        ];
    }
    
    $sql = "INSERT INTO messages (first_name, last_name, email, phone, service, message, status) VALUES (?, ?, ?, ?, ?, ?, 'unread')";
    $result = executeUpdate($sql, [$first_name, $last_name, $email, $phone, $service, $message]);
    
    if ($result) {
        $message_id = getLastInsertId();
        
        // Send notification email (optional)
        $to = 'info@fiveoutbound.com';
        $subject = "New Contact Form Submission from {$first_name} {$last_name}";
        $body = "
        <h2>New Contact Form Submission</h2>
        <p><strong>Name:</strong> {$first_name} {$last_name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> {$phone}</p>
        <p><strong>Service Interested In:</strong> {$service}</p>
        <p><strong>Message:</strong></p>
        <p>" . nl2br($message) . "</p>
        <p><a href='http://yoursite.com/admin/messages.php?id={$message_id}'>View Message</a></p>
        ";
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        
        // mail($to, $subject, $body, $headers); // Uncomment to enable email
        
        return [
            'success' => true,
            'message' => 'Thank you for contacting us! We will get back to you within 24 hours.',
            'message_id' => $message_id
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Failed to save message. Please try again.'
    ];
}

/**
 * Get all messages
 */
function getAllMessages($limit = 50, $offset = 0) {
    global $conn;
    
    $sql = "SELECT id, first_name, last_name, email, phone, service, message, status, created_at FROM messages ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $result = executeQuery($sql, [$limit, $offset]);
    
    return fetchAll($result);
}

/**
 * Get message by ID
 */
function getMessageById($id) {
    global $conn;
    
    $sql = "SELECT * FROM messages WHERE id = ?";
    $result = executeQuery($sql, [$id]);
    
    return fetchOne($result);
}

/**
 * Get unread messages
 */
function getUnreadMessages() {
    global $conn;
    
    $sql = "SELECT id, first_name, last_name, email, service, created_at FROM messages WHERE status = 'unread' ORDER BY created_at DESC";
    $result = executeQuery($sql);
    
    return fetchAll($result);
}

/**
 * Mark message as read
 */
function markMessageAsRead($id) {
    global $conn;
    
    $sql = "UPDATE messages SET status = 'read' WHERE id = ?";
    return executeUpdate($sql, [$id]) > 0;
}

/**
 * Update message status
 */
function updateMessageStatus($id, $status) {
    global $conn;
    
    $valid_statuses = ['unread', 'read', 'replied'];
    
    if (!in_array($status, $valid_statuses)) {
        return false;
    }
    
    $sql = "UPDATE messages SET status = ? WHERE id = ?";
    return executeUpdate($sql, [$status, $id]) > 0;
}

/**
 * Save message response
 */
function saveMessageResponse($id, $response) {
    global $conn;
    
    $response = trim(htmlspecialchars($response, ENT_QUOTES, 'UTF-8'));
    
    if (empty($response)) {
        return false;
    }
    
    $sql = "UPDATE messages SET response = ?, status = 'replied', responded_at = NOW() WHERE id = ?";
    return executeUpdate($sql, [$response, $id]) > 0;
}

/**
 * Delete message
 */
function deleteMessage($id) {
    global $conn;
    
    $sql = "DELETE FROM messages WHERE id = ?";
    return executeUpdate($sql, [$id]) > 0;
}

/**
 * Get message count
 */
function getMessageCount() {
    global $conn;
    
    $sql = "SELECT COUNT(*) as count FROM messages";
    $result = executeQuery($sql);
    $row = fetchOne($result);
    
    return $row['count'];
}

/**
 * Get unread message count
 */
function getUnreadMessageCount() {
    global $conn;
    
    $sql = "SELECT COUNT(*) as count FROM messages WHERE status = 'unread'";
    $result = executeQuery($sql);
    $row = fetchOne($result);
    
    return $row['count'];
}

?>
