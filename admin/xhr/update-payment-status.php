<?php 
session_start();
error_reporting(E_ALL);

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    } else {
        include '../../classes/Crud.php';
        $crud = new Crud();
        date_default_timezone_set("Asia/Kolkata");
        $today = date("Y-m-d");
        $time = date("H:i:s");
        $sessionName = $_SESSION['this_user_name'];
        $userType = $_SESSION['userType'];
        $userID = $_SESSION['this_user_id'];
    }
} else {
    $data['errorMessage'] = "Unauthorized access.";
    echo json_encode($data);
    exit();
}

if (isset($_POST['orderId']) && isset($_POST['status'])) {
    $orderId = $_POST['orderId'];
    $status = $_POST['status'];

    // Ensure that the orderId and status are valid
    if (!empty($orderId) && !empty($status)) {
        // Prepare data for update
        $data = [
            'payment_status' => $status
        ];

        // Perform the update
        $update = $crud->Update("customers_order", $data, "`orderId`='$orderId'");

        if ($update) {
            $data['successMessage'] = "Payment Status Updated Successfully";
        } else {
            $data['errorMessage'] = "Error Updating Payment Status.";
        }
    } else {
        $data['errorMessage'] = "Invalid orderId or status.";
    }
} else {
    $data['errorMessage'] = "orderId or status not found!";
}

echo json_encode($data);
?>
