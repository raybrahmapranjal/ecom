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
            $target_file = $target_dir . md5(time()) . basename($_FILES["image1"]["name"]);
            move_uploaded_file($_FILES["image1"]["tmp_name"], "../" . $target_file);
            $data['img1'] = $target_file;
        }

        if (!empty($_FILES["image2"]["name"])) {
            $target_dir2 = "images/products/";
            $target_file2 = $target_dir2 . md5(time() + 1) . basename($_FILES["image2"]["name"]);
            move_uploaded_file($_FILES["image2"]["tmp_name"], "../" . $target_file2);
            $data['img2'] = $target_file2;
        }

        if (!empty($_FILES["image3"]["name"])) {
            $target_dir3 = "images/products/";
            $target_file3 = $target_dir3 . md5(time() + 2) . basename($_FILES["image3"]["name"]);
            move_uploaded_file($_FILES["image3"]["tmp_name"], "../" . $target_file3);
            $data['img3'] = $target_file3;
        }

        if (!empty($_FILES["image4"]["name"])) {
            $target_dir4 = "images/products/";
            $target_file4 = $target_dir4 . md5(time() + 3) . basename($_FILES["image4"]["name"]);
            move_uploaded_file($_FILES["image4"]["tmp_name"], "../" . $target_file4);
            $data['img4'] = $target_file4;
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

