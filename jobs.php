<?php
session_start();

require_once "classes/Site.php";
$site = new Site();
$all_jobs = $site->get_all_jobs_with_services(false);

// print_r($_SESSION);

$grouped_jobs = [];
foreach ($all_jobs as $job) {
    $grouped_jobs[$job['services_name']][] = $job;
}

function get_service_icon($serviceId) {
    $icons = [
        1 => 'fa-wrench',
        2 => 'fa-bolt',
        3 => 'fa-paint-roller',
        4 => 'fa-hammer',
        5 => 'fa-fan',
    ];
    return '<i class="fas ' . ($icons[$serviceId] ?? 'fa-tools') . '"></i>';
}

if (!isset($_SESSION['useronline'])) {
    header("Location: login.php");
    exit();
}

// Check user type
// if ($_SESSION['useronline']['type'] !== 'handyman') {
//     $_SESSION['usermessage'] = "Only handymen can apply for jobs.";
//     header("Location: index.php"); // or a more relevant page
//     exit();
// }

// Proceed with job application logic
// $job_id = $_GET['job_id'] ?? null;

// if (!$job_id) {
//     // Invalid job id
//     header("Location: index.php");
//     exit();
// }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Werk</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="main.css">

    <style>
        body {
            background: linear-gradient(to bottom, #ffffff 0%, #ffffff 50%, #f5f5f5 50%, #f5f5f5 100%);
            background-size: 100% 200px;
            background-attachment: fixed;
            min-height: 100vh;
        }
        .hero {
            background-color: #ffffff;
            padding: 60px 0;
        }
        .job-section {
            background-color: #ece8eeff;
            padding: 40px 0;
            border-top: 1px solid #e0e0e0;
        }
        .job-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            padding: 25px;
            transition: 0.3s ease;
            height: 100%;
            background-color: white;
            margin-bottom: 20px;
        }
        .job-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .job-icon {
            font-size: 2rem;
            color: #f39c12;
            margin-bottom: 10px;
        }
        .job-title {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .job-desc {
            color: #666;
        }
        .job-pay {
            font-weight: bold;
            color: #16a085;
        }
        .btn-apply {
            background-color: #f39c12;
            color: white;
            font-weight: 600;
        }
        .modal-content {
            padding: 30px 25px;
        }
        .cta-section {
            background-color: #f39c12;
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        .search-box {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
        }
        .search-box input {
            flex: 1;
            padding: 12px 15px;
            border: none;
            border-radius: 4px 0 0 4px;
            font-size: 16px;
        }
        .search-box button {
            padding: 12px 20px;
            background-color: #f39c12;
            color: white;
            border: none;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .search-box button:hover {
            background-color: #e67e22;
        }

        
    </style>
</head>
<body>
<?php include "partials/header.php"; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container text-center">
        <h1>Find Your Perfect Home Service Match</h1>
        <p>Whether you need skilled workers for your projects or you're a professional looking for work opportunities - we connect homeowners with trusted handymen.</p>
        
    </div>
</section>

<!-- Job Sections -->
<!-- Job Sections -->
<?php if (!empty($grouped_jobs)): ?>
    <?php foreach ($grouped_jobs as $service_name => $jobs): ?>
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Jobs under <?= htmlspecialchars($service_name) ?></h2>
                <p class="text-muted">Available <?= htmlspecialchars($service_name) ?> jobs</p>
            </div>
            <div class="row g-4">
                <?php foreach ($jobs as $job): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="job-card h-100">
                        <div class="job-icon"><?= get_service_icon($job['id_services']) ?></div>
                        <h5><?= htmlspecialchars($job['job_title']) ?></h5>
                        <p><?= htmlspecialchars($job['job_desc']) ?></p>
                        <button class="btn btn-apply mt-2"
                            data-bs-toggle="modal"
                            data-bs-target="#jobModal"
                            data-title="<?= htmlspecialchars($job['job_title']) ?>"
                            data-desc="<?= htmlspecialchars($job['job_desc']) ?>"
                            data-address="<?= htmlspecialchars($job['job_address'])?>"
                            data-location="<?= htmlspecialchars($job['job_lga_name']) . ', ' . htmlspecialchars($job['job_state_name']) ?>"
                            data-jobid="<?= $job['job_id'] ?>">
                            Apply Now
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>
<?php else: ?>
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h3 class="text-muted">No jobs available at the moment</h3>
        </div>
    </section>
<?php endif; ?>


<!-- CTA Section (if not logged in) -->
<?php if (!isset($_SESSION['useronline'])): ?>
<section class="cta-section">
    <div class="container">
        <h2 style="margin-bottom: 20px;">Ready to Get Started?</h2>
        <p style="max-width: 700px; margin: 0 auto 30px;">
            Join thousands of satisfied customers who have found reliable handymen through Werk.
        </p>
        <a href="signup.html" class="btn btn-light text-warning px-4 py-2 fw-bold">Sign Up Now</a>
    </div>
</section>
<?php endif; ?>

<!-- Modal -->
<div class="modal fade" id="jobModal" tabindex="-1" aria-labelledby="jobModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-4">
      <div class="modal-header">
        <h5 class="modal-title" id="jobModalLabel">Job Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Description:</strong> <span id="modalDesc"></span></p>
        <p><strong>Location:</strong> <span id="modalLocation"></span></p>
      </div>
      <div class="modal-footer">
        <a href="#" id="modalApplyBtn" class="btn btn-apply">Apply Now</a>
      </div>
    </div>
  </div>
</div>

<?php include "partials/footer.php"; ?>

<!-- Scripts -->
<script src="assets/jquery-3.7.1.min.js"></script>
<script>
    const userType = <?= isset($_SESSION['useronline']['type']) ? json_encode($_SESSION['useronline']['type']) : 'null' ?>;
</script>

<script>
    $('#jobModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const modal = $(this);

        modal.find('.modal-title').text(button.data('title'));
        modal.find('#modalDesc').text(button.data('desc'));
        modal.find('#modalLocation').text(button.data('location'));
               if (userType !== 'handyman') {
            modal.find('#modalApplyBtn')
                .addClass('disabled')
                .attr('href', '#')
                .text('You must be a handyman to apply');
        } else {
            modal.find('#modalApplyBtn')
                .removeClass('disabled')
                .attr('href', 'process/process_apply_job.php?job_id=' + button.data('jobid'))
                .text('Apply Now');
        }

    });
</script>
<script>
$(document).ready(function() {
    // Handle modal show event
    $('#jobModal').on('show.bs.modal', function(event) {
        const button = $(event.relatedTarget);
        const modal = $(this);
        
        modal.find('.modal-title').text(button.data('title'));
        modal.find('#modalDesc').text(button.data('desc'));
        modal.find('#modalLocation').text(button.data('location'));
        modal.find('#modalApplyBtn').data('jobid', button.data('jobid'));
    });

    // Handle apply button click
    $('#modalApplyBtn').on('click', function(e) {
        e.preventDefault();
        const jobId = $(this).data('jobid');
        const applyBtn = $(this);
        
        // Disable button during processing
        applyBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Applying...');
        
        $.ajax({
            url: 'process/process_apply_job.php?job_id=' + jobId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // Show alert message
                const alertType = response.status === 'success' ? 'alert-success' : 'alert-danger';
                const alertHtml = `
                    <div class="alert ${alertType} alert-dismissible fade show" role="alert">
                        ${response.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                
                // Insert alert before the modal body
                $('#jobModal .modal-body').prepend(alertHtml);
                
                if (response.status === 'success') {
                    // Update button state on success
                    applyBtn.html('<i class="fas fa-check"></i> Applied').removeClass('btn-apply').addClass('btn-success');
                    
                    // Close modal after 2 seconds
                    setTimeout(function() {
                        $('#jobModal').modal('hide');
                    }, 2000);
                } else {
                    // Re-enable button on error
                    applyBtn.prop('disabled', false).text('Apply Now');
                }
            },
            error: function(xhr) {
                // Handle AJAX errors
                $('#jobModal .modal-body').prepend(`
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Error: Could not process application
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                applyBtn.prop('disabled', false).text('Apply Now');
            }
        });
    });
    
    // Clear alerts when modal closes
    $('#jobModal').on('hidden.bs.modal', function() {
        $(this).find('.alert').remove();
        $(this).find('#modalApplyBtn')
            .prop('disabled', false)
            .text('Apply Now')
            .addClass('btn-apply')
            .removeClass('btn-success');
    });
});
</script>
</body>
</html>
