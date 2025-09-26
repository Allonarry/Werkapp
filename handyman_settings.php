<?php
// clients_dashboard.php

// clients_dashboard.php - MUST be at VERY TOP (before any HTML)
session_start();

// Verify BOTH id and type exist
if (!isset($_SESSION['useronline']['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['useronline']['type'] !== 'handyman') {
    header("Location: login.php");
    exit();
}

// Then include your User class
require_once "classes/User.php";
$user = new User();
$handyman = $user->get_handyman_profile($_SESSION['useronline']['id']);

require_once "classes/Site.php";
$site = new Site();
$states = $site->get_all_states();
$services = $site->fetch_all_services();

// Get LGAs for the handyman's current state (if set)
     if (isset($handyman['state_id'])) {
         $lgas = $site->get_lgas_by_state($handyman['state_id']);
     } else {
         $lgas = []; // Handle case when state_id does not exist
     }
     

    //      echo '<pre>';
    //  print_r($handyman);
    //  echo '</pre>';
     
     
if (isset($_POST['state_id'])) {
    $stateId = $_POST['state_id'];
    // process $stateId
} else {
    $stateId = null; // or handle it another way
    // echo "State ID not provided.";
}

// echo '<pre>States: '; print_r($states); echo '</pre>';
// echo '<pre>Handyman: '; print_r($handyman); echo '</pre>';

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="main.css">
    <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
    <title>My Dashboard - Werk Client</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        /* Dashboard Layout */
        .dashboard {
            flex: 1; 
            margin-bottom: 50px;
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
            margin-bottom: 30px; 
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

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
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
            resize: vertical;
            min-height: 80px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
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
        }
    </style>
</head>
<body>
    <!-- navbar section --> 
    <?php include "partials/header.php"; ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="service-card" style="max-width: 800px; margin: 30px auto;">
                <div class="service-content">
                    <?php
                        if(isset($_SESSION['usererror'])){
                        echo "<p class='alert alert-danger'>".$_SESSION['usererror']."</p>";
                        unset($_SESSION['usererror']);
                        }

                        if(isset($_SESSION['usermessage'])){
                        echo "<p class='alert alert-success'>".$_SESSION['usermessage']."</p>";
                        unset($_SESSION['usermessage']);
                        }
                    ?>
                    <h3 style="color: #2c3e50; border-bottom: 2px solid #f39c12; padding-bottom: 10px; margin-bottom: 25px;">
                        Update Your Profile
                    </h3>
                    
                    <form id="profileForm" method="POST" action="process/process_handyman_settings.php" enctype="multipart/form-data">
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; color: #2c3e50;">Fullname</label>
                            <input type="text" class="form-control" name="fullname" value="<?php echo isset($handyman['user_fullname']) ? $handyman['user_fullname'] : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; color: #2c3e50;">Phone Number</label>
                            <input type="tel" class="form-control" name="phone" 
                                   value="<?php echo isset($handyman['user_pnumber']) ? $handyman['user_pnumber'] : ''; ?>">
                        </div>

                         <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; color: #2c3e50;">Your Bio</label>
                            <textarea name="bio" class="form-control"><?php echo isset($handyman['bio']) ? $handyman['bio'] : ''; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="job_category" class="form-label">Service Category</label>
                            <select name="job_category" id="job_category" class="form-select" required>
                                <option value="">-- Select a Category --</option>
                                    <?php foreach($services as $service): ?>
                                        <option value="<?php echo $service['id_services']?>" 
                                            <?php echo (isset($handyman['id_services']) && $handyman['id_services'] == $service['id_services']) ? 'selected' : ''; ?>>
                                            <?php echo $service['services_name']?>
                                        </option>
                                    <?php endforeach; ?>
                            </select>
                     </div>
                        
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px; color: #2c3e50;">State</label>
                        <select name="state_id" id="state" class="form-control" required>
                            <option value="">Select State</option>
                            <?php foreach($states as $state): ?>
                                <option value="<?php echo $state['id_no']; ?>" 
                                    <?php echo ($state['id_no'] == $handyman['state_id']) ? 'selected' : ''; ?>>
                                    <?php echo $state['state']; ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; color: #2c3e50;">Local Government</label>
                            <select name="lga_id" id="lga" class="form-control" required>
                                <option value="">Select LGA</option>
                                <?php foreach($lgas as $lga): ?>
                                <option value="<?= $lga['id_no'] ?>" <?= ($lga['id_no'] == $handyman['lga_id']) ? 'selected' : '' ?>>
                                    <?= $lga['local_govt'] ?>
                                </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        
                        
                        
                        <div class="form-group" style="margin-bottom: 25px;">
                            <label style="display: block; margin-bottom: 8px; color: #2c3e50;">Profile Photo</label>
                            <?php
                            if (isset($client['profile_picture']) && !empty($client['profile_picture'])) {
                            ?>
                                <div style="margin-bottom: 15px;">
                                    <img src="uploads/<?php echo $client['profile_picture']; ?>" 
                                        alt="Current Profile Photo" width="100" 
                                        style="border-radius: 4px; border: 1px solid #eee;">
                                </div>
                            <?php
                            }
                            ?>
                            <input type="file" class="form-control" name="profile_pic" accept="image/*">
                            <small style="display: block; margin-top: 5px; color: #7f8c8d; font-size: 0.8rem;">
                                Max size 5MB (JPEG, PNG, JPG)
                            </small>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" name="btn">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>


       
<!-- Required Bootstrap JS -->

    <!-- Footer -->
     <?php
        include "partials/footer.php";
    
        ?>

 <script src="assets/jquery-3.7.1.min.js"></script>
   <script>
       $(function(){
            
             $("#state").change(function(){
                //what is the current selected option
                var typeSelected = $("#state").val();
                if(typeSelected == ""){
                    alert("Please Select a State")
                    $("#lga").empty().append('<option value="">Select State</option>');
                }else{
                    //make an AJX call to get the cities for the selected destination
                   $("#lga").load("process/process_lga.php?state_id="+typeSelected)
                }

                   
                    
            });
           
        })

   </script>