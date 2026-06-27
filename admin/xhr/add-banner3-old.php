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
    $time = date("H:i:s");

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
            $target_file = $target_dir . md5(time()) . basename($_FILES["image"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if ($check !== false) {
                $uploadOk = 1;
            } else {
                $uploadOk = 0;
                $data['errorMessage'] = "File is not an image.";
                echo json_encode($data);
                exit();
            }

        
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                $uploadOk = 0;
                $data['errorMessage'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($data);
                exit();
            }

            // Check if file upload is OK
            if ($uploadOk == 0) {
                $data['errorMessage'] = "Sorry, your file was not uploaded.";
                echo json_encode($data);
                exit();
            } else {
                // Move the uploaded file to the target directory
                if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
                
                    $data = [
                        'name' => $banner_name,
                        'cat_ID' => $category,
                        'image' => $target_file,
                        'date_uploaded' => $today,
                        'status'=>1,
                    ];

                    // Insert into the database
                    $create = $crud->Create($data, "add_three_banners");

                    if ($create) {
                        $data['successMessage'] = "Banner added successfully!";
                    } else {
                        $data['errorMessage'] = "Error creating category.";
                    }
                } else {
                    $data['errorMessage'] = "Error uploading the file.";
                }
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
