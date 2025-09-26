<?php
session_start();
header("Content-Type: application/json");

require_once "../classes/Site.php";
$site = new Site();

if (!isset($_SESSION['useronline']) || $_SESSION['useronline']['type'] !== 'handyman') {
    echo json_encode([
        "status" => "error",
        "message" => "Only handymen can apply for jobs."
    ]);
    exit();
}

$userid = $_SESSION['useronline']['id'];
$job_id = $_GET['job_id'] ?? null;

if (!$job_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid job ID."
    ]);
    exit();
}

// call method in Site class
$response = $site->apply_for_job($userid, $job_id);
echo json_encode($response);
