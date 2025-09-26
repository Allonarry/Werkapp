<?php
session_start();
require_once "classes/Admin.php";
require_once "adminguard.php";
$admin1 = new Admin;
$deets = $admin1->fetch_admin_details($_SESSION['adminonline']);



?>

<style>

    .service-form-container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .service-form-title {
            color: #2c3e50;
            margin-bottom: 25px;
            text-align: center;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #f39c12;
            outline: none;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-submit {
            background-color: #f39c12;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: block;
            width: 100%;
            margin-top: 20px;
        }

        .form-submit:hover {
            background-color: #e67e22;
        }

        .image-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
            margin-top: 10px;
            display: none;
            border: 1px solid #ddd;
        }

        .required-field::after {
            content: " *";
            color: #e74c3c;
        }

        @media (max-width: 768px) {
            .service-form-container {
                padding: 20px;
                margin: 20px 15px;
            }
        }


</style>


<?php

require_once "partials/header.php";


?>
<div style="max-width:800px;margin:30px auto 0;">
    <a href="admindashboard.php" class="btn btn-secondary" style="margin-bottom:20px;display:inline-block;">
        &larr; Back to Dashboard
    </a>
</div>
  <div class="container">
        <div class="service-form-container">
            <h1 class="service-form-title">Add New Service</h1>
            <?php
                                        if(isset($_SESSION['adminerror'])){
                                        echo "<p class='alert alert-danger'>".$_SESSION['adminerror']."</p>";
                                        unset($_SESSION['adminerror']);
                                        }

                                        if(isset($_SESSION['adminmessage'])){
                                        echo "<p class='alert alert-success'>".$_SESSION['adminmessage']."</p>";
                                        unset($_SESSION['adminmessage']);
                                        }
                                    ?>
            <form action="process/process_service.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="service_name" class="form-label required-field">Service Name</label>
                    <input type="text" id="service_name" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="service_image" class="form-label required-field">Service Image</label>
                    <input type="file" id="service_image" name="service_image" class="form-control"  required>
                </div>

                <div class="form-group">
                    <label for="service_desc" class="form-label required-field">Description</label>
                    <textarea id="service_desc" name="desc" class="form-control" required></textarea>
                </div>

                <div class="form-group">
                    <label for="amt" class="form-label required-field">Service Amount (₦)</label>
                    <input type="number" id="amt" name="amt" class="form-control" required>
                </div>

                <button type="submit" class="form-submit" name="btn">Add Service</button>
            </form>
        </div>
    </div>
    



<!-- Footer -->
<?php

require_once "partials/footer.php";

?>