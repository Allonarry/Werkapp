<?php
session_start();
require_once "../classes/utility.php";
require_once "../classes/User.php";

if (isset($_POST["btn"])) {
    // Sanitize inputs
    $fullname = sanitize($_POST["fullname"]);
    $phone = sanitize($_POST["phone"]);
    $bio = ucfirst(sanitize($_POST["bio"]));
    $id_services = !empty($_POST['job_category']) ? (int)$_POST['job_category'] : null;
    $state_id = !empty($_POST['state_id']) ? (int)$_POST['state_id'] : null;
    $lga_id = !empty($_POST['lga_id']) ? (int)$_POST['lga_id'] : null;
    $user_id = $_SESSION["useronline"]["id"];

    // Validate required fields
    if (empty($fullname) || empty($phone) || empty($bio) || empty($state_id) || empty($lga_id) || empty($id_services)) {
        $_SESSION['usererror'] = "All fields are required";
        header("location:../handyman_settings.php");
        exit;
    }

    // Handle profile picture upload
    $dp_name = "";
    if (isset($_FILES["profile_pic"]) && $_FILES["profile_pic"]["error"] === 0) {
        $filename = $_FILES["profile_pic"]["name"];
        $filetmp = $_FILES["profile_pic"]["tmp_name"];
        $filesize = $_FILES["profile_pic"]["size"];
        $file_type = $_FILES["profile_pic"]["type"];

        if ($filesize > 5 * 1024 * 1024) {
            $_SESSION['usererror'] = "Picture file is too large (max 5MB)";
            header("location:../handyman_settings.php");
            exit;
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file_type, $allowed_types)) {
            $_SESSION['usererror'] = "Only JPEG, PNG, JPG images are allowed";
            header("location:../handyman_settings.php");
            exit;
        }

        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        $dp_name = "werkapp_" . time() . "." . $ext;

        if (!move_uploaded_file($filetmp, "../uploads/$dp_name")) {
            $_SESSION['usererror'] = "Unable to upload picture now";
            header("location:../handyman_settings.php");
            exit;
        }
    } else if (isset($_FILES["profile_pic"]) && $_FILES["profile_pic"]["error"] !== 4) {
        // 4 means no file uploaded, so skip error only if not 4
        $_SESSION['usererror'] = "There was an error with your image upload";
        header("location:../handyman_settings.php");
        exit;
    } else {
        // No new file uploaded – keep existing picture
        $u = new User();
        $existing = $u->get_handyman_profile($user_id);
        $dp_name = $existing['profile_picture'] ?? "";
    }

    // Update handyman profile
    $u = new User();
    $response = $u->update_handyman_detail($user_id, $fullname, $phone, $bio, $dp_name, $state_id, $lga_id, $id_services);

    if ($response) {
        $_SESSION['usermessage'] = "Profile updated successfully";

        // Refresh session profile picture
        $updatedUser = $u->get_user_by_id($user_id);
        if ($updatedUser) {
            $_SESSION['useronline']['profile_picture'] = $updatedUser['profile_picture'] ?? '';
        }

        header("location:../handyman_dashboard.php");
        exit;
    } else {
        $_SESSION['usererror'] = "Failed to update profile. Please try again.";
        header("location:../handyman_settings.php");
        exit;
    }
}
