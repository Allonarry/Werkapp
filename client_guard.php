<?php
session_start();


if(!isset($_SESSION['user']) || $_SESSION['user']['type'] != 'clients') {
    header("Location: login.php");
    exit();
}


?>