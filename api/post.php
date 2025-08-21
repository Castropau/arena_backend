<?php
header('Content-Type: application/json');

// Database connection (replace with your actual connection details)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Initialize response
$response = ['status' => 'failed', 'msg' => 'An unexpected error occurred.'];

// Handle the POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ensure that `id` and `caption` are provided
    if (isset($_POST['id']) && isset($_POST['caption'])) {
        $id = $conn->real_escape_string($_POST['id']);
        $caption = $conn->real_escape_string($_POST['caption']);
        $date_created = date('Y-m-d H:i:s');
        $date_updated = $date_created;

        // Generate a unique folder name for this post
        $postFolder = date('Ymd') . '_' . str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT) . '/';
        
        // Relative path to be saved in the database
        $uploadDir = 'uploads/posts/' . $postFolder;

        // Absolute path on the server to store files (fixed path)
        $serverUploadDir = __DIR__ . '../../uploads/posts/' . $postFolder;  // Using __DIR__ to get current directory

        // Create the directory if it does not exist
        if (!is_dir($serverUploadDir)) {
            if (!mkdir($serverUploadDir, 0755, true)) {
                $response['msg'] = 'Failed to create upload directory.';
                echo json_encode($response);
                exit();
            }
        }

        // Insert post data into the database
        $stmt = $conn->prepare("INSERT INTO post_list (member_id, caption, upload_path, date_created, date_updated) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            $response['msg'] = 'Prepare failed: ' . $conn->error;
            echo json_encode($response);
            exit();
        }
        $stmt->bind_param('sssss', $id, $caption, $uploadDir, $date_created, $date_updated);

        // Check if the post data was inserted successfully
        if ($stmt->execute()) {

            // Handle file uploads
            if (isset($_FILES['img']) && !empty($_FILES['img']['name'][0])) {
                $files = $_FILES['img'];
                $totalFiles = count($files['name']);

                for ($i = 0; $i < $totalFiles; $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $tmpName = $files['tmp_name'][$i];
                        $name = basename($files['name'][$i]);
                        $fileName = uniqid() . '-' . $name;
                        $uploadFile = $serverUploadDir . $fileName;

                        // Move the uploaded file to the destination directory
                        if (move_uploaded_file($tmpName, $uploadFile)) {
                            // File uploaded successfully
                        } else {
                            $response['msg'] = 'Failed to move uploaded file: ' . $fileName;
                            echo json_encode($response);
                            exit();
                        }
                    } else {
                        $response['msg'] = 'File upload error: ' . $files['error'][$i];
                        echo json_encode($response);
                        exit();
                    }
                }
            }

            // Success response
            $response = ['status' => 'success', 'msg' => 'Post saved successfully.'];

        } else {
            $response['msg'] = 'Failed to save post: ' . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['msg'] = 'Required fields are missing.';
    }
}

// Close the database connection
$conn->close();

// Return the response
echo json_encode($response);
?>
