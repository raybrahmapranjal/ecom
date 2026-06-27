<?php 
session_start();
if (empty($_SESSION['this_user_id'])) {
   $_SESSION['errorLogin'] = "Access Denied!";
   header('location: login');
   exit();
} else {
   include '../classes/Crud.php';
   $crud = new Crud();
   date_default_timezone_set("Asia/Kolkata");
   $today = date("Y-m-d");
   $time = date("H:i:s");
   $sessionName =  $_SESSION['this_user_username'];
   $userType = $_SESSION['userType'];
   $userID = $_SESSION['this_user_id'];

   
}

$filename = basename($_SERVER['PHP_SELF']);
$pathinfo = pathinfo($filename);
$pageName = basename($filename, '.' . $pathinfo['extension']);
$pageName = ucwords(str_replace("-", " ", $pageName)); 
$pageName = ucwords(str_replace("_", "", $pageName));
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light-theme">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Maxton | Bootstrap 5 Admin Dashboard Template</title>
    <!--favicon-->
    <link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
    <!-- loader-->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>

    <!--plugins-->
    <link
      href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="assets/plugins/metismenu/metisMenu.min.css"
    />
    <link
      href="assets/plugins/fancy-file-uploader/fancy_fileupload.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="assets/plugins/metismenu/mm-vertical.css"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="assets/plugins/simplebar/css/simplebar.css"
    />
    <!--bootstrap css-->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link
      href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;500;600&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css?family=Material+Icons+Outlined"
      rel="stylesheet"
    />
    <link href="plugins/sweetalert/sweetalert.css" rel="stylesheet" />
    <!--main css-->
    <link href="assets/css/bootstrap-extended.css" rel="stylesheet" />
    <link href="assets/css/custom.css" rel="stylesheet" />
    <link href="sass/main.css" rel="stylesheet" />
    <link href="sass/dark-theme.css" rel="stylesheet" />
    <link href="sass/blue-theme.css" rel="stylesheet" />
    <link href="sass/semi-dark.css" rel="stylesheet" />
    <link href="sass/bordered-theme.css" rel="stylesheet" />
    <link href="sass/responsive.css" rel="stylesheet" />
  </head>
