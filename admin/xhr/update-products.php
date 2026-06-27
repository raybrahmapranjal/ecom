<?php
session_start();

if (isset($_SESSION['userType'])) {
    if (isset($_SESSION['userType']) && !in_array($_SESSION['userType'], ['admin', 'Farmer', 'Seller'])){
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

if (isset($_POST['productId'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");
    $time = date("H:i:s");
    extract($_POST);

    $productId = $_POST['productId'];

    $countProduct = $crud->Count("product_details", "`product_id`='$productId'");

    if ($countProduct > 0) {
       
        $data = [
            'product_name' => $productName,
            'old_Price' => $originalPrice,
            'new_Price' => $discountPrice,
            'product_details' => $productDetails,
            'product_description' => $productDescription,
            'status' => $status,
            'date_updated' => $today,
        ];


        if (!empty($_FILES["image1"]["name"])) {
            $target_dir = "images/products/";
            $resizedImage1 = $crud->resizeImage($_FILES["image1"], 250, "../" . $target_dir); 
            if (strpos($resizedImage1, 'Error') === false) {
                $data['img1'] = str_replace("../", "", $resizedImage1); 
            } else {
                $response['errorMessage'] = $resizedImage1; 
                echo json_encode($response);
                exit();
            }
        }

        if (!empty($_FILES["image2"]["name"])) {
            $target_dir2 = "images/products/";
            $resizedImage2 = $crud->resizeImage($_FILES["image2"], 250, "../" . $target_dir2); 
            if (strpos($resizedImage2, 'Error') === false) {
                $data['img2'] = str_replace("../", "", $resizedImage2);
            } else {
                $response['errorMessage'] = $resizedImage2;
                echo json_encode($response);
                exit();
            }
        }


        if (!empty($_FILES["image3"]["name"])) {
            $target_dir3 = "images/products/";
            $resizedImage3 = $crud->resizeImage($_FILES["image3"], 250, "../" . $target_dir3); // 
            if (strpos($resizedImage3, 'Error') === false) {
                $data['img3'] = str_replace("../", "", $resizedImage3); 
            } else {
                $response['errorMessage'] = $resizedImage3;
                echo json_encode($response);
                exit();
            }
        }

        if (!empty($_FILES["image4"]["name"])) {
            $target_dir4 = "images/products/";
            $resizedImage4 = $crud->resizeImage($_FILES["image4"], 250, "../" . $target_dir4); 
            if (strpos($resizedImage4, 'Error') === false) {
                $data['img4'] = str_replace("../", "", $resizedImage4); 
            } else {
                $response['errorMessage'] = $resizedImage4; 
                echo json_encode($response);
                exit();
            }
        }

        $updateProduct = $crud->Update("product_details", $data, "`product_id`='$productId'");

        if ($updateProduct) {

            $updateCart = $crud->Update("cart", 
                ['product_price' => $discountPrice], 
                "`product_id`='$productId'");

            if ($updateCart) {
                $response['successMessage'] = "Product Updated and Cart Prices Updated Successfully!";
            } else {
                $response['successMessage'] = "Product Updated, but Cart Prices Could Not Be Updated.";
            }
        } else {
            $response['errorMessage'] = "Error Updating Product.";
        }
    } else {
        $response['errorMessage'] = "Product Not Found.";
    }


    echo json_encode($response);
}
?>
