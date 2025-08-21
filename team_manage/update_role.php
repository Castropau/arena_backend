<?php
// update_role.php
require '../database/connect.php'; // Include DB connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_POST['role'])) {
    $memberId = $_POST['id'];
    $newRole = $_POST['role'];

    // Update the member's role
    $query = "UPDATE team_members SET role = '$newRole' WHERE member_name = '$memberId'";

    if (mysqli_query($conn, $query)) {
        // Return success message
        echo "success";
    } else {
        // Return error message
        echo "Error: " . mysqli_error($conn);
    }
}
?>
