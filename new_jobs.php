<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Werk - Handyman Services</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <style>
        /* Improved styling with better spacing and visual hierarchy */
        .service-section {
            padding: 3rem 0;
            border-bottom: 1px solid #eee;
        }
        .service-section:last-child {
            border-bottom: none;
        }
        .section-header {
            margin-bottom: 2.5rem;
            text-align: center;
        }
        .job-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            height: 100%;
        }
        .job-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }
        .job-icon {
            font-size: 2rem;
            color: #f39c12;
            margin-bottom: 1rem;
        }
        .job-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .job-desc {
            color: #666;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        .job-meta {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 1rem;
        }
        .btn-apply {
            background-color: #f39c12;
            color: white;
            border: none;
            padding: 0.5rem 1.25rem;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-apply:hover {
            background-color: #e67e22;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <?php include "partials/header.php"; ?>

    <!-- Hero Section -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="text-center">
                <h1 class="display-5 fw-bold mb-3">Find Local Handyman Services</h1>
                <p class="lead mb-4">Quality home services at your fingertips</p>
                <div class="col-lg-6 mx-auto">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="What service do you need?">
                        <button class="btn btn-warning" type="button">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Plumbing Services -->
    <section class="service-section">
        <div class="container">
            <div class="section-header">
                <h2>Plumbing Services</h2>
                <p class="text-muted">Professional plumbing solutions</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="job-card">
                        <div class="job-icon">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <h3 class="job-title">Fix Leaking Tap</h3>
                        <p class="job-desc">Repair for kitchen or bathroom faucet leaks.</p>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt me-1"></i> Ikeja, Lagos</span> |
                            <span><i class="fas fa-calendar-alt me-1"></i> Aug 10, 2023</span>
                        </div>
                        <button class="btn-apply">Apply Now</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="job-card">
                        <div class="job-icon">
                            <i class="fas fa-shower"></i>
                        </div>
                        <h3 class="job-title">Shower Repair</h3>
                        <p class="job-desc">Fix broken shower heads and water pressure issues.</p>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt me-1"></i> Victoria Island</span> |
                            <span><i class="fas fa-calendar-alt me-1"></i> Aug 12, 2023</span>
                        </div>
                        <button class="btn-apply">Apply Now</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="job-card">
                        <div class="job-icon">
                            <i class="fas fa-toilet"></i>
                        </div>
                        <h3 class="job-title">Toilet Installation</h3>
                        <p class="job-desc">New toilet installation with proper plumbing.</p>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt me-1"></i> Lekki Phase 1</span> |
                            <span><i class="fas fa-calendar-alt me-1"></i> Aug 15, 2023</span>
                        </div>
                        <button class="btn-apply">Apply Now</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Electrical Services -->
    <section class="service-section">
        <div class="container">
            <div class="section-header">
                <h2>Electrical Services</h2>
                <p class="text-muted">Certified electrical work</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="job-card">
                        <div class="job-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="job-title">Wiring Repair</h3>
                        <p class="job-desc">Fix faulty electrical wiring in residential buildings.</p>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt me-1"></i> Surulere</span> |
                            <span><i class="fas fa-calendar-alt me-1"></i> Aug 11, 2023</span>
                        </div>
                        <button class="btn-apply">Apply Now</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="job-card">
                        <div class="job-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3 class="job-title">Light Installation</h3>
                        <p class="job-desc">Install new lighting fixtures throughout home.</p>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt me-1"></i> Ajah</span> |
                            <span><i class="fas fa-calendar-alt me-1"></i> Aug 14, 2023</span>
                        </div>
                        <button class="btn-apply">Apply Now</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="job-card">
                        <div class="job-icon">
                            <i class="fas fa-plug"></i>
                        </div>
                        <h3 class="job-title">Outlet Replacement</h3>
                        <p class="job-desc">Replace old or damaged electrical outlets.</p>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt me-1"></i> Yaba</span> |
                            <span><i class="fas fa-calendar-alt me-1"></i> Aug 16, 2023</span>
                        </div>
                        <button class="btn-apply">Apply Now</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Add more service sections as needed -->

    <?php if(!isset($_SESSION['useronline'])): ?>
    <section class="bg-warning text-white py-5">
        <div class="container text-center">
            <h2 class="mb-3">Ready to Get Started?</h2>
            <p class="lead mb-4">Sign up to post jobs or apply for work</p>
            <a href="signup.html" class="btn btn-light btn-lg">
                Sign Up Now <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </section>
    <?php endif; ?>

    <?php include "partials/footer.php"; ?>
</body>
</html>