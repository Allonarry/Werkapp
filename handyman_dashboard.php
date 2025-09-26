<?php
session_start();
require_once "classes/User.php";
require_once "classes/Site.php";


$user = new User();
$site = new Site();

// Verify BOTH id and type exist
if (!isset($_SESSION['useronline']['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['useronline']['type'] !== 'handyman') {
    header("Location: login.php");
    exit();
}



// Get handyman data with profile info
$handyman = $user->get_handyman_profile($_SESSION['useronline']['id']);

// Get state and LGA names if they exist
if (isset($handyman['state_id']) && $handyman['state_id'] !== '') {
    $state = $site->get_state_by_id($handyman['state_id']);
    $handyman['state_name'] = isset($state['state']) ? $state['state'] : '';
}

if (isset($handyman['lga_id']) && $handyman['lga_id'] !== '') {
    $lga = $site->get_lga_by_id($handyman['lga_id']);
    $handyman['lga_name'] = isset($lga['local_govt']) ? $lga['local_govt'] : '';
}

// Get services if handyman has selected any
if (isset($handyman['id_services']) && $handyman['id_services'] !== '') {
    $services = $site->get_service_by_id($handyman['id_services']);
    $handyman['service_name'] = isset($services['services_name']) ? $services['services_name'] : '';
}

// Handle profile picture path
$profilePicture = (isset($handyman['profile_picture']) && $handyman['profile_picture'] !== '') 
    ? 'uploads/' . $handyman['profile_picture'] 
    : 'images/profile.jpg';


$missingFields = [];// validating if profile is not set...saving missing info in it to display what is not set

if (!isset($handyman['service_name']) || $handyman['service_name'] === '') {
    $missingFields[] = 'service category';
}

if (!isset($handyman['bio']) || $handyman['bio'] === '') {
    $missingFields[] = 'bio';
}

if (!isset($handyman['profile_picture']) || $handyman['profile_picture'] === '' || $handyman['profile_picture'] === 'profile.jpg') {
    $missingFields[] = 'profile picture';
}

if (!isset($handyman['state_id']) || !isset($handyman['lga_id']) || $handyman['state_id'] === '' || $handyman['lga_id'] === '') {
    $missingFields[] = 'location';
}

$profileComplete = empty($missingFields);

$appliedJobs = $site->get_handyman_applications($_SESSION['useronline']['id']);


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="main.css">
    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <title>My Dashboard - Werk Handyman</title>
    <style>
       .profile-main {
    padding: 40px 0;
    background-color: #f5f5f5;
}

/* Profile Section */
.profile-card {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    padding: 30px;
    margin-bottom: 30px;
}

.profile-header {
    display: flex;
    gap: 30px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.profile-image {
    flex: 0 0 200px;
    text-align: center;
}

.profile-image img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
    border: 3px solid #f39c12;
}

.edit-profile {
    width: 100%;
}

.profile-info h1 {
    font-size: 28px;
    margin-bottom: 10px;
    color: #2c3e50;
}

.specialty {
    color: #7f8c8d;
    margin-bottom: 10px;
    font-size: 18px;
}

.rating {
    margin-bottom: 15px;
}

.stars {
    color: #f39c12;
    margin-right: 10px;
}

.location, .contact-info p {
    margin-bottom: 8px;
    color: #555;
    display: flex;
    align-items: center;
    gap: 8px;
}

.profile-details {
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.about-section, .skills-section {
    margin-bottom: 25px;
}

.about-section h2, .skills-section h2 {
    font-size: 22px;
    margin-bottom: 15px;
    color: #2c3e50;
}

.skills-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.skill {
    background-color: #ecf0f1;
    color: #7f8c8d;
    padding: 5px 15px;
    border-radius: 4px;
    font-size: 14px;
}

/* Jobs Section */
.jobs-section {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    padding: 30px;
}

.section-title {
    text-align: center;
    margin-bottom: 40px;
}

.section-title h2 {
    font-size: 32px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.section-title p {
    color: #7f8c8d;
    max-width: 700px;
    margin: 0 auto;
}

.jobs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.job-card {
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.job-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.job-header h3 {
    font-size: 18px;
    color: #2c3e50;
}

.job-price {
    font-weight: bold;
    color: #27ae60;
}

.job-description {
    color: #555;
    margin-bottom: 15px;
    line-height: 1.5;
}

.job-details {
    display: flex;
    justify-content: space-between;
    color: #7f8c8d;
    font-size: 14px;
    margin-bottom: 20px;
}

.job-details span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.apply-btn {
    width: 100%;
}

.badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 14px;
    color: white;
}

.bg-success {
    background-color: #28a745;
}

.bg-danger {
    background-color: #dc3545;
}

.bg-warning {
    background-color: #ffc107;
    color: #212529;
}
/* Add to your existing CSS */
.client-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin-top: 15px;
}

.client-info p {
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.client-info p:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.client-info strong {
    color: #2c3e50;
    width: 100px;
    display: inline-block;
}

.btn-success {
    transition: all 0.3s;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
/* Responsive Design */
@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .profile-info {
        text-align: center;
    }
    
    .contact-info {
        justify-content: center;
    }
    
    .jobs-grid {
        grid-template-columns: 1fr;
    }
}
   .view-all-container {
    text-align: center;
    margin-top: 30px;
}

.view-all-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border: 1px solid #f39c12;
    color: #f39c12;
    background-color: transparent;
    transition: all 0.3s;
}

.view-all-btn:hover {
    background-color: #f39c12;
    color: white;
    text-decoration: none;
}     
    </style>
</head>
<body>
     
        <!-- navbar section --> 
         <?php
             include "partials/header.php";
    
        ?>


        <!-- Dashboard Content -->
    
    <!-- Insert this between your header and footer -->
<main class="profile-main">
    <div class="container">
        <!-- Profile Section -->
        <section class="profile-section">
            <?php if (!$profileComplete){ ?>
                <div class="alert alert-warning">
                    Please complete your profile. Missing: <?php echo implode(', ', $missingFields); ?>.
                    <a href="handyman_settings.php">Update now</a>
                </div>
            <?php }; ?>
            <div class="profile-card">

                 <?php
                        if(isset($_SESSION['usermessage'])){
                        echo "<p class='alert alert-success'>".$_SESSION['usermessage']."</p>";
                        unset($_SESSION['usermessage']);
                        }
                    ?>

                <div class="profile-header">
                        <div class="profile-image">
                                <?php if ($hasProfilePic){ ?>
                                <img src="<?php echo $imagePath; ?>">
                            <?php }else{ ?>
                                <img src="/werk_app/images/profile.jpg" alt="Default Profile" >
                            <?php }; ?>
                    <a href="handyman_settings.php"><button class="btn btn-primary edit-profile">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button></a>
                </div>
        <div class="profile-info">
                        <h1><?php echo htmlspecialchars($handyman['user_fullname']); ?></h1>
                        <?php if (!empty($handyman['service_name'])): ?>
                            <p class="specialty"><i class="fas fa-tools"></i> <?php echo htmlspecialchars($handyman['service_name']); ?></p>
                        <?php endif; ?>
                                    <!-- <div class="rating">
                                        <span class="stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </span>
                                        <span>(24 reviews)</span>
                                    </div> -->
                                    <?php if (!empty($handyman['state_name']) || !empty($handyman['lga_name'])): ?>
                            <p class="location">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php 
                                    echo htmlspecialchars(
                                        (!empty($handyman['state_name']) ? $handyman['state_name'] : '') .
                                        (!empty($handyman['lga_name']) ? ', ' . $handyman['lga_name'] : '')
                                    ); 
                                ?>
                            </p>
                        <?php endif; ?>
                        <div class="contact-info">
                            <p><i class="fas fa-phone"></i>  <?php echo $handyman['user_pnumber'];?></p>
                            <p><i class="fas fa-envelope"></i>  <?php echo $handyman['user_email'];?></p>
                        </div>
                    </div>
                </div>

                <div class="profile-details">
                    <div class="about-section">
                        <h2>About Me</h2>
                            <p><?php if (isset($handyman['bio']) && $handyman['bio'] !== ''): ?><p>
                            <?php echo nl2br(htmlspecialchars($handyman['bio'])); ?></p>
                            <?php else: ?>
                                <p class="text-muted">No bio information available. <a href="handyman_settings.php">Add your bio</a>.</p>
                            <?php endif; ?>
                    </div>

                    <div class="skills-section">
                        <h2>My Skills</h2>
                        <div class="skills-grid">
                            <?php if (isset($handyman['service_name']) && $handyman['service_name'] !== ''): ?>
                            <span class="skill"><?php echo htmlspecialchars($handyman['service_name']); ?></span>
                            <?php else: ?>
                                <span class="skill text-muted">No services selected</span>
                            <?php endif; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Applied Jobs Section -->
    <!-- Applied Jobs Section -->
<section class="jobs-section mt-5">
    <div class="section-title">
        <h2>Your Job Applications</h2>
        <p>View the status of jobs you've applied for</p>
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs" id="applicationTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-applications" type="button" role="tab">Pending</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="accepted-tab" data-bs-toggle="tab" data-bs-target="#accepted-applications" type="button" role="tab">Accepted</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="declined-tab" data-bs-toggle="tab" data-bs-target="#declined-applications" type="button" role="tab">Declined</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content p-3 border border-top-0" id="applicationTabsContent">
        <?php
        // Categorize applications
        $pendingApplications = [];
        $acceptedApplications = [];
        $declinedApplications = [];
        
        foreach ($appliedJobs as $application) {
            $status = strtolower($application['status'] ?? 'pending');
            
            if ($status === 'accepted') {
                $acceptedApplications[] = $application;
            } elseif ($status === 'declined') {
                $declinedApplications[] = $application;
            } else {
                $pendingApplications[] = $application;
            }
        }
        ?>

        <!-- Pending Applications Tab -->
        <div class="tab-pane fade show active" id="pending-applications" role="tabpanel" aria-labelledby="pending-tab">
            <?php if (!empty($pendingApplications)): ?>
                <div class="jobs-grid">
                    <?php foreach ($pendingApplications as $application): ?>
                        <?php include 'partials/handyman_application_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No pending job applications. <a href="jobs.php">Browse available jobs</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Accepted Applications Tab -->
        <div class="tab-pane fade" id="accepted-applications" role="tabpanel" aria-labelledby="accepted-tab">
            <?php if (!empty($acceptedApplications)): ?>
                <div class="jobs-grid">
                    <?php foreach ($acceptedApplications as $application): ?>
                        <?php include 'partials/handyman_application_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No accepted job applications yet.
                </div>
            <?php endif; ?>
        </div>

        <!-- Declined Applications Tab -->
        <div class="tab-pane fade" id="declined-applications" role="tabpanel" aria-labelledby="declined-tab">
            <?php if (!empty($declinedApplications)): ?>
                <div class="jobs-grid">
                    <?php foreach ($declinedApplications as $application): ?>
                        <?php include 'partials/handyman_application_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No declined job applications.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

        <!-- Available Jobs Section -->
        <section class="jobs-section">
            <div class="section-title">
                <h2>Available Jobs Near You</h2>
                <p>Find and apply for jobs that match your skills</p>
            </div>

            <div class="jobs-grid">
                <!-- Job Card 1 -->
                <div class="job-card">
                    <div class="job-header">
                        <h3>Kitchen Cabinet Installation</h3>
                        <span class="job-price">₦15000</span>
                    </div>
                    <p class="job-description">Need help installing new kitchen cabinets in a small apartment. All materials provided.</p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> 2 miles away</span>
                        <span><i class="fas fa-calendar-alt"></i> Flexible timing</span>
                    </div>
                    <button class="btn btn-primary apply-btn">Apply for Job</button>
                </div>

                <!-- Job Card 2 -->
                <div class="job-card">
                    <div class="job-header">
                        <h3>Electrical Outlet Replacement</h3>
                        <span class="job-price">₦15000</span>
                    </div>
                    <p class="job-description">Need to replace 5 old electrical outlets in my home. Must be licensed electrician.</p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> 5 miles away</span>
                        <span><i class="fas fa-calendar-alt"></i> Weekend preferred</span>
                    </div>
                    <button class="btn btn-primary apply-btn">Apply for Job</button>
                </div>

                <!-- Job Card 3 -->
                <div class="job-card">
                    <div class="job-header">
                        <h3>Deck Repair</h3>
                        <span class="job-price">₦15000</span>
                    </div>
                    <p class="job-description">Wooden deck needs repair and staining. Approximately 200 sq ft.</p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> 3 miles away</span>
                        <span><i class="fas fa-calendar-alt"></i> Next week</span>
                    </div>
                    <button class="btn btn-primary apply-btn">Apply for Job</button>
                </div>
            </div>
            <div class="view-all-container">
                <a href="jobs.php" class="btn btn-outline view-all-btn">
                    View All Jobs <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </section>
    </div>
</main>
       
<!-- Required Bootstrap JS -->
   <!-- Add this modal at the bottom of your HTML, just before the closing body tag -->
    <div class="modal fade" id="clientDetailsModal" tabindex="-1" aria-labelledby="clientDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clientDetailsModalLabel">Client Contact Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-success mb-3">
                    <i class="fas fa-check-circle"></i> Job accepted! Please contact the client to arrange the work details.
                </div>
                <div class="client-info">
                    <p><strong>Job Title:</strong> <span id="modalJobTitle"></span></p>
                    <p><strong>Client Name:</strong> <span id="clientName"></span></p>
                    <p><strong>Phone:</strong> <span id="clientPhone"></span></p>
                    <p><strong>Email:</strong> <span id="clientEmail"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary" id="callClientBtn"><i class="fas fa-phone"></i> Call Client</a>
                <a href="#" class="btn btn-success" id="emailClientBtn"><i class="fas fa-envelope"></i> Email Client</a>
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
     <?php
        include "partials/footer.php";
    
        ?>
      
    <script src="assets/jquery-3.7.1.min.js"></script>
    <script>
        <?php if ($applicationStatus === 'accepted'): 
             $clientDetails = $site->get_job_client_details($application['job_id']);
        ?>
        <button class="btn btn-success w-100 view-client-details" 
                data-bs-toggle="modal" 
                data-bs-target="#clientDetailsModal"
                data-client-name="<?php echo htmlspecialchars($clientDetails['user_fullname'] ?? ''); ?>"
                data-client-phone="<?php echo htmlspecialchars($clientDetails['user_pnumber'] ?? ''); ?>"
                data-client-email="<?php echo htmlspecialchars($clientDetails['user_email'] ?? ''); ?>"
                data-job-title="<?php echo htmlspecialchars($application['job_title'] ?? ''); ?>">
            <i class="fas fa-user-tie"></i> View Client Details
        </button>
    <?php endif; ?>
    </script>
    <script>
               
    $(document).ready(function() {
        // Handle client details modal
        $('#clientDetailsModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var modal = $(this);
            
            // Update modal content
            modal.find('.modal-title').text('Client Details: ' + button.data('job-title'));
            modal.find('#modalJobTitle').text(button.data('job-title'));
            modal.find('#clientName').text(button.data('client-name'));
            modal.find('#clientPhone').text(button.data('client-phone'));
            modal.find('#clientEmail').text(button.data('client-email'));
            
            // Update call and email buttons
            $('#callClientBtn').attr('href', 'tel:' + button.data('client-phone'));
            $('#emailClientBtn').attr('href', 
                'mailto:' + button.data('client-email') + 
                '?subject=Regarding your job: ' + encodeURIComponent(button.data('job-title')));
        });
    });
    </script>
    




