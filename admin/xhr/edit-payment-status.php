<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (isset($_SESSION['userType'])) {
  if ($_SESSION['userType']!="admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login.php');
    exit();
  }
   
}

if (isset($_POST['orderId'])) {
  $id = $_POST['orderId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readUsers =$crud->Read("customers_order","`orderId`='$id'");
  if ($readUsers) {
    $data['orderId']=$id;
    
    $data['status']=$readUsers[0]['payment_status'];
  } else {
    $data['errorMessage']="User not found.";
  }

  echo json_encode($data);
}
?>