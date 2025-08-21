<style>
       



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






</style>
<link rel="stylesheet" href="./fontawesome/css/all.min.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/custom.css">
    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/popper.min.js"></script>
    <script src="./js/bootstrap.min.js"></script>
    <script src="./fontawesome/js/all.min.js"></script>
    <link rel="shortcut icon" href="../favicon.ico" type="image/svg+xml">
    <script src="https://code.iconify.design/iconify-icon/1.0.2/iconify-icon.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
            <a class="nav-link" href="../facebook/home.php">
                <i class="bi bi-house-door" style="font-size: 1.5rem;"></i> <!-- Bootstrap Icons example -->
            </a>
            <a class="nav-link" href="../chat">
                <i class="bi bi-chat-dots" style="font-size: 1.5rem;"></i> <!-- Bootstrap Icons example -->
            </a>
            <a class="nav-link" href="../chat">
                <i class="bi bi-newspaper" style="font-size: 1.5rem;"></i> <!-- Bootstrap Icons example -->
            </a>
        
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
    echo '<img src="../uploads/' . $session_image . '" class="rounded-circle" alt="User Image" style="width: 40px; height: 40px; top: 500px;">';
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