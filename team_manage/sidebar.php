<!-- sidebar.php -->
<aside  id="sidebar" style="width: 250px; float: left; padding: 15px;">
    <ul class="navbar-nav bg-gradient-primary sidebar accordion darktb" id="accordionSidebar">
        <!-- Sidebar Logo -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
            <img src="../../aaimages/a1.png" id="logo-dark" alt="Logo" class="img-fluid max-height-30 sidebar-brand-image">
        </a>

        <hr class="sidebar-divider my-2">

        <!-- Users Menu Item -->
        <li class="nav-item">
            <a class="nav-link dropdown" href="index.php" for="Users">
                <i class="fa fa-users-cog darkf"></i>
                <span class="span darkf">Team Info</span>
                <i class="fa fa-chevron-right ml-2 rotate-icon darkf"></i>
            </a>
            <div class="archived-menu" aria-labelledby="navbarDropdown">    
                <a class="archived-item darkf" href="edit_team.php" for="Edit">
                    <i class="fa-solid fa-user-pen mr-2 small darkf"></i> <!-- Trash icon -->
                    <span class="span darkf small">Edit</span>
                </a>
                 <a class="archived-item darkf" href="update_team.php" for="Update">
            <i class="fa fa-sync-alt mr-2 small darkf"></i> <!-- Update icon -->
            <span class="span darkf small">Update</span>
                 </a>
            </div>
        </li>

        <!-- Departments Menu Item -->
        <!-- <li class="nav-item">
            <a class="nav-link" href="department.php" for="Departments">
                <i class="fa fa-users darkf"></i>
                <span class="span darkf">Team Members</span>
            </a>
        </li> -->
        <li class="nav-item">
    <a class="nav-link dropdown" href="department.php" for="Departments">
        <i class="fa fa-users darkf"></i>
        <span class="span darkf">Team Members</span>
        <i class="fa fa-chevron-right ml-2 rotate-icon darkf"></i>
    </a>
    <div class="archived-menu" aria-labelledby="navbarDropdown">
        <a class="archived-item darkf" href="edit_team_member.php" for="Edit">
            <i class="fa-solid fa-user-pen mr-2 small darkf"></i> <!-- Trash icon -->
            <span class="span darkf small">Edit</span>
        </a>
        <a class="archived-item darkf" href="update_team_member.php" for="Update">
            <i class="fa fa-sync-alt mr-2 small darkf"></i> <!-- Update icon -->
            <span class="span darkf small">Update</span>
        </a>
        <a class="archived-item darkf" href="application.php" for="Application">
            <i class="fa fa-user-plus mr-2 small darkf"></i> <!-- Update icon -->
            <span class="span darkf small">Application</span>
        </a>
    </div>
</li>

        <!-- Documents Menu Item -->
        <li class="nav-item">
            <a class="nav-link" href="documents.php" for="Document">
                <i class="fa fa-file darkf"></i>
                <span class="span darkf">Document</span>
            </a>
        </li>

        <!-- Roles Menu Item -->
        <li class="nav-item">
            <a class="nav-link" href="roles.php" for="Roles">
                <i class="fa fa-user-cog darkf"></i>
                <span class="span darkf">Roles</span>
            </a>
        </li>

        <script>
            // document.addEventListener('DOMContentLoaded', function() {
            //     // const anchorLink = document.querySelector('.nav-link.dropdown');
            //     const anchorLinks = document.querySelectorAll('.nav-link.dropdown');

            //     const dropdownMenu = document.querySelector('.archived-menu');

            //     anchorLink.addEventListener('click', function(event) {
            //         event.preventDefault(); // Prevent default link behavior
            //         dropdownMenu.classList.toggle('show-menu'); // Toggle menu visibility
            //     });
            // });
            document.addEventListener('DOMContentLoaded', function() {
        // Query all dropdown links
        const anchorLinks = document.querySelectorAll('.nav-link.dropdown');
        
        anchorLinks.forEach(anchorLink => {
            const dropdownMenu = anchorLink.nextElementSibling; // Get the next sibling (the dropdown menu)
            
            anchorLink.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent default link behavior
                dropdownMenu.classList.toggle('show-menu'); // Toggle menu visibility
            });
        });
    });
        </script>

        <!-- Footer Section (Optional - Removed from your example) -->
        <!-- 
        <div class="footer1">
            <hr class="sidebar-divider d-none d-md-block">

            <li class="nav-item">
                <a class="nav-link" href="account.php" for="My Account">
                    <i class="fas fa-user" aria-hidden="true"></i>
                    <span class="span">My Account</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal" for="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="span">Logout</span>
                </a>
            </li>
        </div>
        -->
    </ul>
