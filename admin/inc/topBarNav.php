<style>
/* --- Navbar Purple Theme --- */
.main-header.navbar {
    background: linear-gradient(90deg, #4e00c2, #8e2de2); /* dark → medium purple gradient */
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    color: #e0e0e0;
    font-weight: 500;
    box-shadow: 0 2px 6px rgba(142, 45, 226, 0.4);
}

/* Navbar links */
.main-header.navbar .nav-link {
    color: #f0e6ff;
    transition: all 0.25s ease;
}

.main-header.navbar .nav-link:hover {
    color: #ffe6ff;
}

/* Brand text */
.main-header.navbar .navbar-nav .nav-link:first-child {
    font-weight: 600;
    color: #fff;
}

/* User button */
.btn-rounded {
    border-radius: 50px;
    background: linear-gradient(90deg, #9f7bff, #c084fc);
    color: #fff;
    font-weight: 500;
    border: none;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(159,123,255,0.4);
}

.btn-rounded:hover {
    background: linear-gradient(90deg, #c084fc, #d8b4fe);
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(208,132,252,0.5);
}

/* User image inside button */
.user-img {
    position: absolute;
    height: 27px;
    width: 27px;
    object-fit: cover;
    left: -7%;
    top: -12%;
    border: 2px solid #fff;
}

/* Dropdown menu */
.navbar .dropdown-menu {
    background: #6b21a8; /* dark purple background */
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(142, 45, 226, 0.4);
}

.navbar .dropdown-menu .dropdown-item {
    color: #e0d7ff;
    transition: all 0.2s ease;
}

.navbar .dropdown-menu .dropdown-item:hover {
    background: rgba(208,132,252,0.2);
    color: #fff;
}

/* Dropdown divider */
.navbar .dropdown-divider {
    border-top: 1px solid rgba(255,255,255,0.1);
}

/* Hide search block for theme */
.navbar-search-block {
    background: #7c3aed;
    border: 1px solid rgba(255,255,255,0.1);
}
</style>

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark text-sm">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?php echo base_url ?>" class="nav-link">
                <?php echo (!isMobileDevice()) ? $_settings->info('name'):$_settings->info('short_name'); ?> - Admin
            </a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <div class="btn-group nav-link">
                <button type="button" class="btn btn-rounded badge dropdown-toggle" data-toggle="dropdown">
                    <span><img src="<?php echo validate_image($_settings->userdata('avatar')) ?>" class="img-circle elevation-2 user-img" alt="User Image"></span>
                    <span class="ml-3"><?php echo ucwords($_settings->userdata('firstname').' '.$_settings->userdata('lastname')) ?></span>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="<?php echo base_url.'admin/?page=user' ?>"><span class="fa fa-user"></span> My Account</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?php echo base_url.'/classes/Login.php?f=logout' ?>"><span class="fas fa-sign-out-alt"></span> Logout</a>
                </div>
            </div>
        </li>
    </ul>
</nav>
