<?php
session_start();

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

if (isset($_POST['catId'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    extract($_POST);  

    $catId = $_POST['catId'];
    // $catname = $crud->escape_string(trim($catname)); 
    $status = isset($status) ? (int)$status : 0;  

    $countCategory = $crud->Count("categories", "`cat_id`='$catId'");

    if ($countCategory > 0) {

        $data = [
            'cat_name' => $catname,
            'status' => $status,
            'date_updated' => $today,
        ];


        if (!empty($_FILES["image"]["name"])) {
 
            $target_dir = "../images/categories/";
            $resizedImage = $crud->resizeImage($_FILES["image"], 250, $target_dir); 
            if (strpos($resizedImage, 'Error') !== false) {
 
                $response['errorMessage'] = $resizedImage;
                echo json_encode($response);
                exit();
            }

            $data['cat_image'] = str_replace("../", "", $resizedImage);
        }

 
        $updateCategory = $crud->Update("categories", $data, "`cat_id`='$catId'");

        if ($updateCategory) {
            $response['successMessage'] = "Category updated successfully.";
        } else {
            $response['errorMessage'] = "Failed to update category.";
        }
    } else {
        $response['errorMessage'] = "Category Not Found.";
    }
} else {
    $response['errorMessage'] = "Invalid request.";
}

echo json_encode($response);
?>
