<?php
session_start();
include '../classes/Crud.php';  
if (isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];
    $customerId = $_SESSION['customerId']; 
    $crud = new Crud();

    $delete = $crud->Delete("cart", "`product_id` = '$productId' AND `customer_id` = '$customerId'");

    
    if ($delete) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'errorMessage' => 'Failed to delete item from cart']);
    }
}
?>
