<?php

	require 'database/connect.php';
	$query = $conn->query("SELECT * FROM `users` WHERE `id` = '$_SESSION[id]'") or die(mysqli_error($conn));
	$fetch = $query->fetch_array();
	$name = $fetch['firstname'];
	$session_image = $fetch['image'];
	$image_cropped = $fetch['image_cropped'];
	$id = $fetch['id'];
	$ids = $fetch['users_id'];

// Construct image path
// $images = '../' . $session_image;
?>