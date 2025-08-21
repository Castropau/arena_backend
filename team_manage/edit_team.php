<?php 
session_start();
include('../name.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-7KFAK4dPeC6W3OtF5a5x7oMIZd9exz3v9W02BnuvyCFUJpS06C3uV5Od4tI4LCE6eNbQ8jS7uR56oY3CmkjC1g==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome CSS (assuming you are using it for icons) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

<!-- Your HTML code for the dropdown -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Custom fonts for this template-->
   
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
   
    <link href="css/sb-admin-2.min.css" rel="stylesheet">


    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

   
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body>
    <?php include('topnavbar.php'); ?>

    <div style="display: flex;">
        <?php include('sidebar.php'); ?>
       <!-- main.php -->
<main id="main-content" style="margin-left: 270px; padding: 20px;">
    <h2>Welcome to My edit</h2>
    <p>This is the main content area. Here you can add your page content, blog posts, or anything you want to display.</p>

    <section>
        <h3>Latest Updates</h3>
        <p>Check out our latest updates and news. Stay tuned for more exciting content!</p>
    </section>
</main>

    </div>

    <style>
        /* CSS file (e.g., styles.css) */
.topbar {
    background-color: #333;
    color: white;
    padding: 10px;
}

.topbar a {
    color: white;
}

.topbar a:hover {
    color: #5163FF; /* Hover effect color */
}

.btn-link.text-white {
    color: white;
}

.navbar-nav.ml-auto .nav-item {
    margin-left: 15px;
}

    </style>
</body>
</html>
