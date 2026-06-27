<?php
session_start();
include '../classes/Crud.php'; 
$crud = new Crud();

if (isset($_GET['productId']) && isset($_GET['page'])) {
    $productId = $_GET['productId'];
    $page = $_GET['page'];

    $reviews_per_page = 2; 
    $offset = ($page - 1) * $reviews_per_page;
    $limit = "LIMIT $offset, $reviews_per_page";

    $reviews = $crud->SelectInfiniteLoad("review", "`product_Id` = '$productId' $limit");

    if (is_array($reviews) && !empty($reviews)) {
        foreach ($reviews as $review) {
            $customer_Id = $review['customer_Id']; 
            $image_url = $review['image']; 
            $review_text = $review['feedback']; 
            $rating = $review['star_rating'];
            $date = $review['review_date'];

            $customer_details = $crud->Read("customer_details", "`customer_Id` = '$customer_Id'");
            $customer_name = isset($customer_details[0]['customer_name']) ? $customer_details[0]['customer_name'] : 'Anonymous';

            echo "
            <div class='review-item'>
                <div class='review-header'>
                    <div class='review-user'>
                        <div class='review-rating' data-rating='$rating'>
                            " . generateStars($rating) . "
                        </div>
                        <div class='review-info'>
                            <h4 class='username'>$customer_name</h4>
                            <span class='rating-score'>($rating/5)</span>
                        </div>
                    </div>
                    <img src='$image_url' alt='Profile Image' class='review-avatar'>
                </div>

                <p class='review-text'>$review_text</p>
                <div class='review-footer'>
                    <span class='user-location'>Location</span> |
                    <span class='review-date'>" . date('F j, Y', strtotime($date)) . "</span>
                </div>
            </div>";
        }
    } else {
        echo 'no_more_reviews';
    }
} else {
    echo 'Invalid request.';
}

function generateStars($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= ($i <= $rating) ? "<span class='star filled'>★</span>" : "<span class='star'>☆</span>";
    }
    return $stars;
}
?>
