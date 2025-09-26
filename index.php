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
       
    
    </style>
</head>
<body>
     
       <!-- navbar section --> 
        <?php
        include "partials/header.php";
    
        ?>


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Find Trusted Handymen Near You</h1>
            <p>Connect with skilled professionals for all your home repair, maintenance, and improvement needs.</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Popular Services</h2>
                <p>Browse our most requested services and find the right professional for your needs</p>
            </div>
            <div class="row">
                <div class="col">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="images/plumbing.jpg" alt="Plumbing">
                        </div>
                        <div class="service-content">
                            <h3>Plumbing</h3>
                            <p>Fix leaks, install fixtures, and solve all your plumbing issues.</p>
                            <a href="services.php" class="btn btn-primary">Find Plumbers</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="images/elect.jpg" alt="Electrical">
                        </div>
                        <div class="service-content">
                            <h3>Electrical</h3>
                            <p>Wiring, lighting, and electrical repairs by certified professionals.</p>
                            <a href="services.php" class="btn btn-primary">Find Electricians</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="images/carpentery.jpg" alt="Carpentry">
                        </div>
                        <div class="service-content">
                            <h3>Carpentry</h3>
                            <p>Custom furniture, repairs, and woodworking projects.</p>
                            <a href="services.php" class="btn btn-primary">Find Carpenters</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Handymen Section -->
    <section class="section" style="background-color: #ecf0f1;">
        <div class="container">
            <div class="section-title">
                <h2>Top Rated Handymen</h2>
                <p>Meet our most trusted professionals with excellent ratings from clients</p>
            </div>
            <div class="row">
                <div class="col">
                    <div class="handyman-card">
                        <div class="handyman-img">
                            <img src="images/ahmed.jpg" alt="ahmed">
                        </div>
                        <div class="handyman-info">
                            <h3>Ahmed Olawale</h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span>(124)</span>
                            </div>
                            <div class="skills">
                                <span class="skill">Plumbing</span>
                                <!-- <span class="skill">Electrical</span>
                                <span class="skill">Rewiring</span> -->
                            </div>
                            <div class="location">
                                <i class="fas fa-map-marker-alt"></i> 5 miles away
                            </div>
                            <!-- <a href="#" class="btn btn-primary">View Profile</a> -->
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="handyman-card">
                        <div class="handyman-img">
                            <img src="images/akeem.jpg" alt="akeem">
                        </div>
                        <div class="handyman-info">
                            <h3>Raji Akeem</h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span>(89)</span>
                            </div>
                            <div class="skills">
                                <span class="skill">Carpentry</span>
                                <!-- <span class="skill">Painting</span>
                                <span class="skill">Drywall</span> -->
                            </div>
                            <div class="location">
                                <i class="fas fa-map-marker-alt"></i> 3 miles away
                            </div>
                            <!-- <a href="#" class="btn btn-primary">View Profile</a> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="handyman-card">
                        <div class="handyman-img">
                            <img src="images/sodiq.jpg" alt="sodiq">
                        </div>
                        <div class="handyman-info">
                            <h3>Sodiq Akinleye</h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span>(156)</span>
                            </div>
                            <div class="skills">
                                <span class="skill">Electrical</span>
                                <!-- <span class="skill">Smart Home</span>
                                <span class="skill">Security</span> -->
                            </div>
                            <div class="location">
                                <i class="fas fa-map-marker-alt"></i> 7 miles away
                            </div>
                            <!-- <a href="#" class="btn btn-primary">View Profile</a> -->
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="handyman-card">
                        <div class="handyman-img">
                            <img src="" alt="David">
                        </div>
                        <div class="handyman-info">
                            <h3>David Oluwole</h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                                <span>(67)</span>
                            </div>
                            <div class="skills">
                                <span class="skill">AC Repairs</span>
                                <!-- <span class="skill">Gardening</span>
                                <span class="skill">Fencing</span> -->
                            </div>
                            <div class="location">
                                <i class="fas fa-map-marker-alt"></i> 2 miles away
                            </div>
                            <!-- <a href="#" class="btn btn-primary">View Profile</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="section">
        <div class="container" id="howwerkworks">
            <div class="section-title">
                <h2>How Werk Works</h2>
                <p>Connecting Clients with trusted professionals</p>
            </div>
            <div class="row">
                <div class="col">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <h3>Clients Create Jobs</h3>
                        <p>Handymen Checks For Job Description and Apply for it</p>
                    </div>
                </div>
                <div class="col">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3>Schedule an Appointment</h3>
                        <p>Choose a convenient time that works for you</p>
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

    <!-- Testimonials Section -->
    <section class="section" style="background-color: #ecf0f1;">
        <div class="container">
            <div class="section-title">
                <h2>What Our Clients Say</h2>
                <p>Hear from people who have used Werk to find reliable handymen</p>
            </div>
            <div class="row">
                <div class="col">
                    <div class="testimonial">
                        <div class="testimonial-content">
                            "I needed a plumber urgently when my pipe burst. Werk connected me with a professional who arrived within an hour and fixed the issue. The pricing was transparent and the service was excellent!"
                        </div>
                        <div class="testimonial-author">
                            <img src="" alt="dele">
                            <div class="author-info">
                                <h4>Dele Mahmoud</h4>
                                <p>Ifako-ijaiye, Lagos</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="testimonial">
                        <div class="testimonial-content">
                            "As a busy professional, I don't have time to deal with home repairs. Werk has been a lifesaver - I've used their handymen for electrical work, painting, and even furniture assembly. Always reliable and skilled."
                        </div>
                        <div class="testimonial-author">
                            <img src="images/kodi.jpg" alt="khadijat" >
                            <div class="author-info">
                                <h4>Kadiri Khadijat</h4>
                                <p>Ikoyi, Lagos</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
     <?php  if (!isset($_SESSION['useronline'])) {?>
    <section class="section" style="background-color: #f39c12; color: white; text-align: center;">
        <div class="container">
            <h2 style="margin-bottom: 20px;">Ready to Get Started?</h2>
            <p style="max-width: 700px; margin: 0 auto 30px;">Join thousands of satisfied customers who have found reliable handymen through Werk.</p>
            <a href="signup.php" class="btn" style="background-color: white; color: #f39c12; padding: 12px 30px; font-size: 18px;">Sign Up Now</a>
        </div>
    </section>
        <?php } ?>
    <!-- Footer -->
    <?php
    
        include "partials/footer.php"
    
    ?>
   