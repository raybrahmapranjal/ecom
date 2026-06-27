<?php
session_start();

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

if (isset($_POST['banner_name'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    $banner_name = $_POST['banner_name'];
    $category = $_POST['category'];
    $data = [];

    $countCat = $crud->Count("add_three_banners", "`name` = '$banner_name'");
    if ($countCat > 0) {
        $data['errorMessage'] = "Banner name already exists.";
        echo json_encode($data);
        exit();
    } else {
  
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

            $target_dir = "images/add_three_banners/";
            $resizedImage = $crud->resizeImage($_FILES["image"], 250, "../" . $target_dir); 

            if (strpos($resizedImage, 'Error') !== false) {
                $data['errorMessage'] = $resizedImage;  
                echo json_encode($data);
                exit();
            }


            $data = [
                'name' => $banner_name,
                'cat_ID' => $category,
                'image' => str_replace("../", "", $resizedImage), 
                'date_uploaded' => $today,
                'status' => 1,
            ];

         
            $create = $crud->Create($data, "add_three_banners");

          
            if ($create) {
                $data['successMessage'] = "Banner added successfully!";
            } else {
                $data['errorMessage'] = "Error creating banner.";
            }
        } else {
            $data['errorMessage'] = "No file uploaded.";
        }
    }

 
    echo json_encode($data);
 
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['errorMessage' => 'Error encoding JSON response']);
    }
}
?>
