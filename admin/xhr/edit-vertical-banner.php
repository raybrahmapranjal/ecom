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

  // Fetch banner details
  $bannerDetails = $crud->Read("vertical_banner", "`id`='$id'");
  if ($bannerDetails) {
    $banner = $bannerDetails[0];
    $data = [
      'id' => $banner['id'],
      'name' => $banner['name'],
      'category' => $banner['cat_ID'],
      'status' => $banner['status'],
      'image' => $banner['image'],
      
    ];
  } else {
    $data = ['errorMessage' => "Banner not found."];
  }

  echo json_encode($data);
  exit();
}
?>
