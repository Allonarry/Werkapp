<?php
    session_start();

    require_once "classes/User.php";
    // $guest = new Guest;
    // $guestonline = isset($_SESSION['guestonline']) ? $_SESSION['guestonline']:"";
    // $deets = $guest->get_guest($guestonline);

    // require_once "partials/header.php";
    // require_once "classes/Site.php";

    // $site = new Site;
    // $active = $site->fetch_active_stories();
    
  
  ?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
	<link rel="stylesheet" type="text/css" href="main.css">
	<link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css">
	<title>Werk</title>
	<style>
		*{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        
        

        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo h1 {
            color: #2c3e50;
            font-size: 28px;
        }

        .logo span {
            color: #f39c12;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #f39c12;
            outline: none;
        }

        .user-type {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .user-option {
            flex: 1;
        }

        .user-option input[type="radio"] {
            display: none;
        }

        .user-option label {
            display: block;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .user-option input[type="radio"]:checked + label {
            border-color: #f39c12;
            background-color: rgba(243, 156, 18, 0.1);
        }

        .user-option i {
            font-size: 24px;
            margin-bottom: 10px;
            color: #7f8c8d;
            display: block;
        }

        .user-option input[type="radio"]:checked + label i {
            color: #f39c12;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background-color: #f39c12;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #e67e22;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
        }

        .login-link a {
            color: #f39c12;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }


       
            .user-type {
                flex-direction: column;
                gap: 10px;
            }
        
	</style>
</head>
<body>
		<!-- nav bar section -->
             <?php
                 include "partials/header.php";
    
             ?>

            <!-- Hero Section -->
    <div class="container">
        <div class="form-container">
            <div class="logo">
                <h1>Werk<span>.</span></h1>
                <p>Create your account</p>
                 <?php
                    if(isset($_SESSION['usererror'])){
                    echo "<p class='alert alert-danger'>".$_SESSION['usererror']."</p>";
                    unset($_SESSION['usererror']);
                    }

                    if(isset($_SESSION['usermessage'])){
                    echo "<p class='alert alert-success'>".$_SESSION['usermessage']."</p>";
                    unset($_SESSION['usermessage']);
                    }
                  ?>
            </div>

            <form id="registrationForm" method="post" action="process/process_signup.php">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fname" placeholder="Enter your fullname">
                   
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                    
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="pass1" placeholder="Enter your password">
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="pass2" placeholder="Confirm password">
                </div>

                <div class="user-type">
                    <div class="user-option">
                        <input type="radio" id="client" name="usertype" value="clients" checked>
                        <label for="client">
                            <i class="fas fa-user"></i>
                            I'm a Client
                        </label>
                    </div>
                    <div class="user-option">
                        <input type="radio" id="handyman" name="usertype" value="handyman">
                        <label for="handyman">
                            <i class="fas fa-tools"></i>
                            I'm a Handyman
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn" name="btn">Create Account</button>
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Log in</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php
        include "partials/footer.php";
    
    ?>

