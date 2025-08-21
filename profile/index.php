<?php
session_start();
if(!isset($_SESSION['id'])){
    header("Location:./../index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AlliesArena</title>
  <link rel="stylesheet" href="../chat/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../chat/css/bootstrap.min.css">
    <link rel="stylesheet" href="../chat/css/custom.css">
    <script src="../chat/js/jquery-3.6.0.min.js"></script>
    <script src="../chat/js/popper.min.js"></script>
    <script src="../chat/js/bootstrap.min.js"></script>
    <script src="../chat/fontawesome/js/all.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
  <link rel="shortcut icon" href="../aaimages/a1.png" type="image/svg+xml">
</head>
<style>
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
.navbar-center {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1; /* Ensure it is above other navbar content */
}

.navbar {
    position: relative;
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
         #topNavBar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000; /* Ensure it sits on top of other content */
        }







</style>
<body class="bg-dark">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark bg-gradient py-4" id="topNavBar">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Left side of the navbar -->
        <a class="navbar-brand" style="font-family: bold;" href="./">
            AlliesArena
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        
        <!-- Center icon -->
        <div class="navbar-center d-flex justify-content-center">
    <div class="tooltip-custom">
        <a class="nav-link" href="../facebook/">
            <i class="bi bi-house-door" style="font-size: 1.5rem;"></i> 
        </a>
        <span class="tooltiptext">Feeds</span>
    </div>
    <div class="tooltip-custom">
        <a class="nav-link" href="../chat">
            <i class="bi bi-chat-dots" style="font-size: 1.5rem;"></i> 
        </a>
        <span class="tooltiptext">Messages</span>
    </div>
    <div class="tooltip-custom">
        <a class="nav-link" href="../chat">
            <i class="bi bi-newspaper" style="font-size: 1.5rem;"></i> 
        </a>
        <span class="tooltiptext">Update</span>
    </div>
        <div class="tooltip-custom">
        <a class="nav-link" href="../team">
            <i class="bi bi-people" style="font-size: 1.5rem;"></i>
        </a>
        <span class="tooltiptext">Team</span>
    </div>
    <div class="tooltip-custom">
        <a class="nav-link" href="../chat">
            <i class="bi bi-trophy" style="font-size: 1.5rem;"></i>
        </a>
        <span class="tooltiptext">Ladder</span>
    </div>

    <div class="tooltip-custom">
        <a class="nav-link" id="upload-modal" aria-current="page" href="javascript:void(0)">
            <i class="bi bi-solid bi-plus-square" style="font-size: 1.5rem;"></i>
        </a>
        <span class="tooltiptext">Post</span>
    </div>
</div>

        <!-- Right side of the navbar -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <!-- Rounded image for settings -->
                    <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <?php
    // Include the PHP file to get the image path
    include '../name.php';
    // Output the image element with the correct path
    echo '<img src="../uploads/' . $image_cropped . '" class="rounded-circle" alt="User Image" style="width: 40px; height: 40px; top: 500px;">';
    ?>
</a>

                    <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                        <li><a class="dropdown-item" href="../profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>   
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<?php include 'home.php'; ?>
<?php include '../facebook/inc/modal_post.php'; ?>
<script>
  

    // Handle upload-modal click
    $('#upload-modal').click(function(){
      // Show the Bootstrap modal
      $('#uploadModal').modal('show');
    });

</script>



</body>
</html>