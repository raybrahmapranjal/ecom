<?php
session_start();
include '../classes/Crud.php';
$crud = new Crud();

if (isset($_SESSION['customerId'])) {
    $customerId = $_SESSION['customerId'];
    $totalCartPrice = 0;
    $orderDate = date("Y-m-d");
    $shippingDate = date("Y-m-d", strtotime("+3 days"));
    $deliveryDate = date("Y-m-d", strtotime("+7 days"));

    if (isset($_POST['default_address']) && !empty($_POST['default_address'])) {
        $address = $_POST['default_address'];
    } else {
        $landmark = isset($_POST['landmark']) ? $_POST['landmark'] : '';
        $town = isset($_POST['town']) ? $_POST['town'] : '';
        $state = isset($_POST['state']) ? $_POST['state'] : '';
        $pin = isset($_POST['pin']) ? $_POST['pin'] : '';

        if ($landmark == '' || $town == '' || $state == '' || $pin == '') {
            echo json_encode(['error' => 'Please fill in all address fields']);
            exit();
        }

        $address = $landmark . ', ' . $town . ', ' . $state . ', ' . $pin;
    }

    $updateCustomerAddress = $crud->Update(
        "customer_details",
        ["customer_address" => $address], 
        "`customer_Id` = '$customerId'" 
    );

    if (!$updateCustomerAddress) {
        echo json_encode(['error' => 'Failed to update customer address']);
        exit();
    }

    $cartItems = $crud->Read("cart", "`customer_id` = '$customerId'");

    if ($cartItems) {
        foreach ($cartItems as $cartItem) {
            $productId = $cartItem['product_id'];
            $productPrice = $cartItem['product_price'];
            $quantity = $cartItem['quantity'];
            $totalPrice = $cartItem['total_price'];

            $productDetails = $crud->Read("product_details", "`product_id` = '$productId'");
            if ($productDetails) {
                $categoryId = $productDetails[0]['categoryId']; 
                $sellerId = $productDetails[0]['seller_id']; 
                $orderData = [
                    'customer_id' => $customerId,
                    'product_id' => $productId,
                    'seller_id' => $sellerId,
                    'category_id' => $categoryId,
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'order_date' => $orderDate,
                    'shipping_date' => $shippingDate,
                    'delivery_date' => $deliveryDate,
                    'ratings' => 0, 
                    'payment_status' => '0',
                    'product_price' => $productPrice,
                    'address' => $address 
                ];

                $orderInsert = $crud->Create($orderData, "customers_order");
                if (!$orderInsert) {
                    echo json_encode(['error' => 'Error processing order']);
                    exit();
                }
            }
        }

        $deleteCartItems = $crud->Delete("cart", "`customer_id` = '$customerId'");
        if ($deleteCartItems) {
            echo json_encode(['success' => 'Order placed successfully and cart cleared.']);
        } else {
            echo json_encode(['error' => 'Error clearing cart']);
        }
    } else {
        echo json_encode(['error' => 'No items in cart']);
    }
} else {
    echo json_encode(['error' => 'User not logged in']);
}
?>
