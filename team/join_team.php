<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require '../database/connect.php'; 

    $memberId = $_POST['id']; // Assuming this is the member's ID
    $role = $_POST['role'];
    $team_id = $_POST['team_id'];
    $status = 'Pending';
    
    $success = true;

    // Prepare the SQL query for insertion
    $query = "INSERT INTO team_members (member_name, role, team_id, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssis', $memberId, $role, $team_id, $status); // Use 'ssi' since ID is an integer
    if (!$stmt->execute()) {
        $success = false;
    }
    $stmt->close();

    // Return JSON response with a success or failure message
    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Joined successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add member.']);
    }
}
?>
