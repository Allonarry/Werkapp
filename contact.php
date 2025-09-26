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
       .contact-hero {
            background-color: #f0f9ff;
            padding: 4rem 0;
            border-radius: 0.75rem;
        }
        .contact-card {
            border-radius: 0.75rem;
            box-shadow: 0 10px 20px rgba(191, 219, 254, 0.3);
            transition: transform 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }
        .form-control:focus {
            border-color: #f39c12;
            box-shadow: 0 0 0 0.25rem #f39c12;
        }
        .btn-primary {
            background-color: #f39c12;
            border-color: #f39c12;
        }
        .btn-primary:hover {
            background-color: #e67e22;
           
        }
        .contact-icon {
            color: #f39c12;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
     
        <!-- navbar section --> 
         <?php
             include "partials/header.php";
    
        ?>


       <section class="contact-hero my-5">
        <div class="container text-center py-4">
            <h1 class="display-4 fw-bold text-warning mb-3">Contact Us</h1>
            <p class="lead mb-4">Have questions or need support? We're here to help!</p>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="card contact-card h-100 p-4">
                        <h2 class="mb-4 text-warning">Send Us a Message</h2>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control py-3" id="name" placeholder="Enter name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control py-3" id="email" placeholder="Enter email address" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <select class="form-select py-3" id="subject" required>
                                    <option value="" selected disabled>Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Technical Support</option>
                                    <option value="billing">Billing Question</option>
                                    <option value="feedback">Feedback/Suggestion</option>
                                    <option value="handyman">Become a Handyman</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Your Message</label>
                                <textarea class="form-control py-3" id="message" rows="5" placeholder="Type your message here..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary py-3 px-4 fw-semibold">Send Message</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card contact-card h-100 p-4">
                        <h2 class="mb-4 text-warning">Contact Information</h2>
                        <div class="mb-5">
                            <p>Our team is available to assist you with any questions or concerns you may have about our services or platform.</p>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <i class="bi bi-geo-alt-fill contact-icon"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Office Address</h5>
                                <p>123 Handyman Plaza<br>Victoria Island, Lagos<br>Nigeria</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <i class="bi bi-telephone-fill contact-icon"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Phone Numbers</h5>
                                <p>+234 814 981 3540<br>+234 805 947 3413</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <i class="bi bi-envelope-fill contact-icon"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Email Address</h5>
                                <p>support@werk.com<br>info@werk.com</p>
                            </div>
                        </div>
                        
                        <div class="d-flex">
                            <div class="me-4">
                                <i class="bi bi-clock-fill contact-icon"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Working Hours</h5>
                                <p>24/7</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        How do I book a handyman?
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Booking a handyman is easy! Simply search for the service you need, browse available professionals in your area, select your preferred handyman, and schedule an appointment at a time that works for you.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        What payment methods do you accept?
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        We accept various payment methods including credit/debit cards, bank transfers, and mobile money. All payments are processed securely through our platform.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        What if I'm not satisfied with the service?
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Customer satisfaction is our priority. If you're not completely satisfied with the service, please contact our support team within 24 hours and we'll work to make it right, which may include a refund or arranging for another handyman to complete the job.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
        How do I become a handyman on Werk?
      </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
      <div class="accordion-body">
         We're always looking for skilled professionals! Visit our "Become a Handyman" page to start your application. You'll need to provide proof of your skills, identification, and pass our vetting process. Qualified applicants will be onboarded to our platform.
      </div>
    </div>
  </div>
</div>

<!-- Required Bootstrap JS -->

    <!-- Footer -->
     <?php
        include "partials/footer.php";
    
        ?>

