<?php
session_start();
require_once "../classes/Site.php";
require_once "../classes/User.php";

if (!isset($_SESSION['useronline']['id'])) {
    die("User not logged in");
}

//create a method that takes userid that is session as parameter returns the clientid

$site = new Site;
$user = new User;

$userid = $_SESSION['useronline']['id'];
$client_id = $user->get_client_id($userid);

if (!$client_id) {
    die(json_encode([
        'status' => 'error',
        'message' => 'Valid client profile required'
    ]));
}



// Get client profile to find clients_id for foreign ke



// Then retrieve form fields, sanitize and pass to create_job
$job_title = $_POST['job_title'] ?? '';
$job_desc = $_POST['job_desc'] ?? '';
$job_category = $_POST['job_category'] ?? '';
$job_state = $_POST['job_state'] ?? '';
$job_lga = $_POST['job_lga'] ?? '';
$job_address = $_POST['job_address'] ?? '';
$job_date = $_POST['job_date'] ?? '';
$job_time = $_POST['job_time'] ?? '';

$schedule_time = $job_date . " " . $job_time;

$inserted = $site->create_job($client_id, $job_title, $job_desc, $job_category, $job_state, $job_lga, $job_address, $schedule_time);

if ($inserted) {
     $_SESSION['usermessage'] = "Job Created Successfully."; 
    header("location:../clients_dashboard.php");
    exit;
} else {
    $_SESSION['usererror'] = "Something went wrong, Job Creation failed";
     header("location:../create_job.php");
    exit;
}
?>


