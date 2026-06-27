<?php
session_start();
include '../../classes/Crud.php';

$crud = new Crud();
$today = date("Y-m-d");
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    // Sanitize input to prevent SQL injection
    $fname = htmlspecialchars($_POST['fname']);
    $userType = htmlspecialchars($_POST['userType']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);


    $salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN'; 
    $hash = hash('sha512', $password . $salt);
    $company = htmlspecialchars($_POST['company']);

  
    $file = $_FILES["image"];

    
    if ($file["error"] != 0) {
        echo json_encode(['status' => 'error', 'message' => 'Error uploading file']);
        exit;
    }

    // Validate file type (either image or PDF)
    $allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif'];
    $allowedPdfTypes = ['pdf'];

    $fileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (!in_array($fileType, $allowedImageTypes) && $fileType != 'pdf') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only PDF or Image allowed.']);
        exit;
    }

    // Optional: Check for file size (200 KB max)
    $maxFileSize = 200 * 1024; // 200 KB
    if ($file["size"] > $maxFileSize) {
        echo json_encode(['status' => 'error', 'message' => 'File size exceeds the limit of 200KB']);
        exit;
    }

    $targetDir = "../uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
 
    $fileName = md5(uniqid()) . '.' . $fileType;
    $filePath = $targetDir . $fileName;

    if (!move_uploaded_file($file["tmp_name"],"../". $filePath)) {
        echo json_encode(['status' => 'error', 'message' => 'Error while uploading file']);
        exit;
    }

    
    $existingPhone = $crud->Read("admin", "`phone`='$phone'");
    $existingEmail = $crud->Read("admin", "`email`='$email'");

    if ($existingPhone) {
        echo json_encode(['status' => 'error', 'message' => 'Phone number already exists']);
        exit;
    }

    if ($existingEmail) {
        echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
        exit;
    }


    $data = [
        'username' => $fname,
        'phone' => $phone,
        'email' => $email,
        'company' => $company,
        'password' => $hash,
        'userType' => $userType,
        'seller_docs' => $filePath, 
        'register_date' =>$today,
        'status' =>0,
    ];

    $create = $crud->Create($data, "admin");

    if ($create) {
        echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error during registration']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
}
?>
