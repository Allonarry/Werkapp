<?php
    if(!isset($_SESSION['adminonline'])){
        $_SESSION['adminerror'] = "You must be logged in to access this page";
        header("location:adminlogin.php");
        exit;
    }
?>