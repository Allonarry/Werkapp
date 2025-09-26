<?php
    session_start();
    require_once "../classes/utility.php";
    require_once "../classes/User.php";
    $user = new User;
    if(isset($_POST['btn'])){
        //retrieve form data , sanitize and validate
        $fname = ucfirst(sanitize($_POST['fname']));
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $usertype = $_POST['usertype'];
        
               
       $pass1 = trim($_POST['pass1']);
        $pass2 = trim($_POST['pass2']);

        if(empty($fname) || empty($email) || empty($phone) || empty($pass1) || empty($usertype)){
            $_SESSION['usererror'] = "All fields must be completed";
            header("location:../signup.php#reg");
            exit;
        }
        else if($pass1 !== $pass2){
                $_SESSION['usererror'] = "The two passwords must match";
                header("location:../signup.php#reg");
                exit;
        }
        elseif($user->check_email_exists($email) == true){
            $_SESSION['usererror'] = "The email already exists";
            header("location:../signup.php#reg");
            exit;
        }
        else{
            $us = $user->insert_user($fname,$email,$pass1,$phone,$usertype);
            if($us){
                $_SESSION['usermessage'] = "An account has been created for you. Please Login"; 
                header("location:../login.php");
                exit;
            }else{
                $_SESSION['usererror'] = "Something went wrong, registration failed";
                header("location:../signup.php#reg");
                exit;
            }
        }

    }else{
        header("location:../signup.php");
        exit;
    }


?>