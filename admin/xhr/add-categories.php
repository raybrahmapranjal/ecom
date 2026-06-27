<?php
session_start();

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

include '../../classes/Crud.php';
$crud = new Crud();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['catName'])) {
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    $catName = $_POST['catName']; 
    $data = [];

    $countCat = $crud->Count("categories", "`cat_name` = '$catName'");
    if ($countCat > 0) {
        $data['errorMessage'] = "Category name already exists.";
        echo json_encode($data);
        exit();
    } else {

        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            $target_dir = "../images/categories/";
       
            $resizedImage = $crud->resizeImage($_FILES["image"], 250, $target_dir);

            if (strpos($resizedImage, 'Error') !== false) {
                $data['errorMessage'] = $resizedImage;
                echo json_encode($data);
                exit();
            }


            $data = [
                'cat_name' => $catName,
                'cat_image' => str_replace("../", "", $resizedImage),  
                'date_uploaded' => $today,
                'status' => 1,
            ];

   
            $create = $crud->Create($data, "categories");


            if ($create) {
                $data['successMessage'] = "Category created successfully!";
            } else {
                $data['errorMessage'] = "Error creating category.";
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
