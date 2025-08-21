<?php
	$conn = new mysqli("localhost", "root", "", "bago") or die(mysqli_error($conn));

	// Check if the connection was successful
	if (mysqli_connect_errno()) {
		echo 'Database Connection Error';
		exit(); // Stop script if connection fails
	}
