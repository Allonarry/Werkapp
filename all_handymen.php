<?php
session_start();
require_once "classes/User.php";
$user = new User;
$handymen = $user->get_all_handymen();

    print_r($handymen)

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
        /* Professional Card Image Styles */
        .professional-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            margin-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .professional-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 0;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .professional-card-content {
            padding: 1.5rem;
        }
        
        .professional-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('images/backgroundplumber.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            padding: 5rem 0;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .professional-name {
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }
        
        .rating {
            color: #ffc107;
            margin-bottom: 0.5rem;
        }
        
        .skills {
            margin-bottom: 0.75rem;
        }
        
        .skill-tag {
            display: inline-block;
            background-color: #e9f0ff;
            color: #0d6efd;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }
        
        .location-info {
            color: #6c757d;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .location-info i {
            margin-right: 0.3rem;
        }
        
        .btn-view {
            background-color:#f39c12;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            font-weight: 500;
            width: 100%;
        }
        
        .btn-view:hover {
            background-color: #e67e22;
        }
        
        .how-it-works {
            padding: 3rem 0;
            margin-top: 3rem;
        }

        .section {
            background-color: white !important;
        }
        
        /* Filter Section Styles */
        .filter-section {
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 8px;
            background-color: white!important;
        }
        
        .filter-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1.5rem;
            background-color: white!important;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            min-width: 250px;
        }
        
        .filter-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .filter-select {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            border: 1px solid #ced4da;
            background-color: white;
            color: #495057;
            font-size: 1rem;
        }
        
        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
                align-items: center;
            }
            
            .filter-group {
                width: 100%;
                max-width: 300px;
            }
        }
        
        /* Location badge */
        .location-badge {
            display: inline-block;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include "partials/header.php"; ?>

    <!-- Hero Section -->
    <div class="hero-section text-center">
        <div class="container">
            <h1>Top Rated Plumbers</h1>
            <p class="lead">Meet our most trusted plumbing professionals with excellent ratings from clients</p>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="container filter-whole">
        <div class="filter-section">
            <div class="filter-container">
                <!-- State Filter -->
                <div class="filter-group">
                    <label for="stateFilter" class="filter-label">State</label>
                    <select id="stateFilter" class="filter-select">
                        <option value="all">All States</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="kano">Kano</option>
                        <option value="rivers">Rivers</option>
                        <option value="enugu">Enugu</option>
                    </select>
                </div>
                
                <!-- LGA Filter -->
                <div class="filter-group">
                    <label for="lgaFilter" class="filter-label">Local Government</label>
                    <select id="lgaFilter" class="filter-select">
                        <option value="all">All LGAs</option>
                        <option value="ikeja">Ikeja</option>
                        <option value="surulere">Surulere</option>
                        <option value="abuja-municipal">Abuja Municipal</option>
                        <option value="kano-municipal">Kano Municipal</option>
                        <option value="port-harcourt">Port Harcourt</option>
                    </select>
                </div>
                
                <!-- Rating Filter -->
                <div class="filter-group">
                    <label for="ratingFilter" class="filter-label">Minimum Rating</label>
                    <select id="ratingFilter" class="filter-select">
                        <option value="all">All Ratings</option>
                        <option value="5">5 Stars Only</option>
                        <option value="4">4+ Stars</option>
                        <option value="3">3+ Stars</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Handyman Listing -->
    <div class="container">
        <div class="row">
            <!-- Plumber 1 -->
                <?php
                    foreach ($handymen as $handyman) {
                ?>
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="<?php echo 'uploads/' . $handyman['profile_picture']; ?>" class="professional-card-img" alt="Emeka Okonkwo">
                    <div class="professional-card-content">
                        <h3 class="professional-name"><?php echo $handyman['user_fullname']; ?></h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (142)
                        </div>
                        <div class="skills">
                            <span class="skill-tag"><?php echo $handyman['service_name']; ?></span>
                        </div>
                        <div class="location-info">
                            <div><i class="fas fa-map-marker-alt"></i> <strong><?php echo $handyman['state_id']; ?></strong> <?php echo $handyman['lga_id']; ?></div>
                            <div><i class="fas fa-route"></i> 2 miles away from you</div>
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            <?php
                 }
            ?>
           
            
            
        </div>
    </div>
    
    <!-- How It Works Section -->
    <section class="section">
        <div class="container how-it-works" id="howwerkworks">
            <div class="section-title">
                <h2>How Werk Works</h2>
                <p>Get your job done in just a few simple steps</p>
            </div>
            <div class="row">
                <div class="col">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Find a Handyman</h3>
                        <p>Search for skilled professionals in your area based on your specific needs.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3>Schedule an Appointment</h3>
                        <p>Choose a convenient time that works for you and book the service.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3>Get the Job Done</h3>
                        <p>Your handyman arrives on time and completes the work professionally.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3>Rate Your Experience</h3>
                        <p>Share your feedback to help us maintain quality service.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include "partials/footer.php"; ?>

    