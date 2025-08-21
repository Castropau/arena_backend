<?php
// approve_member.php

require '../database/connect.php'; // Include DB connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $memberId = $_POST['id'];

    // Delete the member row from team_members
    $query = "DELETE FROM team_members WHERE member_name = '$memberId'"; // Correct query for deletion
    if (mysqli_query($conn, $query)) {
        echo "success"; // Return success if row is deleted
    } else {
        echo "Error: " . mysqli_error($conn); // Return error message if something goes wrong
    }
}
?>