</aside>

<style>
    .border-left-primary {
    border-left: .25rem solid #5163FF!important;
  
}
.border-left-success {
    border-left: .25rem solid #5163FF!important;
}
.border-left-info {
    border-left: .25rem solid #5163FF!important;
}
.border-left-warning {
    border-left: .25rem solid #5163FF!important;
}
.text-primary {
    color: #5A5C69!important;
}
.text-success {
    color: #5A5C69!important;
}
.text-info {
    color: #5A5C69!important;
}
.text-warning {
    color: #5A5C69!important;
}
body {
    background-color: #F5F6F9;
     /* Light gray background */
}


#accordionSidebar {
    background-color: white; /* White background for sidebar */
    border-radius: 20px; /* Rounded corners */
    margin-left: 15px;
    margin-right: 5px;
    margin-top: 12px; /* Margin on all sides */   
    margin-bottom: 10px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.4);
    
  
}
.h1 {
    font-family: 'Montserrat', sans-serif; /* Use Montserrat font */
    color:#2c3e50;
    font-size: 20px; /* Set font size to 20px */
    font-weight: bold;
}
.bg-white {
    background-color: white!important;
    border-radius: 20px;
    margin-top: 1%;
    margin-left: 1.5%;
    margin-right: 1.5%;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.4);

}
.bg-gradient-primary {
    background-color: white;
    background-image: linear-gradient(white, white);
    background-size: cover;
    border-top-right-radius: 30px;
    border-bottom-right-radius: 30px;
   
}
.sidebar-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        
        
    }
    

    .sidebar-brand-image {
        max-height: 150px;
    
        margin-top: 10px;

        object-fit: contain;
      
    }
    .nav-item {        
        color: white;       
        position: relative;
    display: inline-block;
    transition: padding 0.3s ease;
    }
    .nav-link {
        font-family: 'Montserrat', sans-serif;
        
    }

 

    .nav-item:hover,
    .nav-item:focus{
    background-color: #EAEBEF;
    padding-right: 0px; /* Increase padding on hover */
    padding-left: 13%; /* Increase padding on hover */
    border-bottom-right-radius: 30px;
    border-top-right-radius: 30px;
    }
  
    .nav-item.active  {
    background-color: #D3E3FD;
    border-bottom-right-radius: 30px;
    border-top-right-radius: 30px;
    
}
.nav-item {
        position: relative;
        display: inline-block;
        
    }

    .nav-item a {
        display: block;
        position: relative;
        padding: 10px 20px; 
    }

    .nav-item a:hover::after {
        content: "";
        position: absolute;
        top: 50%;
        left: calc(100% + 5px);
        transform: translateY(-50%);
        border: 8px solid transparent;
        border-right-color: #333333; /* Color of the arrow pointing left */
    }
   
    .nav-item a:hover::before {
        content: attr(for);
        position: absolute;
        background-color: #333333;;
        color: white;
        padding: 5px;
        border-radius: 3px;
        white-space: nowrap;
        display: block;
        top: 50%;
        left: calc(100% + 20px); /* Adjust the distance between the arrow and the tooltip */
        transform: translateY(-50%);
        z-index:1;
    }
    
