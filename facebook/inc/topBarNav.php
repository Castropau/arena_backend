<style>
  .user-img {
    position: absolute;
    height: 27px;
    width: 27px;
    object-fit: cover;
    left: -7%;
    top: -12%;
}
.dropdown-menu a:hover {
    background-color: #000000;
  
}

</style>
<!-- <nav class="main-header navbar navbar-expand-lg navbar-dark bg-dark  border-bottom border-10 shadow">
            <div class="container px-4 px-lg-5d-flex justify-content-between align-items-center"> -->
            <nav class="main-header navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-10 shadow" style="min-height: 70px;">
            <div class="container px-4 px-lg-5 d-flex justify-content-between align-items-center">
                <button class="navbar-toggler btn btn-sm" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <a class="navbar-brand" href="./">
                <img src="../uploads/logo.jpg" width="30" height="30" class="d-inline-block align-top" alt="" loading="lazy">
                <!-- <?php echo $_settings->info('short_name') ?> -->
                <span>Skylar Versatile</span>
                </a>
                <!-- <button type="button" class="btn btn-primary" id="liveToastBtn">Show live toast</button> -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-white">
    <li class="nav-item"><a class="nav-link" aria-current="page" href="./"><i class="fas fa-house-user text-light mr-4" style='font-size:25px;'></i></a></li>
    <li class="nav-item"><a class="nav-link" id="upload-modal" aria-current="page" href="javascript:void(0)"> <i class="fas fa-solid fa-plus-square text-light mr-4" style="font-size: 25px;"></i></a></li>
    <li class="nav-item"><a class="nav-link" aria-current="page" href="./?page=user/profile"><i class="fas fa-solid fa-user text-light mr-4" style='font-size:25px;'></i></a></li>
    <li class="nav-item"><a class="nav-link" aria-current="page" href="./?page=user/profile"><i class="fab fa-facebook-messenger text-light" style='font-size:25px;'></i></a></li>
</ul>

                    <div class="d-flex align-items-center">
                      <div class="btn-group nav-link text-reset">
                        <button type="button" class="btn btn-rounded badge badge-light dropdown-toggle dropdown-icon  text-reset" data-toggle="dropdown">
                          <span>
    <img src="<?php echo validate_image($_settings->userdata('avatar')) ?>" class="img-circle elevation-2 user-img" alt="User Image" style="margin-top: -20px;margin-left: -30px;width: 60px; height: 60px;">
</span>

                          <span class="ml-3"><?php echo ucwords($_settings->userdata('firstname').' '.$_settings->userdata('lastname')) ?></span>
                          <span class="sr-only">Toggle Dropdown</span>
                        </button>
                        <div class="dropdown-menu bg-dark" role="menu">
                          <a class="dropdown-item" href="<?php echo base_url.'user/?page=user' ?>"><span class="fa fa-user"></span> My Account</a>
                          <div class="dropdown-divider"></div>
                          <a class="dropdown-item" href="<?php echo base_url.'/classes/Login.php?f=user_logout' ?>"><span class="fas fa-sign-out-alt"></span> Logout</a>
                        </div>
                    </div>
                    </div>
                    <div class="dropdown" id="liveToastBtn">
  <span class="fas fa-bell notification-icon position-relative dropdown-toggle-no-caret" style='font-size:25px;' id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <!-- <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 12px;">
      3 -->
    </span>
  </span>

  <!-- <div class="dropdown-menu dropdown-menu-end dropdowns bg-dark" aria-labelledby="notificationDropdown">
  
  <a class="dropdown-item" href="#">
    <strong>John Doe</strong> commented to your post: "tara po"
  </a>
  <a class="dropdown-item" href="#">
    <strong>Jane Smith</strong> Shared your post: "tara po"
  </a>
  <a class="dropdown-item" href="#">
  <strong>Jane Smith</strong> Hearted to post: "tara po"
  </a>
</div>   -->

<!-- Make sure to include Bootstrap CSS and JS files for the dropdown to work -->
<!-- Example CDN links: -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script> -->

<!-- Notification icon -->

                </div>
            </div>
        </nav>
<script>
  $(function(){
    $('#login-btn').click(function(){
      uni_modal("","login.php")
    })
    $('#navbarResponsive').on('show.bs.collapse', function () {
        $('#mainNav').addClass('navbar-shrink')
    })
    $('#navbarResponsive').on('hidden.bs.collapse', function () {
        if($('body').offset.top == 0)
          $('#mainNav').removeClass('navbar-shrink')
    })
    $('#upload-modal').click(function(){
      uni_modal('<i class="far fa-plus-square"></i> Add New Post','posts/manage_post.php','modal-lg')
    })
  })

</script>