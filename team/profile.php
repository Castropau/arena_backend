<?php
require '../database/connect.php';

// Get the encrypted ID from the URL
$user_id = isset($_GET['eid']) ? $_GET['eid'] : null;

// If the 'eid' parameter is missing or invalid, redirect to a 404 page or handle it accordingly
if ($user_id === null) {
    echo '<script>location.replace("404.html")</script>';
    exit;
}

// Query the database using the MD5 hash comparison for the user ID
$user_qry = $conn->query("SELECT *, CONCAT(firstname, ' ', middlename, ' ', lastname) AS fullname, statuss, image_cropped, cover_cropped
                          FROM users WHERE MD5(id) = '{$user_id}'");

if ($user_qry->num_rows <= 0) {
    // If no matching player is found, redirect to a 404 page
    echo '<script>location.replace("404.html")</script>';
    exit;
} else {
    // If player found, fetch the user data
    $user_data = $user_qry->fetch_assoc();
    $status = $user_data['statuss'];
    $fullname = $user_data['fullname'];
    $verify = $user_data['verify'];
    $ign = $user_data['ign']; // In-Game Name
    $profile_image_path = "../uploads/" . $user_data['image_cropped'] . "/" . $user_data['id'] . ".png";
    $cover_image_path = "../uploads/" . $user_data['cover_cropped'] . "/" . $user_data['id'] . "../aaimages/logopic.jpg";
    $has_profile_image = is_file($profile_image_path);
    $has_cover_image = is_file($cover_image_path);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($fullname); ?>'s Profile</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.2/iconify-icon.min.js"></script>

    <style>
        /* Styling as before */
        body {
            background-color: #f0f2f5;
            color: #333;
        }
        .cover-photo {
            position: relative;
            height: 200px;
            background-color: #1e1e2d;
            color: #fff;
            overflow: hidden;
            border-radius: 10px 10px 0 0;
        }
        .cover-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            border-bottom: 5px solid #444;
        }
        .profile-header {
            position: relative;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-header img {
            border-radius: 50%;
            border: 5px solid #444;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            margin-top: -75px;
            z-index: 1;
        }
        .profile-header h2 {
            margin-top: 10px;
            color: #fff;
        }
        .profile-header p {
            color: #fff;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: #1e1e2d;
            color: #fff;
            border-bottom: none;
            font-size: 1.25rem;
            font-weight: bold;
        }
        .card-body dl {
            margin: 0;
        }
        .card-body dt {
            font-weight: bold;
            color: #555;
        }
        .card-body dd {
            margin-bottom: 1rem;
        }
        .verified-icon {
            color: #33ccff;
            margin-left: 5px;
        }
        .profile-image-container {
            position: relative;
            display: inline-block;
        }

        .profile-image-container .img-fluid {
            border-radius: 50%;
        }

        .online-dot {
            position: absolute;
            bottom: 5px;
            right: 5;
            width: 15px;
            height: 15px;
            background-color: green;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 0 2px rgba(0, 0, 0, 0.5);
        }
        .bg-red{
            background: #080707;
        }
        .esports-trash-icon {
            background: #1e1e1e; /* Dark background */
            border-radius: 8px;
            padding: 10px;
            display: inline-block;
            text-align: center;
            transition: background 0.3s, transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.7);
        }

        .esports-trash-icon i {
            color: #1e90ff; /* Blue color for the icon */
            font-size: 24px;
        }

        .esports-trash-icon:hover {
            background: #2d2d2d; /* Slightly lighter dark background on hover */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.8);
            transform: scale(1.1);
        }

        .esports-trash-icon:active {
            transform: scale(1);
        }

    .esports-theme{
        background-color: #1e1e1e;
    color: #e0e0e0;
    }
    .esports-card {
    background-color: #2c2c2c;
    border: none;
}
.esports-card-header {
    background-color: #444;
    border-bottom: 1px solid #333;
}

.esports-card-body {
    background-color: #333;
    color: #e0e0e0;
}

.esports-chat-panel {
    background-color: #2c2c2c;
    color: #e0e0e0;
}

.esports-chat-card {
    background-color: #1e1e1e;
}

.esports-chat-header {
    background-color: #444;
}

.esports-bubble-from,
.esports-bubble-to {
    /* Customize bubbles for esports theme */
}

.esports-search-panel {
    background-color: #2c2c2c;
}

.esports-user-item,
.esports-convo-item,
.esports-convo-user {
    background-color: #333;
    color: #e0e0e0;
}

.user-search-avatar {
    border: 2px solid #444;
}

.notif-count {
    background-color: #e94e77;
}

.text-light {
    color: #e0e0e0;
}
.message-box{
    background-color: #333;
    color: #0000;
}
/* Esports Theme Styling */
.esports-textarea {
    border: 2px solid #1a1a1a; /* Dark border for a sleek look */
    border-radius: 8px; /* Rounded corners for modern feel */
    background-color: #1c1c1c; /* Dark background for high contrast */
    color: #e0e0e0; /* Light text color for readability */
    font-family: 'Roboto', sans-serif; /* Modern font */
    font-size: 16px; /* Adjust font size as needed */
    padding: 10px; /* Padding inside the textarea */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); /* Shadow for depth effect */
    resize: none; /* Prevent resizing */
    outline: none; /* Remove default outline */
}

