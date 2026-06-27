<?php
include '../classes/Crud.php'; 
$crud = new Crud();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["otp"])) {
    $otp = $_POST["otp"];

    $currentTime = time();

    $otp = $crud->connect()->quote($otp);

    $conditions = "`otp` = $otp AND `expiry_time` > $currentTime AND `isEmailVerified` = 0";

    $result = $crud->Read("customer_details", $conditions);

    if ($result && count($result) > 0) {

        $customer_email = $result[0]['customer_email'];

        $updateData = [
            'isEmailVerified' => 1 
        ];

        $updateCondition = "`customer_email` = " . $crud->connect()->quote($customer_email);

        $updateResult = $crud->Update('customer_details', $updateData, $updateCondition);

        if ($updateResult === "Data Updated") {
 
            echo json_encode(['status' => 'success', 'message' => 'OTP verified and email verified successfully']);
        } else {

            echo json_encode(['status' => 'error', 'message' => 'Failed to update email verification status']);
        }
    } else {

        $deleteCondition = "`otp` = $otp";
        $deleteResult = $crud->Delete("customer_details", $deleteCondition);

        if ($deleteResult) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP. Failed to delete the record.']);
        }
    }
}
?>
