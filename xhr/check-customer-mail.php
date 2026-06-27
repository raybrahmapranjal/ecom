<?php
include '../classes/Crud.php';
$crud = new Crud();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"])) {
    $email = $_POST["email"];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'status' => 'invalid'
        ]);
    } else {
        // Check if email exists in the database
        $registration = $crud->Read("customer_details", "`customer_email`='$email'");
        
        if ($registration) {
            // If email exists, return status 'exists' along with the userId
            $userId = $registration[0]['customer_Id'];  // Assuming 'id' is the userId field in the database
            echo json_encode([
                'status' => 'exists',
                'userId' => $userId
            ]);
        } else {
            echo json_encode([
                'status' => 'notfound'
            ]);
        }
    }
} else {
    echo json_encode([
        'status' => 'invalid'
    ]);
}
?>
