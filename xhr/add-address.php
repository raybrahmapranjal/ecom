<?php
session_start();
include '../classes/Crud.php'; 
$crud = new Crud();

if (isset($_SESSION['customerId'])) {
    $customerId = $_SESSION['customerId'];

    $customerDetails = $crud->Read("customer_details", "`customer_Id` = '$customerId'");

    if ($customerDetails && isset($customerDetails[0]['isEmailVerified']) && $customerDetails[0]['isEmailVerified'] == 1) {

       
        if (isset($_POST['landmark']) && isset($_POST['town']) && isset($_POST['state']) && isset($_POST['pin'])) {

            // Get and sanitize input data
            $landmark = htmlspecialchars($_POST['landmark']);
            $town = htmlspecialchars($_POST['town']);
            $state = htmlspecialchars($_POST['state']);
            $pin = htmlspecialchars($_POST['pin']);

            if (empty($landmark) || empty($town) || empty($state) || empty($pin)) {
                echo json_encode(['error' => 'All address fields are required.']);
                exit;
            }

         
            $fullAddress = "$landmark, $town, $state, $pin";

       
            $data = [
                'customer_address' => $fullAddress
            ];

         
            $update = $crud->Update("customer_details", $data, "`customer_id` = '$customerId'");

            if ($update) {
                echo json_encode(['success' => 'Address updated successfully.']);
            } else {
                echo json_encode(['error' => 'Failed to update address.']);
            }
        } else {
            echo json_encode(['error' => 'Missing address information.']);
        }

    } else {
        echo json_encode(['error' => 'Email not verified. Please verify your email first.']);
    }
} else {
    echo json_encode(['error' => 'User not logged in.']);
}
?>
