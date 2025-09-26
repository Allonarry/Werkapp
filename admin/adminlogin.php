<?php
session_start();
require_once "classes/Admin.php";



?>




<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="assets/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="assets/fontawesome/css/all.min.css">
    <title>Werk</title>
    <style>
       /*:root {
            --primary-color: #1e40af;
            --secondary-color: #fde047;
        }*/
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            margin-top: 5rem;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        
        .login-header h2 {
            
            font-weight: 700;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            margin-bottom: 1.5rem;
        }
        
        /**/
        
        .btn-admin {
            background-color:#f39c12; 
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
           
        }
        
        .btn-admin:hover {
            background-color: #e67e22;
           
        }
        
        
        
       /**/
        
        /**/
    </style>
</head>
<body>
     <!-- <header> <-- might revert to it later -->
        <!-- <div class="container header-container">
            <div class="logo">Werk<span>.</span></div>
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Handymen</a></li>
                    <li><a href="#">How It Works</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="login.html" class="btn btn-outline">Log In</a>
                <a href="signup.html" class="btn btn-primary">Sign Up</a>
            </div>
        </div>
    </header> -->

       <!-- navbar section --> 
        <nav class="navbar">
  <div class="logo">Werk.</div>
  <button class="menu-toggle" id="menuToggle">&#9776;</button>
      <ul class="nav-links" id="navLinks">
        <li><a href="index.html">Home</a></li>
        <li><a href="services.html">Services</a></li>
        <li><a href="#">Handymen</a></li>
        <li><a href="#howwerkworks">How It Works</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="login.html" class="btn btn-outline login" style="text-decoration: none;">Log In</a></li>
        <li><a href="signup.html" class="btn btn-primary signup" style="text-decoration: none;">Sign Up</a></li>
    </ul>
</nav>

    <div class="container">
       
            <div class="login-header mt-3">
                <h2>Admin Portal</h2>
                <p class="text-muted">Sign in to access the dashboard</p>
                 <?php 
                    if(isset($_SESSION['adminerror'])){
                        echo "<div class='alert alert-danger'>" . $_SESSION['adminerror']."</div>";
                        unset($_SESSION['adminerror']);
                    }
                ?>
            </div>
            
            <form id="adminLoginForm" method="post" action="process/process_adminlogin.php">
                <div class="mb-3">
                    <label for="adminEmail" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="adminEmail" name="email" placeholder="admin@werk.com" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="adminPassword" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="adminPassword" name="password" placeholder="••••••••" required>
                        <button class="btn btn-outline-warning" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mb-3">
                   
                    <a href="#" class="text-primary">Forgot password?</a>
                </div>
                <div class="mb-3">
                <button type="submit" name="btn" class="btn btn-admin">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
                </div>
            </form>
            
            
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
    <script src="bootstrap/js/bootstrap.bundle.js"></script>
</body>
</html>