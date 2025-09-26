<?php
session_start();
require_once "classes/User.php";
require_once "classes/Site.php";

// Verify BOTH id and type exist
if (!isset($_SESSION['useronline']['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['useronline']['type'] !== 'clients') {
    header("Location: login.php");
    exit();
}

$user = new User();
$site = new Site();

// Get client info
$client = $user->get_user_by_id($_SESSION['useronline']['id']);
$userid = $_SESSION['useronline']['id'];

// Get client ID
$client_id = $user->get_client_id($userid);
$has_profile = true;
if (!$client_id) {
    $has_profile = false;
}

// Fetch client's jobs
// Fetch client's jobs
$clientJobs = $site->get_client_jobs($client_id);

// Only proceed if we got an array (not false)
if (is_array($clientJobs)) {
    foreach ($clientJobs as &$job) {
        $job['applicants'] = $site->get_job_applicants($job['job_id']);
    }
    unset($job);
}

// foreach ($clientJobs as &$job) {
//     $job['applicants'] = $site->get_job_applicants($job['job_id']);
// }
// unset($job);

// Debug output
// echo '<pre>Client Jobs: ';
// var_dump($clientJobs);
// echo '</pre>';

// Check if client_id is valid
// echo '<pre>Client ID: ';
// var_dump($client_id);
// echo '</pre>';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="main.css">
    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <title>My Dashboard - Werk Client</title>
    <style>
        /* Dashboard Layout */
        .dashboard {
            display: flex;
            margin-top: 30px;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-right: 30px;
            height: fit-content;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 15px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: #2c3e50;
            text-decoration: none;
            padding: 10px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }

        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
        }

        .welcome-banner {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .welcome-banner h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .welcome-banner p {
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f39c12;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #e67e22;
        }

        /* Row/Column Layout */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }

        .col {
            flex: 1;
            min-width: 300px;
            padding: 0 15px;
            margin-bottom: 30px;
        }

        /* Service Cards */
        .service-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            height: 100%;
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .service-card p {
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        /* Active Requests */
        .requests-section {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .section-title {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title h2 {
            color: #2c3e50;
        }

        .request-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .request-info h3 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .request-info p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .request-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .status-pending {
            background-color: #fff4e6;
            color: #e67e22;
        }

        .status-confirmed {
            background-color: #e6f7ee;
            color: #27ae60;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                margin-right: 0;
                margin-bottom: 30px;
            }
        }

        @media (max-width: 768px) {
            .request-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .request-status {
                margin-top: 10px;
            }
        }

        /* Applicant styles */
        .applicants-section {
            margin-top: 15px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        .applicant-card {
            background-color: #f9f9f9;
            transition: all 0.3s;
        }

        .applicant-card:hover {
            background-color: #f1f1f1;
        }

        .applicant-actions {
            display: flex;
            gap: 10px;
        }

        .status-pending {
            background-color: #fff4e6;
            color: #e67e22;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 14px;
        }

        .status-in_progress {
            background-color: #e6f7ee;
            color: #27ae60;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 14px;
        }

        .status-completed {
            background-color: #e6f7ff;
            color: #2980b9;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- navbar section --> 
    <?php include "partials/header.php"; ?>

    <!-- Dashboard Content -->
    <div class="container dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="client_settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="my_jobs.php"><i class="fas fa-briefcase"></i> View My Jobs</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Welcome Banner -->
            <section class="welcome-banner">
                <?php if(isset($_SESSION['usermessage'])): ?>
                    <p class='alert alert-success'><?php echo $_SESSION['usermessage']; ?></p>
                    <?php unset($_SESSION['usermessage']); ?>
                <?php endif; ?>

                <?php if (!$has_profile): ?>
                    <div class="alert alert-warning">
                        <strong>Action Required:</strong> Please complete your <a href="client_settings.php" class="alert-link">profile</a> to post a job.
                    </div>
                <?php endif; ?>
                
                <h1>Welcome back, <?php echo htmlspecialchars($client['user_fullname']); ?>!</h1>
                <p>Here's what's happening with your service requests and appointments.</p>
                <a href="my_jobs.php" class="btn"><i class="fas fa-plus-circle"></i> View All My Jobs</a>
            </section>

            <!-- Services Section -->
            <section>
                <div class="row">
                    <div class="col">
                        <div class="service-card">
                            <h3>Create a Job</h3>
                            <p>Post your job request and get matched with skilled professionals in minutes.</p>
                            <a href="create_job.php" class="btn">Post a Job</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Active Requests -->
           <!-- Active Requests -->
<section class="requests-section">
    <div class="section-title">
        <h2>Your Active Requests</h2>
        <a href="my_jobs.php">View All</a>
    </div>

    <?php if (is_array($clientJobs) && count($clientJobs) > 0): ?>
      <?php foreach ($clientJobs as $job): ?>
    <div class="request-card">
        <div class="request-info">
            <h3><?php echo htmlspecialchars($job['job_title']); ?></h3>
            <p>Status: <span class="status-<?php echo strtolower($job['job_status']); ?>">
                <?php echo ucfirst($job['job_status']); ?>
            </span></p>
            
            <?php if (!empty($job['applicants'])): ?>
                <div class="applicants-section mt-3">
                    <h5>Applicants (<?php echo count($job['applicants']); ?>)</h5>
                    <?php foreach ($job['applicants'] as $applicant): ?>
                        <div class="applicant-card p-3 mb-2 border rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6><?php echo htmlspecialchars($applicant['handyman_name']); ?></h6>
                                    <p class="mb-1">
                                        <i class="fas fa-tools"></i> 
                                        <?php echo htmlspecialchars($applicant['services_name']); ?>
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-phone"></i> 
                                        <?php echo htmlspecialchars($applicant['handyman_phone']); ?>
                                    </p>
                                </div>
                                <div class="applicant-actions">
                                    <?php 
                                    $applicantStatus = $applicant['status'] ?? 'pending';
                                    $jobStatus = $job['job_status'];
                                    
                                    if ($jobStatus === 'hired'): ?>
                                        <?php if ($applicantStatus === 'accepted' || $job['handyman_id'] == $applicant['handyman_id']): ?>
                                            <span class="badge bg-success">Hired</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Declined</span>
                                        <?php endif; ?>
                                    
                                    <?php elseif ($applicantStatus === 'pending'): ?>
                                        <button class="btn btn-sm btn-success accept-btn" 
                                                data-job-id="<?php echo $job['job_id']; ?>"
                                                data-handyman-id="<?php echo $applicant['handyman_id']; ?>">
                                            <i class="fas fa-check"></i> Accept
                                        </button>
                                        <button class="btn btn-sm btn-danger decline-btn" 
                                                data-job-id="<?php echo $job['job_id']; ?>"
                                                data-handyman-id="<?php echo $applicant['handyman_id']; ?>">
                                            <i class="fas fa-times"></i> Decline
                                        </button>
                                    
                                    <?php elseif ($applicantStatus === 'declined'): ?>
                                        <span class="badge bg-secondary">Declined</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted mt-2">No applicants yet</p>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">You haven't created any job requests yet.</div>
    <?php endif; ?>
</section>
            <!-- Recommended Handymen -->
           
        </main>
    </div>

    <!-- Footer -->
    <?php include "partials/footer.php"; ?>
    
    <script src="assets/jquery-3.7.1.min.js"></script>
    <script>
    $(document).ready(function() {
        // Handle accept application
        $(document).on('click', '.accept-btn', function() {
            const jobId = $(this).data('job-id');
            const handymanId = $(this).data('handyman-id');
            const button = $(this);
            
            if (confirm('Are you sure you want to hire this handyman?')) {
                $.ajax({
                    url: 'process/accept_application.php',
                    type: 'POST',
                    data: {
                        job_id: jobId,
                        handyman_id: handymanId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Reload the page to show updated status
                            location.reload();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('Error processing your request');
                    }
                });
            }
        });

        // Handle decline application
       // Handle decline application
$(document).on('click', '.decline-btn', function() {
    const jobId = $(this).data('job-id');
    const handymanId = $(this).data('handyman-id');
    const button = $(this);
    
    if (confirm('Are you sure you want to decline this application?')) {
        $.ajax({
            url: 'process/decline_application.php',
            type: 'POST',
            data: {
                job_id: jobId,
                handyman_id: handymanId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Find the specific applicant card and update it
                    const applicantCard = button.closest('.applicant-card');
                    applicantCard.find('.applicant-actions').html(
                        '<span class="badge bg-secondary">Declined</span>'
                    );
                    
                    // Show success message
                    alert('Application declined successfully');
                    
                    // Optional: Reload the page after 2 seconds to see all changes
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Error processing your request');
            }
        });
    }
});
    });
    </script>
</body>
</html>