<?php
include '../classes/Crud.php';  
$crud = new Crud();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"])) {
    $email = $_POST["email"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }

    $existingOtp = $crud->Read("customer_details", "`customer_email` = '$email' AND `expiry_time` > UNIX_TIMESTAMP()"); 

    if ($existingOtp) {
  
        $otp = rand(100000, 999999); 
        $expiryTime = time() + 60;  

        $updateData = [
            'otp' => $otp,
            'expiry_time' => $expiryTime
        ];

      
        $update = $crud->Update("customer_details", $updateData, "`customer_email` = '$email'");

        if ($update) {
         
            echo json_encode(['status' => 'success', 'message' => 'OTP resent successfully']);
            
        } else {
        
            error_log("Error updating OTP: " . json_encode($updateData));
            echo json_encode(['status' => 'error', 'message' => 'Failed to update OTP']);
        }
    } else {
   
        $otp = rand(100000, 999999);
        $expiryTime = time() + 60;  

        $otpData = [
            'customer_email' => $email,
            'otp' => $otp,
            'expiry_time' => $expiryTime,
        ];


        $insert = $crud->Create($otpData, 'customer_details'); 

        if ($insert) {
    
            echo json_encode(['status' => 'success', 'message' => 'OTP sent successfully']);
        } else {

            error_log("Error inserting OTP: " . json_encode($otpData));
            echo json_encode(['status' => 'error', 'message' => 'Failed to insert OTP']);
        }
    }
}
?>
