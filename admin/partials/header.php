<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="assets/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <title>Werk</title>
    <style>
        
    </style>
    
</head>
<body>
    
    <!-- Non-sticky nav bar section -->
    <!-- <nav class="navbar">
        <div class="logo">Werk.</div>
        <button class="menu-toggle" id="menuToggle">&#9776;</button>
        <ul class="nav-links" id="navLinks">
            <li><a href="#">Home</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="#">Handymen</a></li>
            <li><a href="#howwerkworks">How It Works</a></li>
            <li><a href="contact.html">Contact</a></li>
        </ul>
    </nav>  -->

     <nav class="navbar">
        <div class="logo">Werk.</div>
        <button class="menu-toggle" id="menuToggle">&#9776;</button>
        <ul class="nav-links" id="navLinks">
            <li><a href="<?= ADMIN_BASE ?>admindashboard.php">Dashboard</a></li>
            <li><a href="../services.php">Services</a></li>
            <!-- <li><a href="#">Handymen</a></li> -->
            <!-- <li><a href="#howwerkworks">How It Works</a></li>
            <li><a href="../contact.php">Contact</a></li> -->
            <li>
                <div class="profile-dropdown">
                    <span style="color:white;">Admin</span>
                    <img src="" alt="Admin" class="profile-img">
                    <div class="profile-menu">
                        <div class="profile-header">
                            <p class="profile-name">Admin User</p>
                            <p class="profile-email"><?php echo $deets['admin_email'];?></p>
                        </div>
                        <a href="<?= ADMIN_BASE ?>admindashboard.php"><i class="fas fa-user-circle me-2"></i> Profile</a>
                        <a href="#"><i class="fas fa-cog me-2"></i> Settings</a>
                        <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                    </div>
                </div>
            </li>
        </ul>
    </nav>