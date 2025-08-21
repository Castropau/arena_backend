<?php
session_start();
require '../database/connect.php'; // Ensure this file contains the DB connection logic

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    
    // Fetch user details
    $user_qry = $conn->query("SELECT *, CONCAT(firstname, ' ', lastname) AS fullname, email FROM users WHERE id = '$user_id'");
    $user = $user_qry->fetch_assoc();
    
    // Fetch messages
    $messages_qry = $conn->query("SELECT * FROM messages WHERE (from_user = '{$_SESSION['id']}' AND to_user = '$user_id') OR (to_user = '{$_SESSION['id']}' AND from_user = '$user_id') ORDER BY date_created ASC");
    $messages = array();
    
    while ($row = $messages_qry->fetch_assoc()) {
        $messages[] = $row;
    }
    
    // Output JSON
    echo json_encode(array(
        'user' => array(
            'fullname' => $user['fullname'],
            'avatar' => is_file('../uploads/'.$user['image']) ? '../uploads/'.$user['image'] : '../uploads/default-avatar.jpg',
            'email' => $user['email']
        ),
        'messages' => $messages
    ));
}
?>