.esports-textarea:focus {
    border-color: #00bfff; /* Highlight border on focus */
    background-color: #2c2c2c; /* Slightly lighter background on focus */
    color: white;
}



/* Apply general styles for esports theme */
.bg-dark {
    background-color: #1e1e1e !important;
}

.bg-primary {
    background-color: #007bff !important;
}

.bg-secondary {
    background-color: #343a40 !important;
}

.text-light {
    color: #f8f9fa !important;
}

.card-header {
    border-bottom: 2px solid #007bff;
}

.list-item {
    border-radius: 0;
    background-color: #343a40;
}

.user-search-avatar {
    width: 40px;
    height: 40px;
}



.search-user-email {
    font-size: 0.75rem;
}
/* Navbar styles */
.navbar-dark {
    background-color: #121212; /* Dark background for esports theme */
}

.navbar-brand {
    font-family: 'Press Start 2P', cursive; /* Retro, esports-like font */
    font-size: 1.5rem;
}

.navbar-nav .nav-link {
    font-family: 'Roboto', sans-serif; /* Modern, clean font */
    font-weight: 500;
}

.navbar-nav .nav-link.active {
    color: #ffcc00; /* Highlight active link with a bright color */
}

.nav-item .dropdown-menu {
    background-color: white; /* Dark background for dropdown */
    border: none;
    font-family: bold;
}

.dropdown-item {
    color: #f8f9fa; /* Light text for dropdown items */
}

/* .dropdown-item:hover {
    background-color: blue;
    color: blue;
} */

/* Alert styles */
.dynamic_alert {
    border-radius: 0.5rem;
}

.alert-dismissible .btn-close {
    filter: invert(1); /* White close button on dark background */
}

.alert-info {
    background-color: #1e90ff; /* Blue for informational alerts */
    color: #ffffff;
}

.alert-success {
    background-color: #28a745; /* Green for success alerts */
    color: #ffffff;
}

.alert-warning {
    background-color: #ffc107; /* Yellow for warning alerts */
    color: #000000;
}

.alert-danger {
    background-color: #dc3545; /* Red for danger alerts */
    color: #ffffff;
}
/* Card styles */
.card {
    background-color: #2c2c2c; /* Dark background for esports theme */
    border-radius: 0.5rem; /* Slight rounding for modern look */
    border: none; /* Remove default border */
    color: #f8f9fa; /* Light text color for contrast */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */
}

.card .fa-comments {
    color: #ffcc00; /* Bright color for icon to stand out */
}

.card .text-light {
    color: #e0e0e0; /* Light gray for subtitle text */
}

.card .text-primary {
    color: #007bff; /* Primary color for icon */
}

.card .fs-5 {
    font-size: 1.25rem; /* Adjust font size for subtitle */
}

.card .py-5 {
    padding-top: 3rem;
    padding-bottom: 3rem;
}
/* Search area styles */
#search-area {
    position: relative;
}

#search {
    border-radius: 0.5rem;
    padding-left: 2.5rem; /* Space for the clear button */
}

.btn.bg-transparent {
    position: absolute;
    top: 0;
    right: 0;
    border: none;
    border-radius: 0.5rem;
    background: rgba(0, 0, 0, 0.1); /* Slight background for better visibility */
}

#search-suggest {
    top: 100%;
    left: 0;
    z-index: 200;
    max-height: 200px; /* Limit height for better UX */
    overflow-y: auto;
}

#search-suggest .list-group-item {
    background-color: #1e1e1e; /* Dark background for list items */
    color: #f8f9fa; /* Light text color */
}

#search-suggest .list-group-item:hover {
    background-color: #333; /* Darker background on hover */
}

