<?php
// clients_dashboard.php

// clients_dashboard.php - MUST be at VERY TOP (before any HTML)
session_start();

// Verify BOTH id and type exist
if (!isset($_SESSION['useronline']['id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['useronline']['type'] !== 'clients') {
    header("Location: ../unauthorized.php");
    exit();
}

// Then include your User class
require_once "classes/User.php";
$user = new User();
// ... rest of your dashboard code
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Werk Client</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="main.css">
    <style>
        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Dashboard Layout */
        .dashboard {
            display: flex;
            margin-top: 30px;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-right: 30px;
            height: fit-content;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 15px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: #2c3e50;
            text-decoration: none;
            padding: 10px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(243, 156, 18, 0.1);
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
        }

        .welcome-banner {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .welcome-banner h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .welcome-banner p {
            color: #7f8c8d;
            margin-bottom: 20px;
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

        /* Row/Column Layout */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }

        .col {
            flex: 1;
            min-width: 300px;
            padding: 0 15px;
            margin-bottom: 30px;
        }

        /* Service Cards */
        .service-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            height: 100%;
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .service-card p {
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        /* Active Requests */
        .requests-section {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .section-title {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title h2 {
            color: #2c3e50;
        }

        .request-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .request-info h3 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .request-info p {
            color: #7f8c8d;
            font-size: 14px;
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

        /* Responsive Styles */
        @media (max-width: 992px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                margin-right: 0;
                margin-bottom: 30px;
            }
        }

        @media (max-width: 768px) {
            .request-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .request-status {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include "partials/header.php"; ?>

    <!-- Dashboard Content -->
    <div class="container dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="services.php"><i class="fas fa-search"></i> Find Handymen</a></li>
                <li><a href="#"><i class="fas fa-calendar-check"></i> My Appointments</a></li>
                <li><a href="#"><i class="fas fa-file-invoice-dollar"></i> Payments</a></li>
                <li><a href="#"><i class="fas fa-heart"></i> Saved Professionals</a></li>
                <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Welcome Banner -->
            <section class="welcome-banner">
                <h1>Welcome back, John!</h1>
                <p>Here's what's happening with your service requests and appointments.</p>
                <a href="#" class="btn"><i class="fas fa-search"></i> Find a Handyman</a>
            </section>

            <!-- Services Section -->
            <section>
                <div class="row">
                    <div class="col">
                        <div class="service-card">
                            <h3>Book a Service</h3>
                            <p>Find and book skilled professionals for your home maintenance and repair needs.</p>
                            <a href="services.php" class="btn">Browse Services</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="service-card">
                            <h3>Emergency Help</h3>
                            <p>Need immediate assistance? Connect with available professionals right now.</p>
                            <a href="#" class="btn">Request Now</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Active Requests -->
            <section class="requests-section">
                <div class="section-title">
                    <h2>Your Active Requests</h2>
                    <a href="#">View All</a>
                </div>

                <div class="request-card">
                    <div class="request-info">
                        <h3>Plumbing Repair</h3>
                        <p>Requested on: May 15, 2025 | Scheduled for: May 17, 2023</p>
                        <p>Professional: Micheal Sonekan</p>
                    </div>
                    <div class="request-status status-confirmed">Confirmed</div>
                </div>

                <div class="request-card">
                    <div class="request-info">
                        <h3>Electrical Wiring</h3>
                        <p>Requested on: May 18, 2025 | Waiting for confirmation</p>
                        <p>Professional: Jude Okafor</p>
                    </div>
                    <div class="request-status status-pending">Pending</div>
                </div>
            </section>

            <!-- Recommended Handymen -->
            <section class="requests-section">
                <div class="section-title">
                    <h2>Recommended Handymen</h2>
                    <a href="#">See More</a>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="service-card">
                            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                <img src="images/akeem.jpg" alt="akeem" style="width: 60px; height: 60px; border-radius: 50%; margin-right: 15px;">
                                <div>
                                    <h3>Akeem Akinleye</h3>
                                    <div style="color: #f39c12;">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <span>(47 reviews)</span>
                                    </div>
                                </div>
                            </div>
                            <p><i class="fas fa-tools" style="margin-right: 5px;"></i> Specializes in Carpentry & Furniture Assembly</p>
                            <p><i class="fas fa-map-marker-alt" style="margin-right: 5px;"></i> 3 miles from you</p>
                            <a href="#" class="btn" style="margin-top: 15px;">View Profile</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="service-card">
                            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                <img src="sodiq.jpg" alt="sodiq" style="width: 60px; height: 60px; border-radius: 50%; margin-right: 15px;">
                                <div>
                                    <h3>Sodiq Akinsoji</h3>
                                    <div style="color: #f39c12;">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <span>(68 reviews)</span>
                                    </div>
                                </div>
                            </div>
                            <p><i class="fas fa-tools" style="margin-right: 5px;"></i> Specializes in Painting & Home Decor</p>
                            <p><i class="fas fa-map-marker-alt" style="margin-right: 5px;"></i> 5 miles from you</p>
                            <a href="#" class="btn" style="margin-top: 15px;">View Profile</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Footer -->
    <?php include "partials/footer.php"; ?>
</body>
</html>