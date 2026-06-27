<?php
session_start();
include '../classes/Crud.php';

$crud = new Crud();
$today = date("Y-m-d");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['phone'])) {
 
    $fname = htmlspecialchars($_POST['fname']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    $salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN'; 
    $hash = hash('sha512', $password . $salt);

    $existingPhone = $crud->Read("customer_details", "`customer_phone`='$phone'");

    $existingEmail = $crud->Read("customer_details", "`customer_email`='$email'");

    if ($existingPhone) {
        echo json_encode(['status' => 'error', 'message' => 'Phone number already exists']);
        exit;
    }

    if ($existingEmail) {

        $emailVerified = $existingEmail[0]['isEmailVerified'];

        if ($emailVerified == 1) {
           
            $updateData = [
                'customer_name' => $fname,
                'customer_phone' => $phone,
                'customer_email' => $email,
                'password' => $hash,
            ];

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
          
            echo json_encode(['status' => 'error', 'message' => 'The email is unverified. Please verify your email first']);
        }
    } else {
     
        echo json_encode(['status' => 'error', 'message' => 'Need to verify your email first']);
        exit;
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request, missing parameters']);
}
?>
