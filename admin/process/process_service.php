<?php
session_start();
require_once "../classes/utility.php";
require_once "../classes/Admin.php";
if (isset($_POST["btn"])) {
   // retrive all form values and sanitize
    $sname = ucfirst(sanitize($_POST["name"]));
    $desc = sanitize($_POST["desc"]);
     $amt = sanitize($_POST["amt"]);
     $admin_id = $_SESSION["adminonline"];

   //validate
   if (empty($sname) || empty($desc) || empty($amt)) {
        $_SESSION['adminerror'] = "All fields are required";
            header("location:../services_insert.php");
            exit;
   }
   //retrieve the file details
   $filename =  $_FILES["service_image"]["name"];
   $filetmp = $_FILES["service_image"]["tmp_name"];
   $filesize = $_FILES["service_image"]["size"];
   $fileerror = $_FILES["service_image"]["error"];
   if ($fileerror > 0) {
            $_SESSION['adminerror'] = "Please provide an image";
            header("location:../services_insert.php");
            exit;
   }
   if ($filesize > 1020 * 1024 * 15) {
            $_SESSION['adminerror'] = "Picture file is too large";
            header("location:../services_insert.php");
            exit;
   }

   // to do : validate image type 

   //give the image unique name 
   $image_name = "werkapp". "_" . time(). "_" . $filename;
   //upload the file to the server 
   $res = move_uploaded_file($filetmp, "../../uploads/$image_name");
   //call amethod that accepts all the details and update in db
   if($res){
        $a = new Admin;
        $respone = $a->insert_services($sname,$image_name,$desc,$amt);
        if ($respone) {
            $_SESSION['adminmessage'] = "Service Inserted successfully";
            header("location:../services_insert.php");
            exit;
        } else {
            $_SESSION['adminerror'] = "Unable to update your profile. Try again later";
            header("location:../services_insert.php");
            exit;
        }
        
   }else {
            $_SESSION['adminerror'] = "Unable to upload picture now";
            header("location:../services_insert.php");
            exit;
   }
}


?>