<?php
session_start();

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

if (isset($_POST['sliderId'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");
    $time = date("H:i:s");
    extract($_POST);

    $sliderId = $_POST['sliderId'];

    $countSlider = $crud->Count("home_slider", "`id`='$sliderId'");

    if ($countSlider > 0) {
        $data = [
            'name' => $banner_name,
            'status' => $status,
            'cat_ID' => $cat_id,
            'date_edited' => $today,
        ];

        // If image is uploaded, resize and save
        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "images/home_sliders/";

            // Call resizeImage function to resize the uploaded image to 250KB limit
            $resizedImage = $crud->resizeImage($_FILES["image"], 250, "../" . $target_dir);

            // Check if there was an error during image resizing
            if (strpos($resizedImage, 'Error') === false) {
                // If image resized successfully, save the path (without "../")
                $data['image'] = str_replace("../", "", $resizedImage);
            } else {
                $response['errorMessage'] = $resizedImage; // Error message from resize function
                echo json_encode($response);
                exit();
            }
        }

        // Update the slider data in the database
        $updateSlider = $crud->Update("home_slider", $data, "`id`='$sliderId'");

        if ($updateSlider) {
            $response['successMessage'] = "Slider updated successfully.";
        } else {
            $response['errorMessage'] = "Failed to update slider.";
        }
    } else {
        $response['errorMessage'] = "Slider not found.";
    }
} else {
    $response['errorMessage'] = "Invalid request.";
}

echo json_encode($response);
?>
