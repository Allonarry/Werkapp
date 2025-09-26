<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>John Doe - Professional Plumber | Werk</title>
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link href="bootstrap/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <style>
        :root {
            --primary-color: #f39c12;
            --secondary-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background-color: #f8f9fa;
        }
        
        .profile-header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('images/backgroundplumber.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        
        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .profile-rating {
            color: #ffc107;
            font-size: 1.2rem;
        }
        
        .badge-verified {
            background-color: #28a745;
            font-size: 0.8rem;
            padding: 0.3rem 0.6rem;
        }
        
        .service-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 1.5rem;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .service-img {
            height: 180px;
            object-fit: cover;
        }
        
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.5rem 1.5rem;
        }
        
        .btn-primary-custom:hover {
            background-color: #e67e22;
            border-color: #e67e22;
        }
        
        .skill-tag {
            display: inline-block;
            background-color: #e9f0ff;
            color: var(--secondary-color);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }
        
        .review-card {
            border-left: 4px solid var(--primary-color);
            margin-bottom: 1.5rem;
        }
        
        .review-author {
            font-weight: 600;
        }
        
        .contact-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 1.5rem;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            background-color: rgba(243, 156, 18, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            margin-right: 1rem;
        }
        
        .nav-pills .nav-link.active {
            background-color: var(--primary-color);
        }
        
        .nav-pills .nav-link {
            color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
          <!-- navbar section --> 
        <nav class="navbar">
  <div class="logo">Werk.</div>
  <button class="menu-toggle" id="menuToggle">&#9776;</button>
      <ul class="nav-links" id="navLinks">
        <li><a href="#">Home</a></li>
        <li><a href="services.html">Services</a></li>
        <li><a href="#">Handymen</a></li>
        <li><a href="#howwerkworks">How It Works</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="login.html" class="btn btn-outline login" style="text-decoration: none;">Log In</a></li>
        <li><a href="signup.html" class="btn btn-primary signup" style="text-decoration: none;">Sign Up</a></li>
    </ul>
</nav>


    <!-- Profile Header -->
    <div class="profile-header">
        <div class="container text-center">
            <img src="images/plumber1.jpeg" alt="Emeka Okonkwo" class="profile-avatar mb-3">
            <h1 class="mb-2">Emeka Okonkwo</h1>
            <h4 class="mb-3">Professional Plumber</h4>
            <div class="d-flex justify-content-center align-items-center mb-3">
                <span class="profile-rating me-2">
                    <i class="fas fa-star"></i> 4.9 (128 reviews)
                </span>
                <span class="badge badge-verified me-2">
                    <i class="fas fa-check-circle"></i> Verified
                </span>
                <span class="text-white">
                    <i class="fas fa-map-marker-alt"></i> Lagos, Nigeria
                </span>
            </div>
            <div>
                <button class="btn btn-primary-custom me-2">
                    <i class="fas fa-calendar-alt me-1"></i> Book Now
                </button>
                <button class="btn btn-outline-light">
                    <i class="fas fa-phone-alt me-1"></i> Contact
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mb-5">
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Navigation Tabs -->
                <ul class="nav nav-pills mb-4" id="profileTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="pill" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="pill" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="pill" href="#reviews">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="pill" href="#portfolio">Portfolio</a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- About Tab -->
                    <div class="tab-pane fade show active" id="about">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="card-title mb-3">About Me</h4>
                                <p class="card-text">
                                    With over 12 years of experience in the plumbing industry, I specialize in residential and commercial plumbing solutions. My work is characterized by attention to detail, reliability, and a commitment to customer satisfaction.
                                </p>
                                <p class="card-text">
                                    I'm fully licensed and insured, with certifications in modern plumbing techniques and water conservation systems. My goal is to provide efficient, long-lasting solutions to all your plumbing needs.
                                </p>
                                
                                <h5 class="mt-4 mb-3">Skills & Expertise</h5>
                                <div>
                                    <span class="skill-tag">Pipe Repair & Installation</span>
                                    <span class="skill-tag">Leak Detection</span>
                                    <span class="skill-tag">Drain Cleaning</span>
                                    <span class="skill-tag">Water Heater Installation</span>
                                    <span class="skill-tag">Bathroom Plumbing</span>
                                    <span class="skill-tag">Emergency Services</span>
                                    <span class="skill-tag">Gas Line Repair</span>
                                    <span class="skill-tag">Sewer Line Maintenance</span>
                                </div>
                                
                                <h5 class="mt-4 mb-3">Work Experience</h5>
                                <div class="mb-3">
                                    <h6>Lead Plumber - Premium Plumbing Solutions</h6>
                                    <p class="text-muted">2015 - Present</p>
                                    <p>Managing a team of 5 plumbers, handling complex residential and commercial projects.</p>
                                </div>
                                <div class="mb-3">
                                    <h6>Plumbing Technician - City Plumbing Services</h6>
                                    <p class="text-muted">2010 - 2015</p>
                                    <p>Performed installation, maintenance, and repair of plumbing systems.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Services Tab -->
                    <div class="tab-pane fade" id="services">
                        <div class="row">
                            <!-- Service 1 -->
                            <div class="col-md-6">
                                <div class="card service-card">
                                    <img src="https://images.unsplash.com/photo-1600596541495-2c0d5a93ba7e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="card-img-top service-img" alt="Pipe Repair">
                                    <div class="card-body">
                                        <h5 class="card-title">Pipe Repair & Installation</h5>
                                        <p class="card-text">Expert repair and installation of all types of piping systems.</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold" style="color: var(--primary-color);">₦15,000 - ₦50,000</span>
                                            <button class="btn btn-sm btn-primary-custom">Book Service</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Service 2 -->
                            <div class="col-md-6">
                                <div class="card service-card">
                                    <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="card-img-top service-img" alt="Drain Cleaning">
                                    <div class="card-body">
                                        <h5 class="card-title">Drain Cleaning</h5>
                                        <p class="card-text">Professional drain cleaning services for clogged or slow drains.</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold" style="color: var(--primary-color);">₦10,000 - ₦25,000</span>
                                            <button class="btn btn-sm btn-primary-custom">Book Service</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Service 3 -->
                            <div class="col-md-6">
                                <div class="card service-card">
                                    <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="card-img-top service-img" alt="Water Heater">
                                    <div class="card-body">
                                        <h5 class="card-title">Water Heater Installation</h5>
                                        <p class="card-text">Installation and repair of all types of water heating systems.</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold" style="color: var(--primary-color);">₦25,000 - ₦80,000</span>
                                            <button class="btn btn-sm btn-primary-custom">Book Service</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Service 4 -->
                            <div class="col-md-6">
                                <div class="card service-card">
                                    <img src="https://images.unsplash.com/photo-1600585152225-08f58d1e9e49?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="card-img-top service-img" alt="Bathroom Plumbing">
                                    <div class="card-body">
                                        <h5 class="card-title">Bathroom Plumbing</h5>
                                        <p class="card-text">Complete bathroom plumbing solutions including fixtures installation.</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold" style="color: var(--primary-color);">₦30,000 - ₦120,000</span>
                                            <button class="btn btn-sm btn-primary-custom">Book Service</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reviews Tab -->
                    <div class="tab-pane fade" id="reviews">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Customer Reviews (128)</h4>
                                
                                <!-- Review 1 -->
                                <div class="review-card p-3 bg-white rounded mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div>
                                            <span class="review-author">Sarah Johnson</span>
                                            <div class="profile-rating">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                        </div>
                                        <small class="text-muted">2 weeks ago</small>
                                    </div>
                                    <p class="mb-0">John fixed our leaking pipes quickly and professionally. He explained the issue clearly and offered a permanent solution. Highly recommended!</p>
                                </div>
                                
                                <!-- Review 2 -->
                                <div class="review-card p-3 bg-white rounded mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div>
                                            <span class="review-author">Michael Adebayo</span>
                                            <div class="profile-rating">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                        </div>
                                        <small class="text-muted">1 month ago</small>
                                    </div>
                                    <p class="mb-0">Exceptional service! Installed a new water heater and cleaned all our drains. Very knowledgeable and courteous.</p>
                                </div>
                                
                                <!-- Review 3 -->
                                <div class="review-card p-3 bg-white rounded mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div>
                                            <span class="review-author">Amina Mohammed</span>
                                            <div class="profile-rating">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star-half-alt"></i>
                                            </div>
                                        </div>
                                        <small class="text-muted">2 months ago</small>
                                    </div>
                                    <p class="mb-0">Fixed our bathroom plumbing issues same day we called. Fair pricing and quality workmanship.</p>
                                </div>
                                
                                <button class="btn btn-outline-primary w-100 mt-3">Load More Reviews</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Portfolio Tab -->
                    <div class="tab-pane fade" id="portfolio">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">My Work Portfolio</h4>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <img src="https://images.unsplash.com/photo-1600566752227-09f1b2747659?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="Project 1">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="Project 2">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="Project 3">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <img src="https://images.unsplash.com/photo-1600566752227-09f1b2747659?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="Project 4">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <img src="https://images.unsplash.com/photo-1600566752227-09f1b2747659?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="Project 5">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <img src="https://images.unsplash.com/photo-1600566752227-09f1b2747659?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="Project 6">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Contact Card -->
                <div class="contact-card mb-4">
                    <h4 class="mb-4">Contact Information</h4>
                    
                    <div class="d-flex mb-3">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Phone</h6>
                            <p class="mb-0">+234 812 345 6789</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Email</h6>
                            <p class="mb-0">john.doe@example.com</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Location</h6>
                            <p class="mb-0">Lagos, Nigeria</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Working Hours</h6>
                            <p class="mb-0">Mon-Fri: 8am - 6pm<br>Sat: 9am - 4pm<br>Sun: Emergency only</p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3">Service Area</h5>
                    <div class="mb-3">
                        <span class="skill-tag">Lagos Mainland</span>
                        <span class="skill-tag">Lagos Island</span>
                        <span class="skill-tag">Ikeja</span>
                        <span class="skill-tag">Lekki</span>
                        <span class="skill-tag">Victoria Island</span>
                    </div>
                    
                    <button class="btn btn-primary-custom w-100 mt-3">
                        <i class="fas fa-calendar-alt me-1"></i> Book Appointment
                    </button>
                </div>
                
                <!-- Availability Calendar -->
                <div class="contact-card">
                    <h4 class="mb-4">Availability</h4>
                    <div class="text-center">
                        <img src="https://via.placeholder.com/300x200?text=Availability+Calendar" alt="Availability Calendar" class="img-fluid rounded mb-3">
                        <p class="text-muted">Check my real-time availability and book directly through the calendar.</p>
                        <button class="btn btn-outline-primary w-100">View Full Calendar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-row">
                <div class="footer-col">
                    <h3>Werk</h3>
                    <p>Connecting clients with skilled handymen for all home repair and maintenance needs.</p>
                    <div class="social-links">
                        <a href="#"><i class="fa-brands fa-facebook"></i></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#">Plumbing</a></li>
                        <li><a href="#">Electrical</a></li>
                        <li><a href="#">Carpentry</a></li>
                        <li><a href="#">Painting</a></li>
                        <li><a href="#">Landscaping</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">How It Works</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Press</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Safety</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 Werk. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>