.footer1 {
        margin-top: auto;      
    }
    
    #wrapper {
        transition: all 0.3s;
        
    }

    #wrapper.toggled {
        margin-left: 0;
    }

    #wrapper.toggled .span {
        display: none;
    }
 

    .sidebar-toggled .btn-link {
        border-color: #2F3778;
    }

    .btn-link {
       border: none;
    }

    /* Added styles for the animated transition */
    .btn-link i {
        transition: transform 0.5s;
    }

    .toggled .btn-link i {
        transform: rotate(180deg);
    }
   .row{
    border-radius: 10px;
    margin:auto;
    width:100%;
    height: 100%;
   }
   .arrow-link:hover::after {
    content: attr(for) '➜' ; /* Unicode character for a right arrow */
    position: absolute;
    background-color: #5163FF;
    color: white;
    padding: 5px;
    border-radius: 3px;
    white-space: nowrap;
    display: block;
    z-index: 1;

    left:50%;
}
.dark-mode .arrow-link:hover::after {
   
   background-color: #363636;
   color: white;
 
}
.darkf{
font-weight: bold;
color:#2c3e50;
}
@keyframes modeFade {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
.btn-light{
    border:none;
    border-radius: 30px;
}
.btn-light:hover{
    background-color: #EAEBEF;
    border-radius: 30px;
}
.dark-mode .btn-light{
    background-color: #363636;
    border-radius: 30px;
    color:#fff;
} 
.dark-mode{
    animation: modeFade 0.4s ease-in-out;
    transition: opacity 0.4s ease-in-out;
}

.dark-mode .content{
    background-color: #121212;/* Dark background color */
    color: #fff; /* Light text color */
}
body.dark-mode {
    background-color: #121212; /* Dark background color */
    color: #fff; /* Light text color */
}
.dark-mode .border-left-primary {
    background-color: #1E1E1E;
    border:none;
    border-left: .25rem solid #1E1E1E!important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Light shadow */

}
.dark-mode .h1{
    color:#fff;
}
.dark-mode .darkf{
    color:#fff;
}

.dark-mode .card-header  {
    background-color: #1E1E1E;
    border:none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}
.dark-mode .table-bordered {
        border-color: #121212;
        border: none; /* Set the border color for all sides */
    }

.dark-mode .darktb{
    background-color:#1E1E1E;
    border:none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}
.dark-mode .bg-gradient-primary{
    background-color: #1E1E1E;
    background-image: linear-gradient(#1E1E1E, #1E1E1E);
    background-size: cover;
    border-top-right-radius: 30px;
    border-bottom-right-radius: 30px;
}
.dark-mode .nav-item.active {
    background-color: #363636;
    border-bottom-right-radius: 30px;
    border-top-right-radius: 30px;
}
.dark-mode .bg-white {
    background-color: #1E1E1E!important;
     
}
.dark-mode .sidebar-divider{
    background-color: #121212;
}
.dark-mode .nav-item:hover,
    .nav-item:focus {
    background-color: #2B292C;
    }
   

.dark-mode .img{
    
    background-image: url('../amsw.png');
}
table.table {
        border-collapse: collapse; /* Remove spacing between table cells */
        width: 100%; /* Ensure the table spans the full width of its container */
    }

    table.table td,
    table.table th {
        border: none; /* Remove borders from table cells */
        padding: 15px; /* Add padding for cell content */
        text-align: left; /* Align text to the left within cells */
    }

    /* Optional: Style for table header */
    table.table thead th {
        border: none;
        /* Add a background color to table headers */
        color: darkgray; /* Set text color for table headers */
    }


 
    .dark-mode table.table thead th {
        color: #e4e4e4; 
    }
    .page-item.active .page-link {
    z-index: 3;
    color: #fff;
    background-color:  #858796;
    border-color:  #858796;
}
.dark-mode  .page-item.active .page-link {
    z-index: 3;
    color: #fff;
    background-color:  #2B292C;
    border-color:  #2B292C;
}
    /* Your CSS styles here */
    .archived-menu {
        display: none; /* Initially hidden */
    }
    .show-menu {
        display: block; /* Show element */
    }

    .form-control {
border-radius: 20px;
    }
    .dark-mode .form-control{
background-color: #403c3c;
border-radius: 20px;
border: none;
    }
    .dark-mode input[type="text"] {
        color:#a0a2a7; 
    }
    
    .dropdown-item{     
color:#2c3e50;
    }
    .dropdown-item:hover{
 background-color: #EAEBEF;
    } 
    .dark-mode .dropdown-item{
        color: #e4e4e4; 
    }
.dark-mode .dropdown-item:hover{
background-color:#363636; 
}

</style>
