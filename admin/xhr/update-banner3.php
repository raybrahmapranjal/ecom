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
    extract($_POST);

    $bannerId = $_POST['bannerId'];

    $countSlider = $crud->Count("add_three_banners", "`id`='$bannerId'");

    if ($countSlider > 0) {
        // Prepare the data array
        $data = [
            'name' => $banner_name,
            'status' => $status,
            'cat_ID' => $cat_id,
            'date_edited' => $today,
        ];

        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "images/add_three_banners/";

            $resizedImage = $crud->resizeImage($_FILES["image"], 250, "../" . $target_dir);

            if (strpos($resizedImage, 'Error') === false) {
           
                $data['image'] = str_replace("../", "", $resizedImage);
            } else {
           
                $response['errorMessage'] = $resizedImage;
                echo json_encode($response);
                exit();
            }
        }

        $updateProduct = $crud->Update("add_three_banners", $data, "`id`='$bannerId'");

        if ($updateProduct) {
            $response['successMessage'] = "Banner updated successfully.";
        } else {
            $response['errorMessage'] = "Banner update Error.";
        }
    } else {
        $response['errorMessage'] = "Banner Not Found.";
    }
} else {
    $response['errorMessage'] = "Invalid request.";
}

echo json_encode($response);
?>
