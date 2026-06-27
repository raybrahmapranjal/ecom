<?php
session_start();

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}



if (isset($_POST['bannerId'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");
    $time = date("H:i:s");
    extract($_POST);

    $bannerId = $_POST['bannerId'];

    $countSlider = $crud->Count("add_three_banners", "`id`='$bannerId'");

    if ($countSlider > 0) {
        $data = [
            'name' => $banner_name,
            'status' => $status,
            'cat_ID' => $cat_id,
            'date_edited' => $today,
        ];

        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "images/add_three_banners/";
            $target_file = $target_dir . md5(time()) . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
                $data['image'] = $target_file;
            } else {
                $response['errorMessage'] = "Failed to upload image.";
            }
        }

        $updateProduct = $crud->Update("add_three_banners", $data, "`id`='$bannerId'");
        if ($updateProduct) {
        
            $response['successMessage'] = "Banner updated successfully.";
        } else {
            $response['errorMessage'] = "Banner update Error";
        }
    } else {
        $response['errorMessage'] = "Banner Not Found.";
    }
} else {
    $response['errorMessage'] = "Invalid request.";
}

echo json_encode($response);
?>
