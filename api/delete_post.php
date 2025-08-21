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

    // Ensure that `post_id` is provided
    if (isset($_POST['post_id'])) {
        $post_id = $conn->real_escape_string($_POST['post_id']);

        // Delete the post from the database
        $stmt = $conn->prepare("DELETE FROM post_list WHERE id = ?");
        if (!$stmt) {
            $response['msg'] = 'Prepare failed: ' . $conn->error;
            echo json_encode($response);
            exit();
        }
        $stmt->bind_param('i', $post_id);

        // Execute the statement
        if ($stmt->execute()) {
            // If the post was deleted, try deleting the associated files
            $postFolderQuery = "SELECT upload_path FROM post_list WHERE id = ?";
            $folderStmt = $conn->prepare($postFolderQuery);
            $folderStmt->bind_param('i', $post_id);
            $folderStmt->execute();
            $folderStmt->bind_result($upload_path);
            $folderStmt->fetch();
            $folderStmt->close();

            // If upload_path is available, remove the files from the server
            if ($upload_path) {
                $serverFolderPath = __DIR__ . '/../../uploads/posts/' . $upload_path;
                // Recursively delete the folder if it's empty
                if (is_dir($serverFolderPath)) {
                    array_map('unlink', glob("$serverFolderPath/*"));
                    rmdir($serverFolderPath);
                }
            }

            // Success response
            $response = ['status' => 'success', 'msg' => 'Post deleted successfully.'];

        } else {
            $response['msg'] = 'Failed to delete post: ' . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['msg'] = 'Required post_id is missing.';
    }
}

// Close the database connection
$conn->close();

// Return the response
echo json_encode($response);
?>
