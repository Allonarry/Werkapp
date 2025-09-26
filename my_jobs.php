<?php
session_start();
require_once "classes/User.php";
require_once "classes/Site.php";

// Verify user is logged in and is a client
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

// Fetch all jobs for this client
$clientJobs = $site->get_client_jobs($client_id);

// Get applicants for each job
if (is_array($clientJobs)) {
    foreach ($clientJobs as &$job) {
        $job['applicants'] = $site->get_job_applicants($job['job_id']);
    }
    unset($job);
}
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
         :root {
            --primary-color: #f39c12;
            --primary-hover: #e67e22;
            --secondary-color: #2c3e50;
            --light-gray: #f8f9fa;
            --medium-gray: #7f8c8d;
            --dark-gray: #343a40;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
            --border-radius: 8px;
            --box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            --transition: all 0.3s ease;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--secondary-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Dashboard Layout */
        .dashboard-container {
            padding: 2rem 0;
        }
        
        .dashboard {
            display: flex;
            gap: 2rem;
            margin-top: 1.5rem;
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background-color: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
            height: fit-content;
            position: sticky;
            top: 1.5rem;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 0.75rem;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: var(--secondary-color);
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: rgba(243, 156, 18, 0.1);
            color: var(--primary-color);
        }
        
        .sidebar-menu i {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .page-header h1 {
            margin-bottom: 0;
            color: var(--secondary-color);
            font-weight: 600;
        }
        
        /* Job Cards */
        .job-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-left: 4px solid var(--primary-color);
        }
        
        .job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .job-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        
        .job-desc {
            color: var(--medium-gray);
            margin-bottom: 1rem;
        }
        
        .job-meta {
            display: flex;
            align-items: center;
            color: var(--medium-gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .job-meta i {
            margin-right: 0.5rem;
        }
        
        .job-status {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-hired {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-declined {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-completed {
            background-color: #e2e3e5;
            color: #383d41;
        }
        
        /* Applicants Section */
        .applicants-section {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #eee;
        }
        
        .applicants-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--secondary-color);
        }
        
        .applicant-count {
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            padding: 0.2rem 0.6rem;
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }
        
        .applicant-card {
            background-color: var(--light-gray);
            border-radius: var(--border-radius);
            padding: 1.25rem;
            margin-bottom: 1rem;
            transition: var(--transition);
        }
        
        .applicant-card:hover {
            background-color: #e9ecef;
        }
        
        .applicant-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .applicant-details h6 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }
        
        .applicant-details p {
            margin-bottom: 0.25rem;
            color: var(--medium-gray);
            font-size: 0.9rem;
        }
        
        .applicant-details i {
            margin-right: 0.5rem;
            width: 16px;
            text-align: center;
        }
        
        .applicant-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.8rem;
        }
        
        .no-applicants {
            color: var(--medium-gray);
            font-style: italic;
            padding: 1rem 0;
        }
        
        .no-jobs {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--box-shadow);
        }
        
        .no-jobs-icon {
            font-size: 3rem;
            color: var(--medium-gray);
            margin-bottom: 1rem;
        }
        
        .no-jobs h3 {
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        
        .no-jobs p {
            color: var(--medium-gray);
            margin-bottom: 1.5rem;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .dashboard {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                position: static;
                margin-bottom: 1.5rem;
            }
        }
        
        @media (max-width: 576px) {
            .applicant-info {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .applicant-actions {
                margin-top: 1rem;
                width: 100%;
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>
    <!-- navbar section --> 
    <?php include "partials/header.php"; ?>

    <!-- Dashboard Content -->
    <div class="container dashboard-container">
        <div class="dashboard">
            <!-- Sidebar -->
            <aside class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="clients_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="my_jobs.php" class="active"><i class="fas fa-briefcase"></i> My Jobs</a></li>
                    <li><a href="create_job.php"><i class="fas fa-plus-circle"></i> Create Job</a></li>
                    <li><a href="client_settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="main-content">
                <div class="page-header">
                    <h1>My Job Posts</h1>
                    <a href="create_job.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create New Job
                    </a>
                </div>

                <?php if (empty($clientJobs)): ?>
                    <div class="no-jobs">
                        <div class="no-jobs-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h3>No Jobs Found</h3>
                        <p>You haven't created any jobs yet. Post your first job and find skilled professionals.</p>
                        <a href="create_job.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Job
                        </a>
                    </div>
                <?php else: ?>
                    <div class="jobs-list">
                        <?php foreach ($clientJobs as $job): ?>
                            <div class="job-card">
                                <div class="job-header">
                                    <div>
                                        <h3 class="job-title"><?= htmlspecialchars($job['job_title']) ?></h3>
                                        <p class="job-desc"><?= htmlspecialchars($job['job_desc']) ?></p>
                                        <div class="job-meta">
                                            <span><i class="far fa-calendar-alt"></i> 
                                                <?= date('M j, Y g:i A', strtotime($job['schedule_time'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <span class="job-status status-<?= strtolower($job['job_status']) ?>">
                                        <?= ucfirst($job['job_status']) ?>
                                    </span>
                                </div>

                                <div class="applicants-section">
                                    <h5 class="applicants-title">
                                        Applicants 
                                        <span class="applicant-count"><?= count($job['applicants']) ?></span>
                                    </h5>
                                    
                                    <?php if (!empty($job['applicants'])): ?>
                                        <?php foreach ($job['applicants'] as $applicant): ?>
                                            <div class="applicant-card">
                                                <div class="applicant-info">
                                                    <div class="applicant-details">
                                                        <h6><?= htmlspecialchars($applicant['handyman_name'] ?? '') ?></h6>
                                                        <p>
                                                            <i class="fas fa-tools"></i> 
                                                            <?= htmlspecialchars($applicant['services_name'] ?? 'No service specified') ?>
                                                        </p>
                                                        <p>
                                                            <i class="fas fa-phone"></i> 
                                                            <?= htmlspecialchars($applicant['handyman_phone'] ?? '') ?>
                                                        </p>
                                                    </div>
                                                    <div class="applicant-actions">
                                                        <?php if ($job['job_status'] === 'pending' && ($applicant['status'] ?? '') === 'pending'): ?>
                                                            <button class="btn btn-sm btn-success accept-btn" 
                                                                data-job-id="<?= $job['job_id'] ?>" 
                                                                data-handyman-id="<?= $applicant['handyman_id'] ?>">
                                                                <i class="fas fa-check"></i> Accept
                                                            </button>
                                                            <button class="btn btn-sm btn-danger decline-btn" 
                                                                data-job-id="<?= $job['job_id'] ?>" 
                                                                data-handyman-id="<?= $applicant['handyman_id'] ?>">
                                                                <i class="fas fa-times"></i> Decline
                                                            </button>
                                                        <?php elseif (($applicant['status'] ?? '') === 'accepted' || $job['handyman_id'] == $applicant['handyman_id']): ?>
                                                            <span class="badge bg-success">Hired</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Not Selected</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="no-applicants">No applicants yet</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <?php include "partials/footer.php"; ?>
     <script src="assets/jquery-3.7.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
    $(document).ready(function() {
        // Handle accept application
        $(document).on('click', '.accept-btn', function() {
            const jobId = $(this).data('job-id');
            const handymanId = $(this).data('handyman-id');
            
            if (confirm('Are you sure you want to hire this handyman?')) {
                $.ajax({
                    url: 'process/accept_application.php',
                    type: 'POST',
                    data: { job_id: jobId, handyman_id: handymanId },
                    success: function() {
                        location.reload();
                    },
                    error: function() {
                        alert('Error processing your request');
                    }
                });
            }
        });

        // Handle decline application
        $(document).on('click', '.decline-btn', function() {
            const jobId = $(this).data('job-id');
            const handymanId = $(this).data('handyman-id');
            
            if (confirm('Are you sure you want to decline this application?')) {
                $.ajax({
                    url: 'process/decline_application.php',
                    type: 'POST',
                    data: { job_id: jobId, handyman_id: handymanId },
                    success: function() {
                        location.reload();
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