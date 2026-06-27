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

$response = ['status' => 'error', 'message' => 'Invalid Request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    $userId = trim($_POST['userId'] ?? '');
    $fname = trim($_POST['fname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    $userType = trim($_POST['userType'] ?? '');

    if (empty($userId)) {
        $response['message'] = "User ID is required.";
    } else {

        $countCategory = $crud->Count("admin", "`id`='$userId'");

        if ($countCategory > 0) {

            $emailCheck = $crud->Count("admin", "`email`='$email' AND `id` != '$userId'");
            if ($emailCheck > 0) {
                $response['message'] = "Email is already in use by another user.";
                echo json_encode($response);
                exit();
            }

            $phoneCheck = $crud->Count("admin", "`phone`='$phone' AND `id` != '$userId'");
            if ($phoneCheck > 0) {
                $response['message'] = "Phone number is already in use by another user.";
                echo json_encode($response);
                exit();
            }

            $data = [
                'username' => $fname,
                
                'email' => $email,
                'userType' => $userType,
                'phone' => $phone,
                'date_updated' => $today,
            ];

            

            if ($crud->Update("admin", $data, "`id`='$userId'")) {
                $response = ['status' => 'success', 'message' => 'User updated successfully.'];
            } else {
                $response['message'] = "Failed to update User.";
            }
        } else {
            $response['message'] = "User Not Found.";
        }
    }
}

echo json_encode($response);
?>