#search-loader {
    color: #007bff; /* Primary color for loader spinner */
}

#search-no-data {
    color: #dc3545; /* Red color for no data message */
}

/* Card styles */
.card {
    background-color: #2c2c2c; 
    border-radius: 0.5rem; 
    border: none; 
    color: #f8f9fa; /* Light text color for contrast */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */
}

.card .fa-comment-dots {
    color: #ffcc00; /* Bright color for icon to stand out */
}

.card .text-light {
    color: #e0e0e0; /* Light gray for subtitle text */
}

.card .text-primary {
    color: #007bff; /* Primary color for icon */
}

.card .fs-5 {
    font-size: 1.25rem; /* Adjust font size for subtitle */
}

.card .py-5 {
    padding-top: 3rem;
    padding-bottom: 3rem;
}

        .scrollable-list {
            max-height: calc(100vh - 120px); /* Adjust as needed */
            overflow-y: auto;
        }
        #search-suggest {
            z-index: 1000;
            top: 100%;
            left: 0;
            right: 0;
           
        }
/* Bubble Styles */
.bubble {
    padding: 10px;
    max-width: 75%;
    color: black;
    border-radius: 15px;
    position: relative;
    font-size: 14px;
    word-wrap: break-word;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
}

/* Bubble From (sent messages) */
.bubble-from-bg {
    background: #1a1a1a; /* Dark background for sent messages */
    border: 1px solid #333;
}

/* Bubble To (received messages) */
.bubble-to-bg {
    background: #333; /* Darker background for received messages */
    border: 1px solid #444;
}

/* User Item and Convo User Styles */
.esports-item {
    background: #121212; /* Dark background */
    border: 1px solid #333; /* Dark border */
    color: #fff; /* Light text color */
}

.esports-item:hover {
    background: #121212; /* Neon gradient on hover */
    
}

/* Avatar Styling */
.user-search-avatar {
    width: 60px; /* Consistent size for avatars */
    height: 60px;
    border: 2px solid #00bfff; /* Neon blue border */
    box-shadow: 0 0 10px rgba(0, 191, 255, 0.8); /* Glow effect */
    object-fit: cover;
}

/* Badge for notifications */
.notif-count {
    
    /* position: absolute;
    top: 10%;
    left: 60%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: white;
    border-radius: 50%;
    border: 2px solid white; */
    /* margin-left: 5px; */
    
}
.number .notif-counts {
    
    /* position: absolute;
   
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: white;
    border-radius: 50%;
    border: 2px solid white; */
    /* margin-left: 5px; */
    
}


/* User name styling */
.user-name {
    color: #00bfff; /* Neon blue */
    font-size: 16px;
    font-weight: bold;
}

/* Email styling */
.search-user-email {
    color: #aaa; /* Light gray for email */
    font-size: 14px;
}

/* Last message styling */
.last-message-field {
    color: #777; /* Darker gray for last message */
}

/* Optional: Text truncate for ellipsis */
.text-truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.user-card {
    display: flex;
    align-items: center;
    padding: 10px;
    border: 1px solid #007bff;
    border-radius: 8px;
    background: #121212; /* Dark background */
    margin-bottom: 10px;
}

.user-card-avatar {
    flex-shrink: 0;
    position: relative; /* For positioning the green dot */
}
.user-avatar {
    width: 50px;
    height: 50px;
    object-fit: cover;
}
.user-card-details {
    flex-grow: 1;
}
.user-since {
    margin: 0;
    font-size: 0.9rem;
    color: #777;
}
.online-dot {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 12px;
    height: 12px;
    background-color: #28a745; /* Green color */
    border-radius: 50%;
    border: 2px solid #121212; /* Border to blend with dark background */
    box-shadow: 0 0 0 2px #121212; /* Optional: Slight shadow for better visibility */
}
.navbar-center {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1; /* Ensure it is above other navbar content */
}

.navbar {
    position: relative;
}
/* Add this CSS to your stylesheet or <style> block */
.position-relative {
    position: relative;
}

.online-indicatorr {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 12px;
    height: 12px;
    background-color: green;
    border-radius: 50%;
    border: 2px solid white; 
    z-index: 1;
}
.cards {
    border-radius: 0.5rem; /* Rounded corners */
    background-color: #1e1e1e; /* Dark background for the card */
    border: 2px solid #333; /* Dark border for card */
}

