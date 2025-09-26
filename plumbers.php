<?php
session_start();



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
        
        .distance {
            color: #6c757d;
            margin-bottom: 1rem;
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
            /* background-color: #f8f9fa; */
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
    </style>
</head>
<body>
    <!-- Navigation Bar -->
     <?php
        include "partials/header.php";
    
    ?>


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
                
                <!-- Distance Filter -->
                <div class="filter-group">
                    <label for="distanceFilter" class="filter-label">Maximum Distance</label>
                    <select id="distanceFilter" class="filter-select">
                        <option value="all">Any Distance</option>
                        <option value="5">Within 5 miles</option>
                        <option value="10">Within 10 miles</option>
                        <option value="20">Within 20 miles</option>
                    </select>
                </div>
                
                <!-- Skills Filter -->
                <div class="filter-group">
                    <label for="specialtyFilter" class="filter-label">Specialty</label>
                    <select id="specialtyFilter" class="filter-select">
                        <option value="all">All Specialties</option>
                        <option value="pipe-repair">Pipe Repair</option>
                        <option value="drain-cleaning">Drain Cleaning</option>
                        <option value="water-heater">Water Heater</option>
                        <option value="toilet-repair">Toilet Repair</option>
                        <option value="emergency">Emergency Plumbing</option>
                        <option value="commercial">Commercial Plumbing</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Rest of your HTML remains the same -->
    <div class="container">
        <div class="row">
            <!-- Plumber 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber1.jpeg" class="professional-card-img" alt="Emeka Okonkwo">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Emeka Okonkwo</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (142)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Pipe Repair</span>
                            <span class="skill-tag">Leak Detection</span>
                            <span class="skill-tag">Water Heater</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 2 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber2.jpeg" class="professional-card-img" alt="Oluwaseun Adebayo">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Oluwaseun Adebayo</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (187)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Drain Cleaning</span>
                            <span class="skill-tag">Toilet Repair</span>
                            <span class="skill-tag">Bathroom Plumbing</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 5 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber3.jpg" class="professional-card-img" alt="Chinedu Nwachukwu">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Chinedu Nwachukwu</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (98)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Gas Line</span>
                            <span class="skill-tag">Sewer Line</span>
                            <span class="skill-tag">Commercial Plumbing</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 3 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber4.jpg" class="professional-card-img" alt="Musa Ibrahim">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Musa Ibrahim</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (76)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Emergency Plumbing</span>
                            <span class="skill-tag">Pipe Installation</span>
                            <span class="skill-tag">Water Pressure</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 4 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber5.jpg" class="professional-card-img" alt="Tunde Ogunlesi">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Tunde Ogunlesi</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (112)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Faucet Repair</span>
                            <span class="skill-tag">Water Filtration</span>
                            <span class="skill-tag">Backflow Prevention</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 1 mile away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber6.jpeg" class="professional-card-img" alt="Femi Adekunle">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Femi Adekunle</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (154)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Water Line</span>
                            <span class="skill-tag">Sump Pump</span>
                            <span class="skill-tag">Pipe Relining</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 6 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 7 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber7.jpeg" class="professional-card-img" alt="Yusuf Bello">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Yusuf Bello</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (89)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Shower Valve</span>
                            <span class="skill-tag">Garbage Disposal</span>
                            <span class="skill-tag">Water Softener</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 2 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 8 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber8.jpg" class="professional-card-img" alt="Samuel Okafor">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Samuel Okafor</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (132)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Hydro Jetting</span>
                            <span class="skill-tag">Septic System</span>
                            <span class="skill-tag">Grease Trap</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 3 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 9 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber9.jpg" class="professional-card-img" alt="Ahmed Mohammed">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Ahmed Mohammed</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (67)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Pipe Burst</span>
                            <span class="skill-tag">Water Main</span>
                            <span class="skill-tag">Trenchless Repair</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 5 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 10 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber10.jpg" class="professional-card-img" alt="Obinna Eze">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Obinna Eze</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (203)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Whole House Repipe</span>
                            <span class="skill-tag">Fixture Installation</span>
                            <span class="skill-tag">Water Conservation</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 4 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 11 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber11.jpg" class="professional-card-img" alt="Adebayo Johnson">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Adebayo Johnson</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (91)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Boiler Repair</span>
                            <span class="skill-tag">Radiator</span>
                            <span class="skill-tag">Steam System</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 7 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
            
            <!-- Plumber 12 -->
            <div class="col-md-6 col-lg-4">
                <div class="professional-card">
                    <img src="images/plumber12.jpeg" class="professional-card-img" alt="Chukwudi Okeke">
                    <div class="professional-card-content">
                        <h3 class="professional-name">Chukwudi Okeke</h3>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i> (145)
                        </div>
                        <div class="skills">
                            <span class="skill-tag">Sewage Ejector</span>
                            <span class="skill-tag">Floor Drain</span>
                            <span class="skill-tag">Backwater Valve</span>
                        </div>
                        <div class="distance">
                            <i class="fas fa-map-marker-alt"></i> 2 miles away
                        </div>
                        <button class="btn btn-view">View Profile</button>
                    </div>
                </div>
            </div>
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
     <?php
        include "partials/footer.php";
    
    ?>

   