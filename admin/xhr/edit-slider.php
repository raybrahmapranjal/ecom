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

if (isset($_POST['sliderID'])) {
  $id = $_POST['sliderID'];
  include '../../classes/Crud.php';
  $crud = new Crud();

  // Fetch slider details
  $sliderDetails = $crud->Read("home_slider", "`id`='$id'");
  if ($sliderDetails) {
    $slider = $sliderDetails[0];
    $data = [
      'id' => $slider['id'],
      'name' => $slider['name'],
      'category' => $slider['cat_ID'],
      'status' => $slider['status'],
      'image' => $slider['image'],
      
    ];
  } else {
    $data = ['errorMessage' => "Slider not found."];
  }

  echo json_encode($data);
  exit();
}
?>
