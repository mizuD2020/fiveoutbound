<?php
/**
 * Services Functions
 * Get and manage service data
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Get all services
 */
function getAllServices() {
    global $conn;
    
    $sql = "SELECT id, slug, name, tag, description, benefits_heading FROM services ORDER BY id ASC";
    $result = executeQuery($sql);
    
    $services = fetchAll($result);
    
    // Get offerings and stats for each service
    foreach ($services as &$service) {
        $service['offerings'] = getServiceOfferings($service['id']);
        $service['stats'] = getServiceStats($service['id']);
    }
    
    return $services;
}

/**
 * Get single service by ID
 */
function getServiceById($id) {
    global $conn;
    
    $sql = "SELECT id, slug, name, tag, description, benefits_heading FROM services WHERE id = ?";
    $result = executeQuery($sql, [$id]);
    
    $service = fetchOne($result);
    
    if ($service) {
        $service['offerings'] = getServiceOfferings($service['id']);
        $service['stats'] = getServiceStats($service['id']);
    }
    
    return $service;
}

/**
 * Get service by slug
 */
function getServiceBySlug($slug) {
    global $conn;
    
    $sql = "SELECT id, slug, name, tag, description, benefits_heading FROM services WHERE slug = ?";
    $result = executeQuery($sql, [$slug]);
    
    $service = fetchOne($result);
    
    if ($service) {
        $service['offerings'] = getServiceOfferings($service['id']);
        $service['stats'] = getServiceStats($service['id']);
    }
    
    return $service;
}

/**
 * Get service offerings
 */
function getServiceOfferings($service_id) {
    global $conn;
    
    $sql = "SELECT id, title, description FROM service_offerings WHERE service_id = ? ORDER BY display_order ASC";
    $result = executeQuery($sql, [$service_id]);
    
    $offerings = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $offerings[] = [
                'title' => $row['title'],
                'desc' => $row['description']
            ];
        }
    }
    
    return $offerings;
}

/**
 * Get service stats
 */
function getServiceStats($service_id) {
    global $conn;
    
    $sql = "SELECT value, label FROM service_stats WHERE service_id = ? ORDER BY display_order ASC";
    $result = executeQuery($sql, [$service_id]);
    
    $stats = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
    }
    
    return $stats;
}

/**
 * Save new service
 */
function saveService($slug, $name, $tag, $description, $benefits_heading) {
    global $conn;
    
    $sql = "INSERT INTO services (slug, name, tag, description, benefits_heading) VALUES (?, ?, ?, ?, ?)";
    $result = executeUpdate($sql, [$slug, $name, $tag, $description, $benefits_heading]);
    
    if ($result) {
        return getLastInsertId();
    }
    
    return false;
}

/**
 * Update service
 */
function updateService($id, $slug, $name, $tag, $description, $benefits_heading) {
    global $conn;
    
    $sql = "UPDATE services SET slug = ?, name = ?, tag = ?, description = ?, benefits_heading = ? WHERE id = ?";
    return executeUpdate($sql, [$slug, $name, $tag, $description, $benefits_heading, $id]) > 0;
}

/**
 * Save service offering
 */
function saveServiceOffering($service_id, $title, $description, $display_order = 0) {
    global $conn;
    
    $sql = "INSERT INTO service_offerings (service_id, title, description, display_order) VALUES (?, ?, ?, ?)";
    return executeUpdate($sql, [$service_id, $title, $description, $display_order]) > 0;
}

/**
 * Delete service offering
 */
function deleteServiceOffering($offering_id) {
    global $conn;
    
    $sql = "DELETE FROM service_offerings WHERE id = ?";
    return executeUpdate($sql, [$offering_id]) > 0;
}

/**
 * Delete all service offerings
 */
function deleteAllServiceOfferings($service_id) {
    global $conn;
    
    $sql = "DELETE FROM service_offerings WHERE service_id = ?";
    return executeUpdate($sql, [$service_id]) > 0;
}

/**
 * Save service stat
 */
function saveServiceStat($service_id, $value, $label, $display_order = 0) {
    global $conn;
    
    $sql = "INSERT INTO service_stats (service_id, value, label, display_order) VALUES (?, ?, ?, ?)";
    return executeUpdate($sql, [$service_id, $value, $label, $display_order]) > 0;
}

/**
 * Delete all service stats
 */
function deleteAllServiceStats($service_id) {
    global $conn;
    
    $sql = "DELETE FROM service_stats WHERE service_id = ?";
    return executeUpdate($sql, [$service_id]) > 0;
}

/**
 * Delete service
 */
function deleteService($id) {
    global $conn;
    
    $sql = "DELETE FROM services WHERE id = ?";
    return executeUpdate($sql, [$id]) > 0;
}

?>
