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

if (isset($_POST['bannerID'])) {
  $id = $_POST['bannerID'];
  include '../../classes/Crud.php';
  $crud = new Crud();

  // Fetch slider details
  $bannerDetails = $crud->Read("add_three_banners", "`id`='$id'");
  if ($bannerDetails) {
    $slider = $bannerDetails[0];
    $data = [
      'id' => $slider['id'],
      'name' => $slider['name'],
      'category' => $slider['cat_ID'],
      'status' => $slider['status'],
      'image' => $slider['image'],
      
    ];
  } else {
    $data = ['errorMessage' => "Banner not found."];
  }

  echo json_encode($data);
  exit();
}
?>
