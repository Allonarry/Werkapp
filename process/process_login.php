<?php
// process_login.php
session_start();
require_once "../classes/User.php";

if(isset($_POST['btn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)) {
        $_SESSION['usererror'] = "All fields must be completed";
        header("Location: ../login.php");
        exit();
    }
    
    $user = new User();
    $user_id = $user->user_login($email, $password);
    
    if($user_id) {
        $user_type = $user->get_user_type($user_id);
        
        // Set COMPLETE session data
        $userinfo = $user->get_user_by_id($user_id); 

        $_SESSION['useronline'] = [
            'id' => $user_id,
            'email' => $userinfo['user_email'],
            'type' => $userinfo['user_type'],
            'profile_picture' => $userinfo['profile_picture'] ?? ''
        ];
        
       
        switch($user_type) {
            case 'clients':
                header("Location: ../clients_dashboard.php");
                break;
            case 'handyman':
                header("Location: ../handyman_dashboard.php");
                break;
            default:
                header("Location: ../dashboard.php");
        }
        exit();
    } else {
        header("Location: ../login.php");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>


