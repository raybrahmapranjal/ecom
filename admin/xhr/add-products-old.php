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

    $productName = trim($_POST['product_name']);
    // $username = trim($_POST['username']);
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
        echo json_encode(['errorMessage' => "Seller ID do not match or do not exist."]);
        exit();
    }

    $imageKeys = ['img1', 'img2', 'img3', 'img4'];
    $imagePaths = [];
    if (isset($_FILES['img1']) && isset($_FILES['img2']) && isset($_FILES['img3']) && isset($_FILES['img4'])) {
        foreach ($imageKeys as $index => $key) {
            if ($_FILES[$key]['error'] === UPLOAD_ERR_OK) {
                $fileName = md5(time() . $index) . basename($_FILES[$key]['name']);
                $targetFile = $uploadsDir . $fileName;

                $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $validTypes = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array($fileType, $validTypes)) {
                    if (move_uploaded_file($_FILES[$key]['tmp_name'], $targetFile)) {
                        $imagePaths[$key] = str_replace("../", "", $targetFile);
                    } else {
                        echo json_encode(['errorMessage' => "Error uploading file: " . $_FILES[$key]['name']]);
                        exit();
                    }
                } else {
                    echo json_encode(['errorMessage' => "Invalid file type for image: " . $_FILES[$key]['name']]);
                    exit();
                }
            } else {
                echo json_encode(['errorMessage' => "Error uploading image $index."]);
                exit();
            }
        }
    } else {
        echo json_encode(['errorMessage' => "Exactly four images must be uploaded."]);
        exit();
    }

    $data = [
        'product_name' => $productName,
        'seller_id' => $sellerId,
        // 'seller_name' => $sellerId,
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
?>
