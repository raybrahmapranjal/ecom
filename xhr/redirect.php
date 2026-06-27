<?php
session_start();
include '../classes/Crud.php';
$crud = new Crud();

$today = date("Y-m-d");

// ----------------------------------------------
// Get current URL safely (REFERER is not reliable)
// ----------------------------------------------
$currentUrl = $_SERVER['HTTP_REFERER'] ?? 'index';

// Ensure no login URL loops
if (strpos($currentUrl, 'login') !== false) {
    $currentUrl = 'index';
}

// ----------------------------------------------
// Only POST allowed
// ----------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // ===================================================
    // 1) BUY NOW
    // ===================================================
    if ($_POST['action'] === 'buy_now') {

        if (!isset($_SESSION['customerId'])) {

            echo json_encode([
                'status' => 'not_logged_in',
                'message' => 'Please login to buy products.',
                'redirect' => 'login?return=' . urlencode($currentUrl)
            ]);
            exit;
        }

        if (!isset($_POST['product_id'])) {
            echo json_encode(['error' => 'Product ID missing']);
            exit;
        }

        $productId = base64_encode($_POST['product_id']);

        echo json_encode([
            'redirect' => 'checkout?productId=' . $productId
        ]);
        exit;
    }


    // ===================================================
    // 2) ADD TO CART
    // ===================================================
    if ($_POST['action'] === 'add_cart') {

        if (!isset($_SESSION['customerId'])) {

            echo json_encode([
                'status' => 'not_logged_in',
                'message' => 'Please login to add items to cart.',
                'redirect' => 'login?return=' . urlencode($currentUrl)
            ]);
            exit;
        }

        // Input Validation
        if (
            !isset($_POST['product_id']) ||
            !isset($_POST['quantity']) ||
            !is_numeric($_POST['quantity']) ||
            $_POST['quantity'] <= 0
        ) {
            echo json_encode(['error' => 'Invalid product or quantity']);
            exit;
        }

        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        $customer_id = $_SESSION['customerId'];

        // Product validation
        $readProduct = $crud->Read("product_details", "`product_id`='$product_id'");

        if (!$readProduct) {
            echo json_encode(['error' => 'Product not found']);
            exit;
        }

        $product_price = $readProduct[0]['new_price'];
        $seller_id     = $readProduct[0]['seller_id'];

        $total_price = $product_price * $quantity;

        // Check in cart
        $existing = $crud->Read("cart", "`customer_id`='$customer_id' AND `product_id`='$product_id'");

        if ($existing) {

            // Update quantity
            $updateData = [
                'quantity' => $quantity,
                'total_price' => $total_price
            ];

            $crud->Update("cart", $updateData, "`customer_id`='$customer_id' AND `product_id`='$product_id'");

            echo json_encode(['message' => 'Cart updated successfully']);
            exit;
        }

        // Insert new item
        $data = [
            'product_id'    => $product_id,
            'seller_id'     => $seller_id,
            'product_price' => $product_price,
            'customer_id'   => $customer_id,
            'quantity'      => $quantity,
            'total_price'   => $total_price,
            'date_added'    => $today
        ];

        $crud->Create($data, "cart");

        echo json_encode(['message' => 'Item added to cart']);
        exit;
    }


    // ===================================================
    // 3) WISHLIST
    // ===================================================
    if ($_POST['action'] === 'wishlist') {

        if (!isset($_SESSION['customerId'])) {

            echo json_encode([
                'status' => 'not_logged_in',
                'message' => 'Please login to add items to wishlist.',
                'redirect' => 'login?return=' . urlencode($currentUrl)
            ]);
            exit;
        }

        $customerId = $_SESSION['customerId'];
        $productId = intval($_POST['product_id']);

        $check = $crud->Read("wishlist", "`customer_id`='$customerId' AND `product_id`='$productId'");

        if ($check) {
            echo json_encode(['message' => 'Already in wishlist']);
            exit;
        }

        $crud->Create([
            'customer_id' => $customerId,
            'product_id' => $productId
        ], "wishlist");

        echo json_encode(['message' => 'Item added to wishlist']);
        exit;
    }
}

?>
