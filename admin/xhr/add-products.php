<?php
session_start();

if (isset($_SESSION['userType']) && !in_array($_SESSION['userType'], ['admin', 'Farmer', 'Seller'])) {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../../classes/Crud.php';
    $crud = new Crud();

    // Collect POST data
    $productName = trim($_POST['product_name']);
    $sellerId = trim($_POST['sellerId']);
    $originalPrice = trim($_POST['original_price']);
    $discountPrice = trim($_POST['discount_price']);
    $productDetails = trim($_POST['product_details']);
    $productDescription = trim($_POST['product_description']);
    $categoryId = trim($_POST['category_id']);
    $date = date("Y-m-d");
    $uploadsDir = "../images/products/";

    if (empty($productName)  || empty($sellerId) || empty($originalPrice) || empty($discountPrice) || empty($productDetails) || empty($productDescription) || empty($categoryId)) {
        echo json_encode(['errorMessage' => "All fields are required."]);
        exit();
    }

    $sellerCheck = $crud->Read('admin', "`id` = '$sellerId'");
    if (empty($sellerCheck)) {
        echo json_encode(['errorMessage' => "Seller ID does not match or does not exist."]);
        exit();
    }

    // Prepare the image keys and paths
    $imageKeys = ['img1', 'img2', 'img3', 'img4'];
    $imagePaths = [];

    foreach ($imageKeys as $index => $key) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            // Resize image before uploading
            $resizedImage = $crud->resizeImage($_FILES[$key], 250, $uploadsDir);

            if (strpos($resizedImage, 'Error') !== false) {
                echo json_encode(['errorMessage' => $resizedImage]);  
                exit();
            }

            $imagePaths[$key] = str_replace("../", "", $resizedImage);
        } else {
            echo json_encode(['errorMessage' => "Error uploading image $index."]);
            exit();
        }
    }

    $data = [
        'product_name' => $productName,
        'seller_id' => $sellerId,
        'old_price' => $originalPrice,
        'new_price' => $discountPrice,
        'product_details' => $productDetails,
        'product_description' => $productDescription,
        'categoryId' => $categoryId,
        'img1' => $imagePaths['img1'],
        'img2' => $imagePaths['img2'],
        'img3' => $imagePaths['img3'],
        'img4' => $imagePaths['img4'],
        'date_uploaded' => $date,
    ];

    $result = $crud->Create($data, 'product_details');

    echo json_encode([
        'successMessage' => $result ? "Product added successfully!" : "Error saving product.",
    ]);
}

