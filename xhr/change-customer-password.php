<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'])) {
    include '../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    $userId = trim($_POST['userId'] ?? '');
    $newPassword = trim($_POST['newPassword'] ?? '');
    $confirmPassword = trim($_POST['confirmPassword'] ?? '');
    $salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN';
    // $salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN]';
    $hash = hash('sha512', $confirmPassword . $salt);

    if (empty($userId)) {
        $response['errorMessage'] = "User ID is required.";
    } else {

        $userDetails = $crud->Read("customer_details", "`customer_Id`='$userId'");

        if ($userDetails) {
            $isEmailVerified = $userDetails[0]['isEmailVerified']; 

            if ($isEmailVerified == 1) {

                $emailCheck = $crud->Count("customer_details", "`password`='$hash'");
                if ($emailCheck > 0) {
                    $response['errorMessage'] = "Password is already in use. Please try a new password.";
                    echo json_encode($response);
                    exit();
                }

                $data = [
                    'password' => $hash,
                    // 'date_updated' => $today,
                ];

                // Update the password
                if ($crud->Update("customer_details", $data, "`customer_Id`='$userId'")) {
                    $response['successMessage'] = "Password changed successfully.";
                } else {
                    $response['errorMessage'] = "Failed to change the password.";
                }
            } else {
                $response['errorMessage'] = "Email is not verified. Please verify your email first.";
                $response['redirectTo'] = 'customer-registration';
            }
        } else {
            $response['errorMessage'] = "User ID not found.";
        }
    }
} else {
    $response['errorMessage'] = "Invalid request. User ID is required.";
}

// Return the response as JSON
echo json_encode($response);
?>
