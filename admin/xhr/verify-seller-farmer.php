<?php
session_start();

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../../classes/Crud.php';
    $crud = new Crud();

    $userId = $_POST['userId'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($userId && isset($status)) {
        $data = [
            'status' => $status,
        ];

        $updated = $crud->Update('admin', $data, "`id`='$userId'");

        if ($updated) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request data.']);
    }
}
?>
