<?php
include '../classes/Crud.php';
$crud = new Crud();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"])) {
    $email = $_POST["email"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Invalid email format
        echo json_encode(['status' => 'invalid', 'message' => 'Invalid email format']);
        exit;
    }

    $registration = $crud->Read("customer_details", "`customer_email`='$email'");
    
    if ($registration) {

        $user = $registration[0]; 
        $isEmailVerified = $user['isEmailVerified']; 
        if ($isEmailVerified == 1) {
  
            echo json_encode(['status' => 'verified', 'message' => 'Email is already verified']);
        } else {
        
            echo json_encode(['status' => 'exists', 'message' => 'Email exists but not verified. Kindly Check Your Mail For OTP']);
        }
    } else {
    
        echo json_encode(['status' => 'notfound', 'message' => 'Email not found in the database']);
    }
} else {

    echo json_encode(['status' => 'invalid', 'message' => 'Invalid request, email parameter missing']);
}
?>
