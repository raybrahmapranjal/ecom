<?php
session_start();
include '../classes/Crud.php';

$crud = new Crud();
$today = date("Y-m-d");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    // Sanitize input to prevent SQL injection
    $fname = htmlspecialchars($_POST['fname']);
    $userType = htmlspecialchars($_POST['userType']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $company = htmlspecialchars($_POST['company']);

    // Hash password with a salt for security
    $salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN';
    $hash = hash('sha512', $password . $salt);

    // File upload validation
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

    $targetDir = "admin/uploads";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = md5(uniqid()) . '.' . $fileType;
    $filePath = $targetDir . $fileName;

    if (!move_uploaded_file($file["tmp_name"], "../" . $filePath)) {
        echo json_encode(['status' => 'error', 'message' => 'Error while uploading file']);
        exit;
    }

    // Check if the phone number or email already exists in the database
    $existingPhone = $crud->Read("admin", "`phone`='$phone'");
    $existingEmail = $crud->Read("admin", "`email`='$email'");

    if ($existingPhone) {
        echo json_encode(['status' => 'error', 'message' => 'Phone number already exists']);
        exit;
    }

    if ($existingEmail) {
        // Check if the email is verified
        $emailVerified = $existingEmail[0]['isEmailVerified'];

        if ($emailVerified == 1) {
            // Proceed with registration
            $updateData = [
                'username' => $fname,
                'phone' => $phone,
                'email' => $email,
                'company' => $company,
                'password' => $hash,
                'userType' => $userType,
                'seller_docs' => $filePath,
                'register_date' => $today,
                'status' => 0,
            ];

            // Insert the data into the database
            $update = $crud->Update("admin",$updateData,  "`email`='$email'");

            $update = $crud->Update("customer_details",$updateData,  "`customer_email`='$email'");

            if ($update) {
                
                 $to = $email;
                $from = "no-reply@sitinternational.org";
                $subject = "Registration Successful: SIT International";
                // $message = "<h2>Mail Received!</h2>";
                $message .= "<p style='font-size:16px; line-height:18px'>Dear $name, <br><br>We are pleased to inform you that your application for registration at SmartBTR Institute of Technology International has been successfully received and processed. Congratulations on taking this important step towards furthering your education and career goals.<br><br> Your registration details have been duly noted, and you are now officially enrolled for the upcoming academic session. We appreciate the time and effort you invested in completing the application process.<br><br> Kindly use the following details to login to our portal:<br><br>
    
                    Best regards,<br><br>Ecom Team,<br>SmartBTR Institute of Technology International</p>";
    
                $header = "From:SIT International <" . $from . "> \r\n";
                $header .= "MIME-Version: 1.0 \r\n";
                $header .= "Content-type: text/html;charset=UTF-8 \r\n";
    
                $result = mail($to, $subject, $message, $header);
                echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
                exit;
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error during registration']);
                exit;
            }
                
        } else {
            // Email is not verified
            echo json_encode(['status' => 'error', 'message' => 'The email is unverified. Please verify your email first']);
        }
        exit;
    } else {
        // Email does not exist, need to verify email first
        echo json_encode(['status' => 'error', 'message' => 'Email does not exist. Please verify your email first']);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
}
?>