.cards-header {
    background-color: #333; /* Dark header background */
    color: #f5f5f5; /* Light text color */
    font-family: 'Orbitron', sans-serif; /* Futuristic font for header */
    font-size: 1.5rem;
    border-bottom: 2px solid #444; /* Subtle border for header */
}

.cards-body {
    padding: 1.5rem; /* Extra padding for body */
}

.img-fluid {
    border: 5px solid #f5f5f5; /* White border around the image */
    border-radius: 50%; /* Circular border around the image */
}

/* Additional styling for text */
h4 {
    font-family: 'Orbitron', sans-serif; /* Same font as header */
    font-weight: 700; /* Bold text */
    margin-bottom: 0; /* Remove default margin */
}
.user-cards-avatar {
    position: relative;
    display: inline-block;
}

.online-indicators {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    background-color: #00ff00; 
    border-radius: 50%;
    border: 2px solid #ffffff; /* Optional: white border for better visibility */
    box-shadow: 0 0 2px rgba(0, 0, 0, 0.2); /* Optional: shadow for a subtle effect */
}
.red .online-indicators{
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    background-color: #00ff00; 
    border-radius: 50%;
    border: 2px solid #ffffff; /* Optional: white border for better visibility */
    box-shadow: 0 0 2px rgba(0, 0, 0, 0.2); /* Optional: shadow for a subtle effect */
}
.user-search-avatar {
    position: relative; /* Ensure the image container is relative for proper positioning of the status indicator */
}

.status-indicator {
    width: 12px; /* Size of the dot */
    height: 12px; /* Size of the dot */
    background-color: red; /* Default color (offline) */
    border-radius: 50%; /* Make it round */
    position: absolute; /* Position it relative to the image */
    bottom: 0; /* Align to the bottom of the image */
    right: 0; /* Align to the right of the image */
    border: 2px solid white; /* Optional: Adds a white border for better visibility */
}

.status-indicator.online {
    background-color: green; /* Online status color */
}
.tooltip-custom {
            position: relative;
            display: inline-block;
        }

        .tooltip-custom .tooltiptext {
            visibility: hidden;
            width: 120px;
            background: linear-gradient(135deg, #333, #111);
            color: #fff;
            text-align: center;
            border-radius: 5px;
            padding: 5px;
            position: absolute;
            z-index: 1;
            top: 100%; /* Position the tooltip below the link */
            left: 50%;
            margin-left: -60px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .tooltip-custom:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Cover Photo -->
        <div class="cover-photo">
            <img src="<?php echo $has_cover_image ? $cover_image_path : '../logopic.jpg'; ?>" alt="Cover Photo">
        </div>
        
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-image-container">
                <img src="<?php echo $has_profile_image ? $profile_image_path : '../uploads/default_profile.png'; ?>" class="img-fluid" alt="Avatar" width="150">
                <?php if ($status === "Online"): ?>
                    <span class="online-dot"></span>
                <?php endif; ?>
            </div>
            
            <h2 style="display: inline;"><?php echo htmlspecialchars($fullname); ?>
                <?php if ($verify === "Verified"): ?>
                    <iconify-icon style="color: #33ccff; margin-left: 5px;" icon="heroicons-solid:badge-check"></iconify-icon>
                <?php endif; ?>
            </h2>
        </div>
        
        <!-- Profile Details -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-center bg-red">Team</div>
                    <div class="card-body text-center">
                        <img src="<?php echo $has_profile_image ? $profile_image_path : '../uploads/default_profile.png'; ?>" class="img-fluid rounded-circle" alt="Profile Picture" width="200">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">About</div>
                    <div class="card-body">
                        <dl>
                            <dt class="text-muted">Fullname:</dt>
                            <dd><?php echo htmlspecialchars($fullname); ?>
                                <?php if ($verify === "Verified"): ?>
                                    <iconify-icon style="color: #33ccff;" icon="heroicons-solid:badge-check"></iconify-icon>
                                <?php endif; ?>
                            </dd>
                            <dt class="text-muted">Email:</dt>
                            <dd><?php echo htmlspecialchars($user_data['email']); ?></dd>
                            <dt class="text-muted">Gender:</dt>
                            <dd><?php echo htmlspecialchars($user_data['gender']); ?></dd>
                            <dt class="text-muted">Date of Birth:</dt>
                            <dd><?php echo date("F d, Y", strtotime($user_data['dob'])); ?></dd>
                            <dt class="text-muted">Date Started:</dt>
                            <dd><?php echo date("F d, Y", strtotime($user_data['date_created'])); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
