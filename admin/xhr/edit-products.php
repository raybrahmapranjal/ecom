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

if (isset($_POST['productId'])) {
  $id = $_POST['productId'];
  include '../../classes/Crud.php';
  $crud = new Crud();

  // Fetch product details
  $productDetails = $crud->Read("product_details", "`product_id`='$id'");
  if ($productDetails) {
    $product = $productDetails[0];
    $data = [
      'productId' => $product['product_id'],
      'productName' => $product['product_name'],
      'originalPrice' => $product['old_price'],
      'discountPrice' => $product['new_price'],
      'productDetails' => $product['product_details'],
      'productDescription' => $product['product_description'],
      'status' => $product['status'],
      'image1' => $product['img1'],
      'image2' => $product['img2'],
      'image3' => $product['img3'],
      'image4' => $product['img4'],
    ];
  } else {
    $data = ['errorMessage' => "Product not found."];
  }

  echo json_encode($data);
  exit();
}
?>
