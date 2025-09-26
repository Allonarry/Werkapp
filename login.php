<?php

session_start();
require_once "classes/User.php";


?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
	<link rel="stylesheet" type="text/css" href="main.css">
	<link rel="stylesheet" type="text/css" href="fontawesome/css/fontawesome.css">
	<title>Werk</title>
	<style>
        .form-container {
        max-width: 400px;
        margin: 0 auto;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        background: white;
        align-self: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .logo h1 {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        
    }

    .logo h1 span {
        color: #f39c12;
    }

    .logo p {
        color: #666;
        margin-bottom: 2rem;
    }

    /* Form Elements */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #444;
    }

    .form-group input {
        width: 100%;
        padding: 0.8rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-group input:focus {
        outline: none;
        border-color: #f39c12;
    }

    /* Button Styling with ID Selector */
    #login-button {
        width: 100%;
        padding: 1rem;
        background-color: #f39c12;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
        margin-bottom: 1.5rem;
    }

    #login-button:hover {
        background-color: #e67e22;
    }

    /* Form Footer */
    .form-footer {
        display: flex;
        justify-content: space-between;
        font-size: 0.9rem;
    }

    .form-footer a {
        color: #f39c12;
        text-decoration: none;
        transition: color 0.2s;
    }

    .form-footer a:hover {
        color: #f39c12;
        text-decoration: underline;
    }
	</style>
</head>
<body>
	
    <!-- Header Section -->
             <?php
                 include "partials/header.php";
    
            ?>

     
            
            <!-- Form Column -->
           <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <div class="form-container">
                            <div class="logo">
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
                                <h1>Werk<span>.</span></h1>
                                <p>Welcome back! Please login to continue</p>
                            </div>

                            <form action = "process/process_login.php" method="post">
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" placeholder="Enter Email">
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" id="password" name="password" placeholder="Enter Password">
                                </div>

                                <button type="submit" id="login-button" class="btn" name="btn">Login</button>

                                <div class="form-footer">
                                    <a href="#">Forgot password?</a>
                                    <a href="signup.php">Create account</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
        </div>
                        

    <!-- Footer -->
     <?php
        include "partials/footer.php";
    
        ?>

</body>
</html>