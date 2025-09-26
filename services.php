<?php
session_start();

require_once "classes/Site.php";


$iconMap = [
    'Plumbing'   => 'fas fa-faucet',
    'Electrical' => 'fas fa-bolt',
    'Carpentry'  => 'fas fa-hammer',
    'Painting'   => 'fas fa-paint-roller',
    'AC Repair'  => 'fas fa-snowflake',
    'Cleaning'   => 'fas fa-broom'
];

$site = new Site;
$services = $site->fetch_all_services();


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="main.css">
    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <title>Werk</title>
    <style>
           
        
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .service-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .service-icon i {
            font-size: 2.5rem;
            color: #f39c12;
            margin-bottom: 1rem;
        .btn-werk {
            background-color: var(--secondary-color);
            color: #78350f;
            font-weight: 600;
        }
        
        }
        .hero-section {
            background: linear-gradient(rgba(255,255,255,0.4), rgba(255,255,255,0.4)), 
            url('images/background.jpg');
            background-size: cover;
            background-position: center;
            padding: 5rem 0;
        }

    </style>
</head>
<body>
   
    
       <!-- navbar section --> 
         <?php
             include "partials/header.php";
    
        ?>



    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Our Professional Services</h1>
                    <p class="lead mb-4">Find skilled professionals for all your home maintenance and repair needs</p>
                    <div class="d-flex justify-content-center">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold">Popular Services</h2>
                    <p class="text-muted">Browse our most requested services</p>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Plumbing Service -->
            <?php foreach ($services as $service){
                $icon = $iconMap[$service['services_name']] ?? 'fas fa-tools';
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card shadow-sm">
                        <img src="<?php echo 'uploads/' . $service['service_image']; ?>" class="card-img-top" alt="Plumbing Service" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="<?php echo $icon;?>"></i>
                            </div>
                            <h3 class="card-title"><?php echo $service['services_name'];?></h3>
                            <p class="card-text"><?php echo $service['service_desc'];?></p>
                            <div class="d-flex justify-content-between align-items-center">
    <span class="badge bg-primary">
        Starting at ₦<?php echo number_format($service['service_amt']);?>
    </span>

    <?php if (isset($_SESSION['useronline'])): ?>
        <?php if ($_SESSION['useronline']['type'] == 'clients'): ?>
            <a href="create_job.php?service_id=<?= $service['id_services'] ?>" 
               class="btn btn-sm btn-warning btn-werk">Create Job</a>
        <?php elseif ($_SESSION['useronline']['type'] === 'handyman'): ?>
            <a href="jobs.php?service_id=<?= $service['id_services'] ?>" 
               class="btn btn-sm btn-warning btn-werk">View Jobs</a>
        <?php endif; ?>
    <?php else: ?>
        <a href="login.php" class="btn btn-sm btn-warning btn-werk">Login to Continue</a>
    <?php endif; ?>
</div>

                        </div>
                    </div>
                </div>
                
                <?php
                     }
                ?>
                
            </div>
        </div>
    </section>

    <!-- Call to Action
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Can't Find What You Need?</h2>
                    <p class="lead mb-4">We offer many more services beyond what's listed here. Contact us for specialized requests.</p>
                <button class="btn btn-warning"><a href="contact.html" class="btn btn-werk btn-lg px-4">Request a Custom Service</a></button>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Footer -->
         <?php
            include "partials/footer.php";
    
        ?>
