<?php
session_start();

require_once "classes/Site.php";
require_once "classes/User.php";
$site = new Site;
$user = new User;
$services = $site->fetch_all_services();

$userid = $_SESSION['useronline']['id'];
$client_id = $user->get_client_id($userid);

// Check if client profile is missing
if (!$client_id ) {
    $_SESSION['usermessage'] = "Please complete your profile first.";
    header("Location: client_settings.php");
    exit();
}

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
        body {
      background-color: #f8f9fa;
    }
    .form-container {
      max-width: 700px;
      margin: 50px auto;
      background: #fff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }
    .form-title {
      font-weight: bold;
      margin-bottom: 20px;
    }
    .btn-submit {
      background-color: #f39c12;
      color: white;
      font-weight: bold;
    }
    </style>
</head>
<body>
     
       <!-- navbar section --> 
        <?php
        include "partials/header.php";
    
        ?>

        <div class="container form-container">
    <h3 class="form-title text-center">Create a New Job</h3>
    <?php
    
     if(isset($_SESSION['usererror'])){
      echo "<p class='alert alert-danger'>".$_SESSION['usererror']."</p>";
      unset($_SESSION['usererror']);}

    
    ?>
    <form action="process/process_job.php" method="POST" enctype="multipart/form-data">
      
            <div class="mb-3">
              <label for="job_title" class="form-label">Job Title</label>
              <input type="text" name="job_title" id="job_title" class="form-control" placeholder="e.g. Fix Leaking Pipe" required>
            </div>

            <div class="mb-3">
              <label for="job_desc" class="form-label">Job Description</label>
              <textarea name="job_desc" id="job_desc" class="form-control" rows="4" placeholder="Provide detailed description..." required></textarea>
            </div>
            <div class="mb-3">
                <label for="job_address" class="form-label">Address</label>
                <input type="text" name="job_address" id="job_address" class="form-control" placeholder="e.g. 21, Ogudu Road, Lagos" required>
              </div>

          <div class="mb-3">
              <label for="job_state" class="form-label">State</label>
              <select name="job_state" id="state" class="form-select" required>
                  <option value="">-- Select State --</option>
                 <?php
                    $states = $site->get_all_states();
                    if ($states) {
                        foreach ($states as $state) {
                            echo '<option value="'.$state['id_no'].'">'.$state['state'].'</option>';
                        }
                    }
                  ?>
              </select>
          </div>

      <!-- Local Government Dropdown -->
              <div class="mb-3">
                  <label for="job_lga" class="form-label">Local Government</label>
                  <select name="job_lga" id="lga" class="form-select" required>
                      <option value="">-- Select Local Government --</option>
                      <!-- You will loop LGAs based on selected state -->
                  </select>
              </div>

            <div class="mb-3">
              <label for="job_category" class="form-label">Service Category</label>
              <select name="job_category" id="job_category" class="form-select" required>
                <option value="">-- Select a Category --</option>
                <?php
                foreach ($services as $service) {
                  
                ?>
                <option value="<?php echo $service['id_services']?>"><?php echo $service['services_name']?></option>
                <?php
                }
                ?>
              </select>
            </div>

            
          <div class="mb-3">
              <label for="job_date" class="form-label">Schedule Date</label>
              <input type="date" name="job_date" id="job_date" class="form-control" required>
          </div>

          <div class="mb-3">
              <label for="job_time" class="form-label">Schedule Time</label>
              <input type="time" name="job_time" id="job_time" class="form-control" required>
          </div>
            <div class="text-center">
              <button type="submit" class="btn btn-submit px-4">Create Job</button>
            </div>

    </form>
  </div>
    
    <!-- Footer -->
    <?php
    
        include "partials/footer.php"
    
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
           
        });

   </script>