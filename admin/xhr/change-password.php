<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_SESSION['userType'])) {
    
    if (isset($_SESSION['userType']) && !in_array($_SESSION['userType'], ['admin', 'Farmer', 'Seller'])) {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

// $response = ['status' => 'error', 'message' => 'Invalid Request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    $userId = trim($_POST['userId'] ?? '');
    $newPassword = trim($_POST['newPassword'] ?? '');
    $confirmPassword = trim($_POST['confirmPassword'] ?? '');
    $salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN'; 
    $hash = hash('sha512', $confirmPassword. $salt);
    if (empty($userId)) {
        $response['errorMessage'] = "User ID is required.";
    } else {
     
        $countPassword = $crud->Count("admin", "`id`='$userId'");

        if ($countPassword > 0) {
      
            $emailCheck = $crud->Count("admin", "`password`='$hash'");
            if ($emailCheck > 0) {
                $response['errorMessage'] = "Password is already in use. Try new Password";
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
                $response['errorMessage'] = "Failed to Change Password.";
            }
        } else {
            $response['errorMessage'] = "User Not Found.";
        }
    }
}

echo json_encode($response);
?>
