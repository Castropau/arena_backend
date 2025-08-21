<?php
    session_start();
    require_once 'database/connect.php';
    $user_id = $_SESSION['id'];
    $conn->query("UPDATE `users` SET `statuss` = 'Offline' WHERE `id` = '$user_id'") or die(mysqli_error($conn));  
    if(session_destroy()){
        header("location: index.php");
    }
?>