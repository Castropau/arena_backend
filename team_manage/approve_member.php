<?php
// approve_member.php

require '../database/connect.php'; // Include DB connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $memberId = $_POST['id'];

    // Update member status to approved
    $query = "UPDATE team_members SET status = 'Approved' WHERE member_name = '$memberId'";
    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
