<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_SESSION['userType'])) {
    if (isset($_SESSION['userType']) && !in_array($_SESSION['userType'], ['Farmer', 'Seller'])) {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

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

        $userDetails = $crud->Read("admin", "`id`='$userId'");
        
        if ($userDetails) {
         
            $isEmailVerified = $userDetails[0]['isEmailVerified'];

            if ($isEmailVerified == 1) {
               
                $emailCheck = $crud->Count("admin", "`password`='$hash'");
                if ($emailCheck > 0) {
                    $response['errorMessage'] = "Password is already in use. Please try a new password.";
                    echo json_encode($response);
                    exit();
                }

                $data = [
                    'password' => $hash,
                    'date_updated' => $today,
                ];

                if ($crud->Update("admin", $data, "`id`='$userId'")) {
                    $response['successMessage'] = "Password changed successfully.";
                } else {
                    $response['errorMessage'] = "Failed to change the password.";
                }
            } else {
                $response['errorMessage'] = "Email is not verified. Please verify your email first.";
                $response['redirectTo'] = 'seller-registration';
            }
        } else {
            $response['errorMessage'] = "User not found.";
        }
    }
}

echo json_encode($response);
?>
