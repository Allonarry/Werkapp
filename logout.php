<?php
    session_start();
    require_once "classes/User.php";

    $user = new User;
    $user->logout();
    header("location:login.php");
    exit;

?>