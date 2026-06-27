<?php
session_start();
include '../classes/Crud.php';  

$crud = new Crud();

if (isset($_POST['customer_id']) && isset($_POST['product_id'])) {
    $customerId = $_POST['customer_id'];
    $productId = $_POST['product_id'];

    $wishlistCheck = $crud->Read("wishlist", "`customer_id` = '$customerId' AND `product_id` = '$productId'");

    if ($wishlistCheck) {
        echo json_encode(['success' => false, 'error' => 'Product is already in your wishlist.']);
        exit();
    }

    $data = [
        'customer_id' => $customerId,
        'product_id' => $productId
    ];

    $insert = $crud->Create($data, 'wishlist');

    if ($insert) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add product to wishlist.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
}
?>
