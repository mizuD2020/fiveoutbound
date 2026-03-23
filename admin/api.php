<?php
/**
 * Admin API Endpoint (Database Version)
 * Handles requests for contact forms, messages, and other admin operations
 */

header('Content-Type: application/json');

// Allow CORS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    exit(0);
}

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/save_message.php';
require_once __DIR__ . '/../functions/get_services.php';
require_once __DIR__ . '/../functions/get_team.php';
require_once __DIR__ . '/../functions/get_settings.php';

// Get action from query string
$action = trim($_GET['action'] ?? '');

try {
    switch ($action) {
        // Messages
        case 'submit_contact':
            handleContactSubmission();
            break;
            
        case 'get_messages':
            getMessages();
            break;
            
        case 'get_message':
            getMessageData();
            break;
            
        case 'mark_read':
            markAsRead();
            break;
            
        case 'delete_message':
            deleteMsg();
            break;
            
        // Services
        case 'get_services':
            getServicesData();
            break;
            
        case 'update_service':
            updateServiceData();
            break;
            
        case 'add_service':
            addServiceData();
            break;
            
        case 'delete_service':
            deleteServiceData();
            break;
            
        // Team
        case 'get_team':
            getTeamData();
            break;
            
        case 'add_team_member':
            addTeamMemberData();
            break;
            
        case 'update_team_member':
            updateTeamMemberData();
            break;
            
        case 'delete_team_member':
            deleteTeamMemberData();
            break;
            
        // Settings
        case 'get_settings':
            getSettingsData();
            break;
            
        case 'update_settings':
            updateSettingsData();
            break;
            
        case 'change_password':
            changePasswordData();
            break;
            
        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Invalid action'
            ]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred: ' . $e->getMessage()
    ]);
}

/**
 * Handle contact form submission
 */
function handleContactSubmission() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        $input = $_POST;
    }
    
    if (!$input) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid input'
        ]);
        return;
    }
    
    $first_name = $input['firstName'] ?? '';
    $last_name = $input['lastName'] ?? '';
    $email = $input['email'] ?? '';
    $phone = $input['phone'] ?? '';
    $service = $input['service'] ?? '';
    $message = $input['message'] ?? '';
    
    $result = saveContactMessage($first_name, $last_name, $email, $phone, $service, $message);
    
    http_response_code($result['success'] ? 200 : 400);
    echo json_encode($result);
}

/**
 * Get all messages
 */
function getMessages() {
    $limit = intval($_GET['limit'] ?? 50);
    $offset = intval($_GET['offset'] ?? 0);
    
    $messages = getAllMessages($limit, $offset);
    $count = getMessageCount();
    
    echo json_encode([
        'success' => true,
        'messages' => $messages,
        'total' => $count
    ]);
}

/**
 * Get message data
 */
function getMessageData() {
    $id = intval($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid message ID'
        ]);
        return;
    }
    
    $message = getMessageById($id);
    
    if (!$message) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Message not found'
        ]);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $message
    ]);
}

/**
 * Mark message as read
 */
function markAsRead() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($input['id'] ?? 0);
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid message ID'
        ]);
        return;
    }
    
    if (markMessageAsRead($id)) {
        echo json_encode([
            'success' => true,
            'message' => 'Message marked as read'
        ]);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to mark as read'
        ]);
    }
}

/**
 * Delete message
 */
function deleteMsg() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($input['id'] ?? 0);
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid message ID'
        ]);
        return;
    }
    
    if (deleteMessage($id)) {
        echo json_encode([
            'success' => true,
            'message' => 'Message deleted successfully'
        ]);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to delete message'
        ]);
    }
}

/**
 * Get services
 */
function getServicesData() {
    $services = getAllServices();
    
    echo json_encode([
        'success' => true,
        'services' => $services
    ]);
}

/**
 * Get team
 */
function getTeamData() {
    $team = getAllTeamMembers();
    
    echo json_encode([
        'success' => true,
        'team' => $team
    ]);
}

/**
 * Get settings
 */
function getSettingsData() {
    $settings = getSettings();
    
    if (!$settings) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Settings not found'
        ]);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'settings' => $settings
    ]);
}

/**
 * Add team member
 */
function addTeamMemberData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        return;
    }
    
    $name = trim($input['name'] ?? '');
    $role = trim($input['role'] ?? '');
    
    if (empty($name) || empty($role)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Name and role are required']);
        return;
    }
    
    $id = saveTeamMember(
        $name,
        $role,
        trim($input['credentials'] ?? ''),
        trim($input['icon'] ?? '👤'),
        trim($input['bio1'] ?? ''),
        trim($input['bio2'] ?? ''),
        trim($input['bio3'] ?? ''),
        $input['expertise'] ?? []
    );
    
    if ($id) {
        echo json_encode([
            'success' => true,
            'message' => 'Team member added',
            'id' => $id
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Failed to add team member']);
    }
}

/**
 * Update team member
 */
function updateTeamMemberData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        return;
    }
    
    $id = intval($input['id'] ?? 0);
    $name = trim($input['name'] ?? '');
    $role = trim($input['role'] ?? '');
    
    if ($id <= 0 || empty($name) || empty($role)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid id, name, or role']);
        return;
    }
    
    if (updateTeamMember(
        $id,
        $name,
        $role,
        trim($input['credentials'] ?? ''),
        trim($input['icon'] ?? '👤'),
        trim($input['bio1'] ?? ''),
        trim($input['bio2'] ?? ''),
        trim($input['bio3'] ?? ''),
        $input['expertise'] ?? []
    )) {
        echo json_encode(['success' => true, 'message' => 'Team member updated']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Failed to update team member']);
    }
}

