<?php
$profilePicture = $_SESSION['useronline']['profile_picture'] ?? '';
$hasProfilePic = !empty($profilePicture) && file_exists(__DIR__ . '/../uploads/' . $profilePicture);
$imagePath = $hasProfilePic 
    ? '/werk_app/uploads/' . $profilePicture 
    : '/werk_app/images/profile.jpg';

?>






<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand logo" href="index.php">Werk.</a>
        <button class="navbar-toggler menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">&#9776;</span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto nav-links">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="jobs.php">Jobs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="services.php">Services</a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link" href="#">Handymen</a>
                </li> -->
                <!-- <li class="nav-item">
                    <a class="nav-link" href="#howwerkworks">How It Works</a>
                </li> -->
                <?php
                    if(!isset($_SESSION['useronline'])){ 
                ?>
                <li class="nav-item">
                    <a href="login.php" class="btn btn-outline-light login">Log In</a>
                </li>
                <li class="nav-item">
                    <a href="signup.php" class="btn btn-warning signup">Sign Up</a>
                </li>
                    <?php
                    }else{
                    ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                       <?php if ($hasProfilePic){ ?>
                        <img src="<?php echo $imagePath; ?>" alt="Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                    <?php }else{ ?>
                        <img src="/werk_app/images/profile.jpg" alt="Default Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                    <?php }; ?>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item" href="<?php 
                                echo ($_SESSION['useronline']['type'] == 'clients') 
                                    ? 'clients_dashboard.php' 
                                    : 'handyman_dashboard.php';
                            ?>">Profile</a>
                        </li>
                        <li><a class="dropdown-item" href="<?php 
                                echo ($_SESSION['useronline']['type'] == 'clients') 
                                    ? 'client_settings.php' 
                                    : 'handyman_settings.php';
                            ?>">Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
                <?php
                    }
                ?>
            </ul>
        </div>
    </div>
</nav>