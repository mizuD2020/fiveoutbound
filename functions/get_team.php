<?php
/**
 * Team Functions
 * Get and manage team data
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Get all team members
 */
function getAllTeamMembers() {
    global $conn;
    
    $sql = "SELECT id, name, role, credentials, icon, bio1, bio2, bio3 FROM team ORDER BY id ASC";
    $result = executeQuery($sql);
    
    $team = fetchAll($result);
    
    // Get expertise for each member
    foreach ($team as &$member) {
        $member['expertise'] = getTeamMemberExpertise($member['id']);
    }
    
    return $team;
}

/**
 * Get single team member by ID
 */
function getTeamMemberById($id) {
    global $conn;
    
    $sql = "SELECT id, name, role, credentials, icon, bio1, bio2, bio3 FROM team WHERE id = ?";
    $result = executeQuery($sql, [$id]);
    
    $member = fetchOne($result);
    
    if ($member) {
        $member['expertise'] = getTeamMemberExpertise($member['id']);
    }
    
    return $member;
}

/**
 * Get team member expertise areas
 */
function getTeamMemberExpertise($team_id) {
    global $conn;
    
    $sql = "SELECT expertise_area FROM team_expertise WHERE team_id = ? ORDER BY id ASC";
    $result = executeQuery($sql, [$team_id]);
    
    $expertise = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $expertise[] = $row['expertise_area'];
        }
    }
    
    return $expertise;
}

/**
 * Save new team member
 */
function saveTeamMember($name, $role, $credentials, $icon, $bio1, $bio2, $bio3, $expertise = []) {
    global $conn;
    
    $sql = "INSERT INTO team (name, role, credentials, icon, bio1, bio2, bio3) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $result = executeUpdate($sql, [$name, $role, $credentials, $icon, $bio1, $bio2, $bio3]);
    
    if ($result) {
        $team_id = getLastInsertId();
        
        // Save expertise areas
        foreach ($expertise as $area) {
            saveTeamExpertise($team_id, $area);
        }
        
        return $team_id;
    }
    
    return false;
}

/**
 * Update team member
 */
function updateTeamMember($id, $name, $role, $credentials, $icon, $bio1, $bio2, $bio3, $expertise = []) {
    global $conn;
    
    $sql = "UPDATE team SET name = ?, role = ?, credentials = ?, icon = ?, bio1 = ?, bio2 = ?, bio3 = ? WHERE id = ?";
    $result = executeUpdate($sql, [$name, $role, $credentials, $icon, $bio1, $bio2, $bio3, $id]);
    
    if ($result) {
        // Delete old expertise and save new ones
        deleteTeamExpertise($id);
        foreach ($expertise as $area) {
            if (!empty($area)) {
                saveTeamExpertise($id, $area);
            }
        }
    }
    
    return $result > 0;
}

/**
 * Save team member expertise
 */
function saveTeamExpertise($team_id, $expertise_area) {
    global $conn;
    
    $sql = "INSERT INTO team_expertise (team_id, expertise_area) VALUES (?, ?)";
    return executeUpdate($sql, [$team_id, $expertise_area]) > 0;
}

/**
 * Delete team member
 */
function deleteTeamMember($id) {
    global $conn;
    
    $sql = "DELETE FROM team WHERE id = ?";
    return executeUpdate($sql, [$id]) > 0;
}

/**
 * Delete team member expertise
 */
function deleteTeamExpertise($team_id) {
    global $conn;
    
    $sql = "DELETE FROM team_expertise WHERE team_id = ?";
    return executeUpdate($sql, [$team_id]) > 0;
}

?>
