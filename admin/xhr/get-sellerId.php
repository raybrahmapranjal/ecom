<?php
session_start();

if (isset($_SESSION['userType']) && $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login');
    exit();
}

include '../../classes/Crud.php';
$crud = new Crud();

$response = ['id' => null];

$userId = $_GET['userId'] ?? '';

if (!empty($userId)) {
    $user = $crud->Read('admin', "`id` = '$userId'");
    if (!empty($user)) {
        $response['id'] = $user[0]['id'];
    } else {
        $response['message'] = "User not found.";
    }
} else {
    $response['message'] = "Invalid userId provided.";
}

header('Content-Type: application/json');
echo json_encode($response);
?>
