<?php
session_start();
include '../classes/Crud.php'; 
$crud = new Crud();

if (isset($_SESSION['customerId'])) {
    $customerId = $_SESSION['customerId']; 

    if (isset($_POST['field']) && isset($_POST['value'])) {
        $field = $_POST['field'];  
        $value = $_POST['value'];  

        $validFields = ['customer_name', 'customer_phone', 'customer_email'];
        
        if (in_array($field, $validFields)) {

            if ($field == 'customer_email') {
                $customerData = $crud->Read("customer_details", "`customer_Id` = '$customerId'");
                if ($customerData && $customerData[0]['isEmailVerified'] != 1) {
                    echo json_encode(['status' => 'error', 'message' => 'Email is not verified.']);
                    exit;  
                }
            }
  
            if ($field == 'customer_phone') {
                
                if (!preg_match("/^[0-9]{10}$/", $value)) {
                    echo json_encode(['status' => 'error', 'message' => 'Invalid phone number format.']);
                    exit;  
                }

                $existingPhone = $crud->Read("customer_details", "`customer_phone` = '$value' AND `customer_Id` != '$customerId'");
                if ($existingPhone) {
                    echo json_encode(['status' => 'error', 'message' => 'Phone number already exists.']);
                    exit; 
                }
            }

            $data = [
                $field => $value
            ];

            $update = $crud->Update("customer_details", $data, "`customer_Id` = '$customerId'");

            if ($update) {
                echo json_encode(['status' => 'success', 'message' => 'Data updated successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update data']);
            }

        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Missing required data']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
}
?>
