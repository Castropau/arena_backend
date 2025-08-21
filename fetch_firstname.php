<?php

// Replace these variables with your actual database credentials
$host = "localhost";
$username = "root";
$password = "";
$database = "bago";

// Create a database connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the email from the POST request
$email = $_POST['email'];

// Prepare the SQL query
$sql = "SELECT firstname, lastname, username FROM users WHERE email = ?";

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

// Bind the result variables
$stmt->bind_result($firstname, $lastname, $username);

$response = array();

// Fetch the result
if ($stmt->fetch()) {
    // If a record is found, set success to true and include the firstname and lastname in the response
    $response['success'] = true;
    $response['firstname'] = $firstname;
    $response['lastname'] = $lastname;
    $response['username'] = $username;
} else {
    // If no record is found, set success to false
    $response['success'] = false;
}

// Close the statement and database connection
$stmt->close();
$conn->close();

// Return the response as JSON
header('Content-Type: application/json');
echo json_encode($response);

?>