/**
 * Delete team member
 */
function deleteTeamMemberData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($input['id'] ?? 0);
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid team member ID']);
        return;
    }
    
    if (deleteTeamMember($id)) {
        echo json_encode(['success' => true, 'message' => 'Team member deleted']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Failed to delete team member']);
    }
}

/**
 * Update service
 */
function updateServiceData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        return;
    }
    
    $id = intval($input['id'] ?? 0);
    $name = trim($input['name'] ?? '');
    
    if ($id <= 0 || empty($name)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid id or name']);
        return;
    }
    
    // Generate slug from name
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
    
    // Update service
    if (!updateService(
        $id,
        $slug,
        $name,
        trim($input['tag'] ?? ''),
        trim($input['description'] ?? ''),
        trim($input['benefits_heading'] ?? '')
    )) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Failed to update service']);
        return;
    }
    
    // Update offerings
    deleteAllServiceOfferings($id);
    if (isset($input['offerings']) && is_array($input['offerings'])) {
        foreach ($input['offerings'] as $idx => $offering) {
            $title = trim($offering['title'] ?? '');
            if (!empty($title)) {
                saveServiceOffering($id, $title, trim($offering['desc'] ?? ''), $idx);
            }
        }
    }
    
    // Update stats
    deleteAllServiceStats($id);
    if (isset($input['stats']) && is_array($input['stats'])) {
        foreach ($input['stats'] as $idx => $stat) {
            $value = trim($stat['value'] ?? '');
            if (!empty($value)) {
                saveServiceStat($id, $value, trim($stat['label'] ?? ''), $idx);
            }
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Service updated']);
}

/**
 * Add service
 */
function addServiceData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        return;
    }
    
    $name = trim($input['name'] ?? '');
    
    if (empty($name)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Service name is required']);
        return;
    }
    
    // Generate slug from name
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
    
    // Save service
    $service_id = saveService(
        $slug,
        $name,
        trim($input['tag'] ?? ''),
        trim($input['description'] ?? ''),
        trim($input['benefits_heading'] ?? '')
    );
    
    if (!$service_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Failed to create service']);
        return;
    }
    
    // Save offerings
    if (isset($input['offerings']) && is_array($input['offerings'])) {
        foreach ($input['offerings'] as $idx => $offering) {
            $title = trim($offering['title'] ?? '');
            if (!empty($title)) {
                saveServiceOffering($service_id, $title, trim($offering['desc'] ?? ''), $idx);
            }
        }
    }
    
    // Save stats
    if (isset($input['stats']) && is_array($input['stats'])) {
        foreach ($input['stats'] as $idx => $stat) {
            $value = trim($stat['value'] ?? '');
            if (!empty($value)) {
                saveServiceStat($service_id, $value, trim($stat['label'] ?? ''), $idx);
            }
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Service created',
        'id' => $service_id
    ]);
}

/**
 * Delete service
 */
function deleteServiceData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($input['id'] ?? 0);
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid service ID']);
        return;
    }
    
    // Delete related offerings and stats (foreign key cascades should handle this)
    deleteAllServiceOfferings($id);
    deleteAllServiceStats($id);
    
    if (deleteService($id)) {
        echo json_encode(['success' => true, 'message' => 'Service deleted']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Failed to delete service']);
    }
}

/**
 * Update settings
 */
function updateSettingsData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        return;
    }
    
    // Sanitize input
    $sanitized = [];
    $allowed_keys = ['company_name', 'tagline', 'about_short', 'founded_year', 'address1', 'address2', 
                     'email_primary', 'email_support', 'phone_primary', 'phone_secondary', 'business_hours',
                     'stat_clients', 'stat_years', 'stat_team', 'stat_satisfaction'];
    
    foreach ($allowed_keys as $key) {
        if (isset($input[$key])) {
            $sanitized[$key] = trim($input[$key]);
        }
    }
    
    if (empty($sanitized)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'No valid settings provided']);
        return;
    }
    
    if (updateSettings($sanitized)) {
        echo json_encode(['success' => true, 'message' => 'Settings updated']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Failed to update settings']);
    }
}

/**
 * Change password
 */
function changePasswordData() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        return;
    }
    
    $current_password = $input['current_password'] ?? '';
    $new_password = $input['new_password'] ?? '';
    
    if (empty($current_password) || empty($new_password) || strlen($new_password) < 8) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid password or length too short']);
        return;
    }
    
    // Import config to access validateLogin
    require_once __DIR__ . '/config.php';
    
    // Validate current password
    if (!validateLogin(ADMIN_USERNAME, $current_password)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Current password is incorrect']);
        return;
    }
    
    // Update password in config (for production, use a database)
    $config_file = __DIR__ . '/config.php';
    $config_content = file_get_contents($config_file);
    
    // Replace old password with new one - simple approach
    // NOTE: For production, use proper password hashing and database storage
    $new_config = preg_replace(
        "/define\('ADMIN_PASSWORD',\s*'[^']*'\);/",
        "define('ADMIN_PASSWORD', '" . addslashes($new_password) . "');",
        $config_content
    );
    
    if (file_put_contents($config_file, $new_config) !== false) {
        echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to save new password']);
    }
}
