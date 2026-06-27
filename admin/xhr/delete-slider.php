<?php 
session_start();
if (isset($_SESSION['userType'])) {
  if ($_SESSION['userType']!="admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login');
    exit();
  }
   
}
if (isset($_POST['sliderId'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();
  date_default_timezone_set("Asia/Kolkata");
  $today = date("Y-m-d");
  $time = date("H:i:s");

  extract($_POST);

  $countUser = $crud->Delete("home_slider","`id`='$sliderId'");
  if ($countUser) {
    $data['successMessage'] = "Banner Deleted Successfully";
  } else {
      $data['errorMessage'] = "Error Deleting Category.";
  }
    
  echo json_encode($data);
}
?>