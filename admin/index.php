<?php
    session_start();

    if(isset($_SESSION['adminonline'])){
        header("location:dashboard.php");
        exit;
    }else{
        header("location:adminlogin.php");
        exit;
    }
?>