<?php
session_start();
require_once "classes/Admin.php";
require_once "adminguard.php";
$admin1 = new Admin;
$deets = $admin1->fetch_admin_details($_SESSION['adminonline']);
$reguser = $admin1->get_last_registered_user();
$users = $admin1->count_all_users();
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
                        <a class="nav-link active" href="#">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="all_registered_users.php">
                            <i class="bi bi-people me-2"></i>All Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services_insert.php">
                            <i class="bi bi-tools me-2"></i>Add New Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="all_handymen.php">
                            <i class="bi bi-person-workspace me-2"></i> Handymen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="edit_services.php">
                            <i class="bi bi-calendar-check me-2"></i> Edit Services
                        </a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cash-coin me-2"></i> Payments
                        </a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="all_bookings.php">
                            <i class="bi bi-graph-up me-2"></i> Bookings
                        </a>
                    </li>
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
                                    <h3><?php echo $users?></h3>
                                </div>
                                <i class="bi bi-people fs-3 text-primary"></i>
                            </div>
                            <?php
                                // Example: Fetch last week's user count for dynamic calculation
                                $last_week_users = $admin1->count_all_users_last_week();
                                $user_growth = $users - $last_week_users;
                                $user_growth_percent = $last_week_users > 0 ? round(($user_growth / $last_week_users) * 100, 1) : 0;
                                $growth_icon = $user_growth_percent >= 0 ? 'bi-arrow-up text-success' : 'bi-arrow-down text-danger';
                                $growth_text = $user_growth_percent >= 0 ? 'success' : 'danger';
                            ?>
                            <small class="text-<?php echo $growth_text; ?>">
                                <i class="bi <?php echo $growth_icon; ?>"></i>
                                <?php echo abs($user_growth_percent); ?>% from last week
                            </small>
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
                                <?php
                                    // Fetch last week's clients count for dynamic calculation
                                    $last_week_clients = $admin1->count_clients_users_last_week();
                                    $clients_growth = $clients - $last_week_clients;
                                    // If last week was 0, show 100% if there are clients, else 0%
                                    if ($last_week_clients == 0) {
                                        $clients_growth_percent = $clients > 0 ? 100 : 0;
                                    } else {
                                        // Cap growth at 100% if last week was not zero
                                        $clients_growth_percent = round(($clients_growth / $last_week_clients) * 100, 1);
                                        if ($clients_growth_percent > 100) {
                                            $clients_growth_percent = 100;
                                        }
                                    }
                                    $clients_growth_icon = $clients_growth_percent >= 0 ? 'bi-arrow-up text-success' : 'bi-arrow-down text-danger';
                                    $clients_growth_text = $clients_growth_percent >= 0 ? 'success' : 'danger';
                                ?>
                                <small class="text-<?php echo $clients_growth_text; ?>">
                                    <i class="bi <?php echo $clients_growth_icon; ?>"></i>
                                    <?php echo abs($clients_growth_percent); ?>% from last week
                                </small>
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
                                <?php
                                    // Fetch last week's handymen count for dynamic calculation
                                    $last_week_handymen = $admin1->count_handymen_users_last_week();
                                    $handymen_growth = $handymen - $last_week_handymen;
                                    $handymen_growth_percent = $last_week_handymen > 0 ? round(($handymen_growth / $last_week_handymen) * 100, 1) : 0;
                                    $handymen_growth_icon = $handymen_growth_percent >= 0 ? 'bi-arrow-up text-success' : 'bi-arrow-down text-danger';
                                    $handymen_growth_text = $handymen_growth_percent >= 0 ? 'success' : 'danger';
                                ?>
                                <small class="text-<?php echo $handymen_growth_text; ?>">
                                    <i class="bi <?php echo $handymen_growth_icon; ?>"></i>
                                    <?php echo abs($handymen_growth_percent); ?>% from last week
                                </small>
                            </div>
                        </div>
                    </div>
            
                <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <?php
                                    // Example: Fetch last week's bookings count for dynamic calculation
                                    $last_week_bookings = $admin1->count_bookings_last_week();
                                    $current_bookings = count($all_bookings);
                                    $booking_growth = $current_bookings - $last_week_bookings;
                                    $booking_growth_percent = $last_week_bookings > 0 ? round(($booking_growth / $last_week_bookings) * 100, 1) : 0;
                                    $booking_growth_icon = $booking_growth_percent >= 0 ? 'bi-arrow-up text-success' : 'bi-arrow-down text-danger';
                                    $booking_growth_text = $booking_growth_percent >= 0 ? 'success' : 'danger';
                                ?>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Bookings</h6>
                                        <h3><?php echo $current_bookings; ?></h3>
                                    </div>
                                    <i class="bi bi-calendar-check fs-3 text-primary"></i>
                                </div>
                                <small class="text-<?php echo $booking_growth_text; ?>">
                                    <i class="bi <?php echo $booking_growth_icon; ?>"></i>
                                    <?php echo abs($booking_growth_percent); ?>% from last week
                                </small>
                            </div>
                        </div>
                    </div>
            </div>
        
                <!-- Bookings Table -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">Recent Bookings</h5>
                                    <div>
                                        <a href="all_bookings.php" class="btn btn-primary btn-sm">View All Bookings</a>
                                    </div>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Clients</th>
                                                <th>Handyman</th>
                                                <th>Service</th>
                                                <th>Date & Time</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                     <?php foreach ($all_bookings as $booking): ?>
                                            <tr>
                                                <td>#WK-<?php echo str_pad($booking['job_id'], 3, '0', STR_PAD_LEFT); ?></td>
                                                <td><?php echo htmlspecialchars($booking['client_name'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($booking['handyman_name'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($booking['service_name'] ?? ''); ?></td>

                                                <td><?php echo date("Y-m-d h:i A", strtotime($booking['schedule_time'])); ?></td>
                                                <td>
                                                    <?php
                                                        $statusClass = match(strtolower($booking['job_status'])) {
                                                            'completed' => 'success',
                                                            'pending' => 'warning',
                                                            'cancelled' => 'danger',
                                                            default => 'secondary',
                                                        };
                                                    ?>
                                                    <span class="badge bg-<?php echo $statusClass; ?> rounded-pill">
                                                        <?php echo ucfirst($booking['job_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="booking_details.php?id=<?php echo $booking['job_id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                                </td>
                                            </tr>
                                    <?php endforeach; ?>

                                           
                                        </tbody>
                                    </table>
                                </div>
                    </div>
                </div>
            </div>
         </div>
        
            <!-- Recent Activity -->
                        <!-- Recent Activity -->
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Recent Activity</h5>
                            
                            <div class="activity-item">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="bi bi-person-plus fs-4 text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong>New user registration</strong>
                                        <p class="mb-1"><?php echo $reguser['user_fullname'];?> signed up as a <?php echo $reguser['user_type']?></p>
                                        <small class="text-muted"><?php echo date($reguser['date_reg'])?></small>
                                    </div>
                                    <div>
                                        <a href="all_registered_users.php" class="btn btn-sm btn-outline-primary">View</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="bi bi-tools fs-4 text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong>New service added</strong>
                                        <p class="mb-1">Emergency plumbing service</p>
                                        <small class="text-muted">1 hour ago</small>
                                    </div>
                                    <div>
                                        <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="bi bi-check-circle fs-4 text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong>Booking completed</strong>
                                        <p class="mb-1">Sarah Johnson - Electrical services</p>
                                        <small class="text-muted">3 hours ago</small>
                                    </div>
                                    <div>
                                        <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
            
            <!-- Quick Stats -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Stats</h5>
                        
                        <div class="mb-3">
                            <h6>Bookings This Week</h6>
                            <small class="text-muted">65% of weekly target</small>
                        </div>
                        
                        <div class="mb-3">
                            <h6>New Users</h6>
                            <small class="text-muted">45% increase this month</small>
                        </div>
                        
                        <div class="mb-3">
                            <h6>Revenue</h6>
                            <small class="text-muted">₦1,245,000 this month</small>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            </div>
                
            </div>
        </div>
    </div>

     <!-- Footer -->
    <?php
    
    require_once "partials/footer.php";
    
    ?>