<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch posts along with the user's profile information
$sql = "
    SELECT p.id, p.member_id, p.caption, p.upload_path, p.date_created, p.date_updated, 
           u.firstname, u.lastname, u.image_cropped, u.users_id, u.id AS userid
    FROM post_list p
    LEFT JOIN users u ON p.member_id = u.id
    ORDER BY p.date_created DESC
";
$result = $conn->query($sql);

$posts = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // The folder path in the database is a relative path
        $folder_path = $row['upload_path'];  // e.g., 'uploads/posts/20240913_22725/'

        // Construct the folder directory on the server
        $folder_dir = $_SERVER['DOCUMENT_ROOT'] . "/alliesarena/" . $folder_path;

        // Initialize an array to hold image URLs
        $image_urls = [];

        // Check if the folder exists and scan for image files
        if (is_dir($folder_dir)) {
            $files = scandir($folder_dir); // Get all files in the folder

            foreach ($files as $file) {
                // Skip the '.' and '..' directories
                if (in_array($file, array('.', '..'))) {
                    continue;
                }

                // Check the file extension to see if it's a valid image (jpg, jpeg, png, gif)
                $file_ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                    // Add the full URL of the image to the $image_urls array
                    $image_urls[] = 'http://192.168.0.112/alliesarena/' . $folder_path . $file;
                }
            }
        }

        // Add the image URLs and user info to the post data
        $row['images'] = $image_urls;
        $row['user'] = [
            'firstname' => $row['firstname'],
            'lastname' => $row['lastname'],
            'users_id' => $row['users_id'],
            'userid' => $row['userid'],
            'profile_image' => 'http://192.168.0.112/alliesarena/uploads/' . ($row['image_cropped'] ?? 'aaimages/a1.jpg')
        ];

        // Add this post to the posts array
        $posts[] = $row;
    }
}

// Send the response as JSON
echo json_encode(['posts' => $posts]);

$conn->close();
?>
