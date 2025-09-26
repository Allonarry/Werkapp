<?php
session_start();
require_once "classes/Admin.php";
require_once "adminguard.php";
$admin1 = new Admin;
$deets = $admin1->fetch_admin_details($_SESSION['adminonline']);
$users = $admin1->get_all_registered_users();
$user = $admin1->count_all_users();
$clients = $admin1->count_clients_users();
$handymen = $admin1->count_handymen_users();
$all_bookings = $admin1->get_all_bookings_with_details();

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
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="all_registered_users.php">
                            <i class="bi bi-people me-2"></i> Users
                        </a>
                    </li> -->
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
                                        <h3><?php echo $handymen?></h3>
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
        
                <!-- Bookings Table -->
             <!-- Bookings Table -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">All Bookings</h5>
                    <div>
                        <button class="btn btn-sm btn-outline-primary">View All</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Client Name</th>
                                <th>Service</th>
                                <th>Handyman</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $counter = 1;
                            if ($all_bookings && count($all_bookings) > 0) {
                                foreach ($all_bookings as $booking) {
                                    // Choose a bootstrap badge based on status
                                    $statusBadge = '';
                                    switch (strtolower($booking['job_status'])) {
                                        case 'pending':
                                            $statusBadge = '<span class="badge bg-warning text-dark">Pending</span>';
                                            break;
                                        case 'in progress':
                                            $statusBadge = '<span class="badge bg-info text-dark">In Progress</span>';
                                            break;
                                        case 'completed':
                                            $statusBadge = '<span class="badge bg-success">Completed</span>';
                                            break;
                                        case 'declined':
                                            $statusBadge = '<span class="badge bg-danger">Declined</span>';
                                            break;
                                        default:
                                            $statusBadge = '<span class="badge bg-secondary">' . htmlspecialchars($booking['job_status']) . '</span>';
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><?php echo htmlspecialchars($booking['client_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['handyman_name'] ?? '—'); ?></td>
                                        <td><?php echo date("M d, Y h:i A", strtotime($booking['schedule_time'])); ?></td>
                                        <td><?php echo $statusBadge; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No bookings found</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
 <!-- Close for bookings table row -->
            </div> <!-- Close for main content column -->
        </div> <!-- Close for row -->
    </div> 
       
            
            
           

     <!-- Footer -->
    <?php
    
    require_once "partials/footer.php";
    
    ?>