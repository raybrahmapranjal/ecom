<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_SESSION['userType']) && !in_array($_SESSION['userType'], ['admin', 'Farmer', 'Seller'])) {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login');
    exit();
}

$response = ['status' => 'error', 'message' => 'Invalid Request'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    $userId = trim($_POST['userId'] ?? '');
    
    if (empty($userId)) {
        $response['message'] = "User ID is required.";
    } else {
        $countCategory = $crud->Count("admin", "`id`='$userId'");

        if ($countCategory > 0) {
            if (!empty($_FILES["image"]["name"])) {
                $target_dir = "uploads/profile";
                $file_name = md5(time()) . basename($_FILES["image"]["name"]);
                $target_file = $target_dir . $file_name;
                
                // Validate file type and size (optional)
                if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
                    $data['user_image'] = $target_file;
                } else {
                    $response['message'] = "Error uploading file.";
                    echo json_encode($response);
                    exit();
                }
            }

            if ($crud->Update("admin", $data, "`id`='$userId'")) {
                $response = ['status' => 'success', 'message' => 'Profile image updated successfully.'];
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
