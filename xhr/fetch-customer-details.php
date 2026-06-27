<?php
session_start();
include '../classes/Crud.php'; 
$crud = new Crud();

if (isset($_SESSION['customerId'])) {
    $customerId = $_SESSION['customerId'];  
    $customerDetails = $crud->Read("customer_details", "`customer_Id` = '$customerId'");

    if ($customerDetails) {
        echo json_encode([
            'status' => 'success',
            'data' => $customerDetails[0]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Customer not found']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
}
?>
