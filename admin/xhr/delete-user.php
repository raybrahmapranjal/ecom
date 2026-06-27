<?php 
session_start();
if (isset($_SESSION['userType'])) {
  if ($_SESSION['userType']!="admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login');
    exit();
  }
   
}
if (isset($_POST['userId'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();
  date_default_timezone_set("Asia/Kolkata");
  $today = date("Y-m-d");
  $time = date("H:i:s");

  extract($_POST);

  $countUser = $crud->Delete("admin","`id`='$userId'");
  if ($countUser) {
    $response = ['status' => 'success', 'message' => 'User Deleted successfully.'];
    // $data['successMessage'] = "User Deleted Successfully";
  } else {
    $response = ['status' => 'error', 'message' => 'Error Deleting User.'];

      // $data['errorMessage'] = "Error Deleting User.";
  }
    
  echo json_encode($response);
}
?>