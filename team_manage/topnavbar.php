<!-- topbar.php -->
<header id="topbar" style=" color: #fff; padding: 10px; ">
    <div style="max-width: 1200px; margin: 0 auto;  align-items: center;">
        
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

<!-- Sidebar Toggle (Topbar) -->
<button class="btn btn-link" id="sidebarToggle" onclick="toggleSidebar()">
    <i class="fa fa-bars darkf"></i>
</button>
<!-- Back Button (added) -->
<a href="../team/" class="btn btn-link" style="color: #333; font-size: 20px; margin-left: 15px;">
                <i class="fa fa-arrow-left"></i> Back
            </a>
<!-- Topbar Search -->
<script>
    function toggleSidebar() {
        var wrapper = document.getElementById('wrapper');
        wrapper.classList.toggle('toggled');                        
    }

    </script>




<?php
include 'time.php';
?>

  <!-- Topbar Navbar -->
   <ul class="navbar-nav ml-auto d-flex align-items-center">
                <?php include 'darkmode.php'; ?>

                <!-- Notifications -->
                <?php include 'notification.php'; ?>

                <!-- User Dropdown -->
                <li id="bell" class="nav-item dropdown no-arrow" style="border-radius: 20px;">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 0;">
                        <div style="display: flex; flex-direction: column; align-items: flex-start; margin-right: 10px;">
                            <!-- User's Name -->
                            <strong class="darkf" style="text-transform: uppercase; margin-bottom: 4px;"><?php echo $name; ?></strong>
                        </div>
                        <?php
                        // Include the PHP file to get the image path
                        include '../name.php';
                        // Output the image element with the correct path
                        echo '<img src="../uploads/' . $image_cropped . '" class="rounded-circle" alt="User Image" style="width: 40px; height: 40px;">';
                        ?>
                    </a>

                    <!-- Dropdown - User Information -->
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in darktb" aria-labelledby="userDropdown">
    <a class="dropdown-item darkf" href="profile.php">
        <i class="fas fa-user fa-sm fa-fw mr-2 darkf"></i>
        <span class="darkf">Profile</span>
    </a>
    <a class="dropdown-item darkf" href="change_p.php">
        <i class="fas fa-key fa-sm fa-fw mr-2 darkf"></i>
        <span class="darkf">Change Password</span>
    </a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item darkf" href="../logout.php">
        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 darkf"></i>
        <span class="darkf">Logout</span>
    </a>
</div>

                </li>
            </ul>

</nav>
    </div>
</header>
