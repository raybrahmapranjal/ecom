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
    $time = date("H:i:s");
    extract($_POST);

    $catId = $_POST['catId'];

    $countCategory = $crud->Count("categories", "`cat_id`='$catId'");

    if ($countCategory > 0) {
        $data = [
            'cat_name' => $catname,
            'status' => $status,
            'date_updated' => $today,
        ];

        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "images/categories/";
            $target_file = $target_dir . md5(time()) . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
                $data['cat_image'] = $target_file;
            } else {
                $response['errorMessage'] = "Failed to upload image.";
            }
        }

        $updateProduct = $crud->Update("categories", $data, "`cat_id`='$catId'");
        if ($updateProduct) {
        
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
