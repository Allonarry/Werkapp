<?php
session_start();
require_once "../classes/utility.php";
require_once "../classes/User.php";
if (isset($_POST["btn"])) {
    // retrieve all form values and sanitize
    $fullname = sanitize($_POST["fullname"]);
    $phone = sanitize($_POST["phone"]);
    $address = sanitize($_POST["address"]);
    $user_id = $_SESSION["useronline"]["id"];

    // validate required fields
    if (empty($fullname) || empty($phone)) {  // Fixed this line
        $_SESSION['usererror'] = "Name and phone are required";
        header("location:../client_settings.php");
        exit;
    }

    // Handle file upload only if a file was selected
    $dp_name = null;
    if ($_FILES["profile_pic"]["error"] == UPLOAD_ERR_OK) {
        // File upload validation
        $filename = $_FILES["profile_pic"]["name"];
        $filetmp = $_FILES["profile_pic"]["tmp_name"];
        $filesize = $_FILES["profile_pic"]["size"];
        
        if ($filesize > 5 * 1024 * 1024) { // 5MB
            $_SESSION['usererror'] = "Picture file is too large (max 5MB)";
            header("location:../client_settings.php");
            exit;
        }
        
        // Validate file type
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $_SESSION['usererror'] = "Only JPG, JPEG, PNG files allowed";
            header("location:../client_settings.php");
            exit;
        }

        // Generate unique filename
        $dp_name = "werkapp_".time()."_".$filename;
        if (!move_uploaded_file($filetmp, "../uploads/$dp_name")) {
            $_SESSION['usererror'] = "Failed to upload image";
            header("location:../client_settings.php");
            exit;
        }
    }

    // Update database
    $u = new User;
    $response = $u->update_client_detail($user_id, $fullname, $phone, $address, $dp_name);
    
    if ($response) {
        $_SESSION['usermessage'] = "Profile Updated successfully";
        // Update session with new profile picture if changed
        if ($dp_name) {
            $_SESSION['useronline']['profile_picture'] = $dp_name;
        }
        header("location:../clients_dashboard.php");
    } else {
        $_SESSION['usererror'] = "Unable to update your profile. Try again later";
        header("location:../client_settings.php");
    }
    exit;
}
?>