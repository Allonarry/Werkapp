<?php

session_start();
require_once "../classes/utility.php";
require_once "../classes/Admin.php";

$admin = new Admin;

if(isset($_POST['btn'])){
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']);

    $data = $admin->admin_login($email,$password);
    if($data !== false){
         $_SESSION['adminonline'] = $data; //login has been stored
          header("location:../admindashboard.php");
            exit;
    }else{
         $_SESSION['adminerror'] = "Invalid Username or Password";
        header("location:../adminlogin.php");
        exit;
    }
   

   
}else{
    $_SESSION['adminerror'] = "Please Login";
    header("location:../adminlogin.php");
    exit();
}

?>