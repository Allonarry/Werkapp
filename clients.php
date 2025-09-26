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
       

        /* Base Styles */
        /* * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f5f7fa;
            color: #333;
        } */

       

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            position: relative;
            height: 100vh;
            padding: 80px 0 20px;
            overflow-y: auto;
            overflow-x: auto;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(243, 156, 18, 0.2);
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
            margin-left: 250px;
            padding: 80px 30px 30px;
            max-width: 1200px;
        }

        /* Grid System */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }

        .col, .col-md-6 {
            padding: 0 15px;
        }

        .col {
            flex: 1;
            min-width: 100%;
        }

        @media (min-width: 768px) {
            .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        /* Cards */
        .card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .welcome-card {
            padding: 30px;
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

        /* Request Cards */
        .request-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        /* Handyman Cards */
        .handyman-card {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .handyman-card img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .rating {
            color: #f39c12;
            margin: 5px 0;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
            
            header {
                left: 200px;
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 20px 0;
            }
            
            .main-content {
                margin-left: 0;
                padding: 30px 15px;
            }
            
            header {
                position: relative;
                left: 0;
            }
            
            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
            }
            
            .sidebar-menu li {
                margin: 5px;
            }
            
            .sidebar-menu a {
                padding: 8px 12px;
                border-radius: 5px;
            }
        }
    
    </style>
</head>
<body>
     
       <!-- navbar section --> 
        <?php
        include "partials/header.php";
    
        ?>

    <!-- Sidebar -->
    

    <main class="main-content">

<nav class="sidebar">
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="#"><i class="fas fa-search"></i> Find Handymen</a></li>
            <li><a href="#"><i class="fas fa-calendar-check"></i> Appointments</a></li>
            <li><a href="#"><i class="fas fa-file-invoice-dollar"></i> Payments</a></li>
            <li><a href="#"><i class="fas fa-heart"></i> Saved Pros</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>


        <!-- Welcome Card -->
        <div class="card welcome-card">
            <h1>Welcome back, John!</h1>
            <p>Here's what's happening with your service requests.</p>
            <a href="#" class="btn"><i class="fas fa-search"></i> Find a Handyman</a>
        </div>

        <!-- Services Row -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <h3>Book a Service</h3>
                    <p>Find professionals for your home needs.</p>
                    <a href="#" class="btn">Browse Services</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <h3>Emergency Help</h3>
                    <p>Get immediate assistance now.</p>
                    <a href="#" class="btn">Request Now</a>
                </div>
            </div>
        </div>

        <!-- Active Requests -->
        <div class="card">
            <h2>Your Active Requests</h2>
            <div class="request-card">
                <div>
                    <h3>Plumbing Repair</h3>
                    <p>May 15, 2025 | Scheduled for May 17</p>
                    <p>Abass Adebayo</p>
                </div>
                <div class="request-status status-confirmed">Confirmed</div>
            </div>
            <div class="request-card">
                <div>
                    <h3>Electrical Wiring</h3>
                    <p>May 18, 2025 | Waiting confirmation</p>
                    <p>Titilayo Akinleye</p>
                </div>
                <div class="request-status status-pending">Pending</div>
            </div>
        </div>

        <!-- Recommended Handymen -->
        <div class="card">
            <h2>Recommended Handymen</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="handyman-card">
                        <img src="images/akeem.jpg" alt="akeem">
                        <div>
                            <h3>Ahmed Olaniyi</h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span>(47)</span>
                            </div>
                            <p>Carpentry & Furniture</p>
                            <p><i class="fas fa-map-marker-alt"></i> 3 miles away</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="handyman-card">
                        <img src="kodi.jpg" alt="kodi">
                        <div>
                            <h3>Kodi Sidirat</h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span>(68)</span>
                            </div>
                            <p>Painting & Decor</p>
                            <p><i class="fas fa-map-marker-alt"></i> 5 miles away</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    

    <!-- Footer -->
    <?php
    
        include "partials/footer.php"
    
    ?>
   