<?php
session_start();
require_once "classes/Admin.php";
require_once "adminguard.php";

$admin = new Admin;
$deets = $admin->fetch_admin_details($_SESSION['adminonline']);
$user = $admin->count_all_users();
$clients = $admin->count_clients_users();
$handy = $admin->count_handymen_users();
// Handle block handyman request
if (isset($_GET['block_handyman_id'])) {
    $userid = (int)$_GET['block_handyman_id'];
    if ($admin->block_handyman($userid)) {
        $_SESSION['success'] = "Handyman blocked successfully.";
    } else {
        $_SESSION['error'] = "Failed to block handyman.";
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?')); // redirect to avoid resubmission
    exit;
}

// Fetch all active handymen
$handymen = $admin->get_active_handymen();
?>



<?php

require_once "partials/header.php";


?>


    

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Column -->
        <div class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="sidebar-sticky pt-3">
                <h5 class="sidebar-heading px-3 mb-3">Admin Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="admindashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="all_registered_users.php">
                            <i class="bi bi-people me-2"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services_insert.php">
                            <i class="bi bi-tools me-2"></i> Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="all_handymen.php">
                            <i class="bi bi-person-workspace me-2"></i> Handymen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="all_bookings.php">
                            <i class="bi bi-calendar-check me-2"></i> Bookings
                        </a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cash-coin me-2"></i> Payments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-graph-up me-2"></i> Analytics
                        </a>
                    </li> -->
                    <li class="nav-item mt-3">
                        <a class="nav-link text-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content Column -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            <!-- Your existing dashboard content goes here -->
            <div class="container-fluid mt-5 pt-3">
                <!--  Dashboard Header -->
                
            <!-- Main Content -->
            <div class="container-fluid mt-4">
                <!-- Dashboard Header -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h2>Dashboard Overview</h2>
                        <p class="text-muted">Welcome back <?php echo "<span>". $deets['admin_fname']. " ".$deets['admin_lname'] ."</span>";?>! Here's your platform summary.</p>
                    </div>
                </div>
        
            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Total Users</h6>
                                    <h3><?php echo $user?></h3>
                                </div>
                                <i class="bi bi-people fs-3 text-primary"></i>
                            </div>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> 12% from last week</small>
                        </div>
                    </div>
                </div>
            
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Clients</h6>
                                        <h3><?php echo $clients?></h3>
                                    </div>
                                    <i class="bi bi-tools fs-3 text-primary"></i>
                                </div>
                                <small class="text-success"><i class="bi bi-arrow-up"></i> 5% from last week</small>
                            </div>
                        </div>
                    </div>
            
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Handymen</h6>
                                        <h3><?php echo $handy?></h3>
                                    </div>
                                    <i class="bi bi-person-workspace fs-3 text-primary"></i>
                                </div>
                                <small class="text-success"><i class="bi bi-arrow-up"></i> 8% from last week</small>
                            </div>
                        </div>
                    </div>
            
                <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Bookings</h6>
                                        <h3>642</h3>
                                    </div>
                                    <i class="bi bi-calendar-check fs-3 text-primary"></i>
                                </div>
                                <small class="text-danger"><i class="bi bi-arrow-down"></i> 3% from last week</small>
                            </div>
                        </div>
                    </div>
            </div>
                <div class="container mt-5">
    <h2>Active Handymen</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>UserID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Date Registered</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($handymen && count($handymen) > 0): ?>
            <?php foreach ($handymen as $handyman): ?>
                <tr>
                    <td><?= htmlspecialchars($handyman['userid']); ?></td>
                    <td><?= htmlspecialchars($handyman['user_fullname']); ?></td>
                    <td><?= htmlspecialchars($handyman['user_email']); ?></td>
                    <td><?= htmlspecialchars($handyman['user_pnumber']); ?></td>
                    <td><?= htmlspecialchars($handyman['date_reg']); ?></td>
                    <td>
                        <a href="?block_handyman_id=<?= $handyman['userid']; ?>" 
                           onclick="return confirm('Are you sure you want to block this handyman?');" 
                           class="btn btn-danger btn-sm">Block</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No active handymen found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
            </div> <!-- Close for main content column -->
        </div> <!-- Close for row -->
    </div> 
       
            
            
           
            
     <!-- Footer -->
    <?php
    
    require_once "partials/footer.php";
    
    ?>