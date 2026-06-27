<?php
session_start();

include 'classes/Crud.php';
$crud = new Crud();
$customerName = isset($_SESSION['this_user_name']) ? $_SESSION['this_user_name'] : '';
// $studID = isset($_SESSION['this_stud_id']) ? $_SESSION['this_stud_id'] : '';    
// $registrationID = isset($_SESSION['this_registration_id']) ? $_SESSION['this_registration_id'] : '';    
if(isset($_SESSION['customerId']) && !empty($_SESSION['customerId'])) {
    $loggedIn = true;
} else {
    $loggedIn = false;
}

      
// echo"views = ".$_SESSION['views']; 
 $filename=basename($_SERVER['PHP_SELF']);
   $pathinfo=pathinfo($filename);
   $pageName=basename($filename, '.' . $pathinfo['extension']);
   $pageName=ucwords(str_replace("-", " ", $pageName));
   $pageName=ucwords(str_replace("_", " ", $pageName));
   $pageName=ucfirst($pageName);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="bigboost">
    <meta name="keywords" content="bigboost">
    <meta name="author" content="bigboost">
    <link rel="icon" href="assets/images/favicon/12.png" type="image/x-icon"/>
    <link rel="shortcut icon" href="assets/images/favicon/12.png" type="image/x-icon"/>
    <title><?php echo $pageName;?> - Ecom</title>

    <!--Google font-->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">

    <!-- Icons -->
    <link href="https://db.onlinewebfonts.com/c/f93da376ceb535ea82334cf2854fc62f?family=themify" rel="stylesheet"> 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    <!-- Icons -->
    <link rel="stylesheet" type="text/css" href="assets/css/animate.css">
    <link rel="stylesheet" type="text/css" href="assets/css/flipclock.css">

    <!--Slick slider css-->
    <link rel="stylesheet" type="text/css" href="assets/css/slick.css">
    <link rel="stylesheet" type="text/css" href="assets/css/slick-theme.css">

    <!-- Bootstrap css -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">

    <!-- Themify icon -->
    <link rel="stylesheet" type="text/css" href="assets/css/themify-icons.css">

    <!-- Theme css -->
    <link rel="stylesheet" id="color" type="text/css" href="assets/css/color12.css">
    <link rel="stylesheet" id="color" type="text/css" href="assets/css/custom.css">
     <link rel="stylesheet" type="text/css" href="assets/css/color3.css" id="color" media="screen">
     <link href="admin/plugins/sweetalert/sweetalert.css" rel="stylesheet" />

</head>