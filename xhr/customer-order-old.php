<?php
session_start();
include '../classes/Crud.php';
$crud = new Crud();

if (isset($_POST['checkout'])) {
    if (isset($_SESSION['customerId'])) {
        $customerId = $_SESSION['customerId'];
        $totalCartPrice = 0;
        $orderDate = date("Y-m-d");
        $shippingDate = date("Y-m-d", strtotime("+3 days"));
        $deliveryDate = date("Y-m-d", strtotime("+7 days")); 
        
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
                    $orderData = [
                        'customer_id' => $customerId,
                        'product_id' => $productId,
                        'category_id' => $categoryId,
                        'quantity' => $quantity,
                        'total_price' => $totalPrice,
                        'order_date' => $orderDate,
                        'shipping_date' => $shippingDate,
                        'delivery_date' => $deliveryDate,
                        'ratings' => 0, 
                        'payment_status' => '0',
                        'product_price' => $productPrice 
                    ];

                   
                    $orderInsert = $crud->Create($orderData, "customers_order");
                    if (!$orderInsert) {
                        // Rollback if there's an error during insertion
                        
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
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
