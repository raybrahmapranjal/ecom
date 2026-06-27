<?php
include '../classes/Crud.php';  
$crud = new Crud();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"])) {
    $email = $_POST["email"];
  
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }

    $deleteExpiredOtp = $crud->Delete("customer_details", "`customer_email` = '$email' AND `expiry_time` < UNIX_TIMESTAMP()");

    $existingOtp = $crud->Read("customer_details", "`customer_email` = '$email' AND `expiry_time` > UNIX_TIMESTAMP()");

    if (empty($existingOtp)) {

        $otp = rand(100000, 999999); 
        $expiryTime = time() + 60;  
        
        $otpData = [
            'customer_email' => $email,
            'otp' => $otp,
            'expiry_time' => $expiryTime,
        ];

        $insert = $crud->Create($otpData, 'customer_details');  
        
        if ($insert) {
            
          
            $to = $email;
            $from = "no-reply@sitinternational.org";
            $subject = "OTP Verification: SIT International";
            // $message = "<h2>Mail Received!</h2>";
            $message .= "<p style='font-size:16px; line-height:18px'>Thank you for choosing SIT International, <br><br>Verify Your Email Address with OTP: $otp </p>";


            $header = "From:SIT International <" . $from . "> \r\n";
            $header .= "MIME-Version: 1.0 \r\n";
            $header .= "Content-type: text/html;charset=UTF-8 \r\n";

            $result = mail($to, $subject, $message, $header);
            echo json_encode(['status' => 'success', 'message' => 'OTP send to your mail']);
            exit;
         
        } else {
            error_log("Error inserting OTP: " . json_encode($otpData));
            echo json_encode(['status' => 'error', 'message' => 'Failed to sent OTP']);
        }
    } else {

        $otp = rand(100000, 999999);  
        $expiryTime = time() + 60; 

        $otpData = [
            'otp' => $otp,
            'expiry_time' => $expiryTime,
        ];

        $update = $crud->Update($otpData, 'customer_details', "`customer_email` = '$email'");

        if ($update) {
            
            
            $to = $email;
            $from = "no-reply@sitinternational.org";
            $subject = "OTP Verification: SIT International";
            // $message = "<h2>Mail Received!</h2>";
            $message .= "<p style='font-size:16px; line-height:18px'>Thank you for choosing SIT International, <br><br>Verify Your Email Address with OTP: $otp </p>";


            $header = "From:SIT International <" . $from . "> \r\n";
            $header .= "MIME-Version: 1.0 \r\n";
            $header .= "Content-type: text/html;charset=UTF-8 \r\n";

            $result = mail($to, $subject, $message, $header);
            echo json_encode(['status' => 'success', 'message' => 'OTP send to your mail']);
            exit;
         
        } else {
            error_log("Error inserting OTP: " . json_encode($otpData));
            echo json_encode(['status' => 'error', 'message' => 'Failed to sent OTP']);
        }
           
    }
}
?>
