<?php 
session_start();
if (isset($_SESSION['userType'])) {
  if (isset($_SESSION['userType']) && !in_array($_SESSION['userType'], ['admin', 'Farmer', 'Seller'])) {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login');
    exit();
  }
   
}
if (isset($_POST['productId'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();
  date_default_timezone_set("Asia/Kolkata");
  $today = date("Y-m-d");
  $time = date("H:i:s");

  extract($_POST);

  $countUser = $crud->Delete("product_details","`product_id`='$productId'");
  if ($countUser) {
    $data['successMessage'] = "User Deleted Successfully";
  } else {
      $data['errorMessage'] = "Error Deleting User.";
  }
    
  echo json_encode($data);
}
?>