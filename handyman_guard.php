<?php
session_start();


if(!isset($_SESSION['user']) || $_SESSION['user']['type'] != 'handyman') {
    header("Location: login.php");
    exit();
}


?>