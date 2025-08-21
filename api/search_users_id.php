<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"));
$search_query = isset($data->query) ? $data->query : '';  // Capture search query

if ($search_query) {
    // Prepare the SQL query to search by firstname and lastname using LIKE operator
    $stmt = $conn->prepare("SELECT id, username, firstname, lastname, image_cropped, users_id, ign
    FROM users 
    WHERE firstname LIKE ? OR lastname LIKE ? OR ign LIKE ? OR users_id LIKE ?");

    
    $search_term = "%" . $search_query . "%";
    // $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->bind_param("ssss", $search_term, $search_term, $search_term, $search_term); // Binding all four search terms

    $stmt->execute();

    $result = $stmt->get_result();
    $users = [];

    while ($row = $result->fetch_assoc()) {
        // Construct image URLs
        $image_url = 'http://192.168.0.112/alliesarena/uploads/' . ($row['image_cropped'] ? $row['image_cropped'] : 'aaimages/a1.jpg');
        
        // Add to users array
        $users[] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'firstname' => $row['firstname'],
            'lastname' => $row['lastname'],
            'users_id' => $row['users_id'],
            'ign' => $row['ign'],
            'image_cropped' => $image_url,
        ];
    }

    echo json_encode(["users" => $users]);
} else {
    echo json_encode(["error" => "No search query provided"]);
}

$conn->close();
?>
