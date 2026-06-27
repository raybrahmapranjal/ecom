<?php
session_start();
include '../classes/Crud.php';
$crud = new Crud();

if (!isset($_SESSION['customerId'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

$customerId = $_SESSION['customerId'];
$orderDate = date("Y-m-d");
$shippingDate = date("Y-m-d", strtotime("+3 days"));
$deliveryDate = date("Y-m-d", strtotime("+7 days"));

/* ------------------ ADDRESS HANDLING ------------------ */
if (isset($_POST['default_address']) && !empty($_POST['default_address'])) {
    $address = $_POST['default_address'];
} else {
    $landmark = $_POST['landmark'] ?? '';
    $town = $_POST['town'] ?? '';
    $state = $_POST['state'] ?? '';
    $pin = $_POST['pin'] ?? '';

    if ($landmark == '' || $town == '' || $state == '' || $pin == '') {
        echo json_encode(['error' => 'Please fill in all address fields']);
        exit();
    }

    $address = "$landmark, $town, $state, $pin";
}

/* ------------------ UPDATE CUSTOMER ADDRESS ------------------ */
$updateCustomerAddress = $crud->Update(
    "customer_details",
    ["customer_address" => $address],
    "`customer_Id` = '$customerId'"
);

if (!$updateCustomerAddress) {
    echo json_encode(['error' => 'Failed to update customer address']);
    exit();
}

/* ------------------ FETCH CART ------------------ */
$cartItems = $crud->Read("cart", "`customer_id` = '$customerId'");

if (!$cartItems) {
    echo json_encode(['error' => 'No items in cart']);
    exit();
}

$orderIds = []; // store all order IDs

/* ------------------ PROCESS EACH CART ITEM ------------------ */
foreach ($cartItems as $cartItem) {

    $productId = $cartItem['product_id'];
    $productPrice = $cartItem['product_price'];
    $quantity = $cartItem['quantity'];
    $totalPrice = $cartItem['total_price'];

    $productDetails = $crud->Read("product_details", "`product_id` = '$productId'");

    if ($productDetails) {

        $categoryId = $productDetails[0]['categoryId'];
        $sellerId = $productDetails[0]['seller_id'];

        // Order data
        $orderData = [
            'customer_Id' => $customerId,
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

        // Create Order & get inserted order_id
        $orderId = $crud->CreateWithId($orderData, "customers_order");

        if (!$orderId) {
            echo json_encode(['error' => 'Error inserting order']);
            exit();
        }

        $orderIds[] = $orderId;

        // Insert notification
        $notificationData = [
            "order_id" => $orderId,
            "customer_id" => $customerId,
            "title" => "New Order Received",
            "product_id" => $productId,
            "message" => "A new order (#$orderId) has been successfully placed by Customer #$customerId for Product ID $productId. Please review the order details.",
            "created_at" => date("Y-m-d H:i:s"),
            "is_read" => 0
        ];

        $crud->Create($notificationData, "admin_notifications");
    }
}

/* ------------------ CLEAR CART ------------------ */
$deleteCartItems = $crud->Delete("cart", "`customer_id` = '$customerId'");

if (!$deleteCartItems) {
    echo json_encode(['error' => 'Error clearing cart']);
    exit();
}

/* ------------------ FINAL RESPONSE ------------------ */
echo json_encode([
    'success' => 'Order placed successfully and cart cleared.',
    'order_ids' => $orderIds
]);
exit();

?>
