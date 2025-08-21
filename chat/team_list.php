<?php
require '../database/connect.php';
session_start();

$sessionId = $_SESSION['id'];
$user_query = "
    SELECT id, CONCAT(firstname, ' ', lastname) AS name, image, statuss AS user_status
    FROM users
    WHERE id != ?
    ORDER BY 
        CASE WHEN statuss = 'Online' THEN 1 ELSE 0 END DESC, 
        lastname ASC, 
        firstname ASC
";

$stmt = $conn->prepare($user_query);
$stmt->bind_param('i', $sessionId);
$stmt->execute();
$user_result = $stmt->get_result();
$users = [];

while ($row = $user_result->fetch_assoc()) {
    $users[$row['id']] = $row;
}

echo json_encode($users);
$stmt->close();
?>
