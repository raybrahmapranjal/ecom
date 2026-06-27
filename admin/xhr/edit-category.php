<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_SESSION['userType']) && $_SESSION['userType'] !== "admin") {
  $_SESSION['errorLogin'] = "Access Denied!";
  header('location: ../login');
  exit();
}

if (isset($_POST['catID'])) {
  $id = $_POST['catID'];
  include '../../classes/Crud.php';
  $crud = new Crud();

  // Fetch product details
  $productDetails = $crud->Read("categories", "`cat_id`='$id'");
  if ($productDetails) {
    $product = $productDetails[0];
    $data = [
      'catId' => $product['cat_id'],
      'catName' => $product['cat_name'],

      'status' => $product['status'],
      'image' => $product['cat_image'],
      
    ];
  } else {
    $data = ['errorMessage' => "Category not found."];
  }

  echo json_encode($data);
  exit();
}
?>
