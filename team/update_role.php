<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require '../database/connect.php'; 

    $memberName = $_POST['id']; 
    $role = $_POST['role'];

    $success = true;

    $query = "UPDATE team_members SET role=? WHERE member_name=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $role, $memberName); 
    if (!$stmt->execute()) {
        $success = false;
    }
    $stmt->close();

   
    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Role updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update role.']);
    }
}
?>
