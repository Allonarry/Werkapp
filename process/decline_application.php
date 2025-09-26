<?php
session_start();
header("Content-Type: application/json");

require_once "../classes/Site.php";
$site = new Site();

// Validate session and user type
if (!isset($_SESSION['useronline']) || $_SESSION['useronline']['type'] !== 'clients') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

// Validate input
$job_id = $_POST['job_id'] ?? null;
$handyman_id = $_POST['handyman_id'] ?? null;

if (!$job_id || !$handyman_id) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit();
}

// Decline the application
$response = $site->decline_job_application($job_id, $handyman_id);
echo json_encode($response);