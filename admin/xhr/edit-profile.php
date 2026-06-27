<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (isset($_SESSION['userType']) && !in_array($_SESSION['userType'], ['admin', 'Farmer', 'Seller'])) {
  $_SESSION['errorLogin'] = "Access Denied!";
  header('location: ../login');
  exit();
}

if (isset($_POST['userID'])) {
  $id = $_POST['userID'];
  include '../../classes/Crud.php';
  $crud = new Crud();

  // Fetch product details
  $productDetails = $crud->Read("admin", "`id`='$id'");
  if ($productDetails) {
    $product = $productDetails[0];
    $data = [
      'userId' => $id,

      'username' => $product['username'],
      'email' => $product['email'],

      'phone' => $product['phone'],
      'userType' => $product['userType'],
      'image' => $product['user_image'],
      'company' => $product['company'],
      // 'seller_docs' => $product['seller_docs'],
      'image' => $product['seller_docs'],
      
    ];
  } else {
    $data = ['errorMessage' => "Category not found."];
  }

  echo json_encode($data);
  exit();
}
?>
