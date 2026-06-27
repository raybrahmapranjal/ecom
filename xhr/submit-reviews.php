<?php
session_start();
include '../classes/Crud.php'; 
$crud = new Crud();
$today = date('Y-m-d');

if (isset($_SESSION['customerId'])) {
    $customerId = $_SESSION['customerId'];

    if (isset($_POST['product_id'])) {
        $productId = $_POST['product_id'];

        $purchaseCheck = $crud->Read("customers_order", "`customer_Id` = '$customerId' AND `product_id` = '$productId'");

        if (!$purchaseCheck) {
            echo json_encode(['error' => 'You did not purchase this product.']);
            exit;
        }

        $reviewCheck = $crud->Read("review", "`customer_Id` = '$customerId' AND `product_Id` = '$productId'");
        
        if ($reviewCheck) {
            echo json_encode(['error' => 'You have already submitted a review for this product.']);
            exit;
        }

        if (isset($_POST['feedback']) && isset($_POST['starRating'])) {
            $feedback = htmlspecialchars($_POST['feedback']);
            $starRating = htmlspecialchars($_POST['starRating']);
            $details = isset($_POST['details']) ? htmlspecialchars($_POST['details']) : null;
            $productId = htmlspecialchars($productId);
 
            if (empty($feedback) || empty($starRating)) {
                echo json_encode(['error' => 'Please provide feedback and a rating.']);
                exit;
            }

            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/customer products/";
                
                $resizedImage = $crud->resizeImage($_FILES["image"], 250, "../" . $target_dir); 

                if (strpos($resizedImage, 'Error') !== false) {
                    $data['errorMessage'] = $resizedImage;  
                    echo json_encode($data);
                    exit();  
                }

                $imagePath = str_replace("../", "", $resizedImage);  
            }

            $reviewData = [
                'customer_Id' => $customerId,
                'product_Id' => $productId,
                'feedback' => $feedback,
                'description' => $details,
                'star_rating' => $starRating,
                'image' => $imagePath, 
                'review_date' => $today,
            ];

            $insertReview = $crud->Create($reviewData, 'review');

            if ($insertReview) {
                echo json_encode(['success' => 'Review submitted successfully.']);
            } else {
                echo json_encode(['error' => 'Failed to submit your review.']);
            }

        } else {
            echo json_encode(['error' => 'Missing required fields: feedback and rating.']);
        }

    } else {
        echo json_encode(['error' => 'Product ID is missing.']);
    }

} else {
    echo json_encode(['error' => 'User not logged in.']);
}
?>
