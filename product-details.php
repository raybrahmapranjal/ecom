<?php include("include/head.php");?>

<body>

    <!-- loader start -->
<div class="loader-wrapper">
    <div class="loading-text">
        <span class="loading-text-words">L</span>
        <span class="loading-text-words">O</span>
        <span class="loading-text-words">A</span>
        <span class="loading-text-words">D</span>
        <span class="loading-text-words">I</span>
        <span class="loading-text-words">N</span>
        <span class="loading-text-words">G</span>
    </div>
</div>
    <!-- loader end -->

<!-- header part start -->
<?php include("include/header.php");?>
<!-- header part end -->


<!-- breadcrumb start -->
<section class="breadcrumb-section section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <h2>PRODUCT</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">PRODUCT</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->
 


<!-- section start -->
<section>
    <div class="collection-wrapper">
        <div class="container">
            <div class="row">
                <?php 
                    if (isset($_GET['productId'])) {
                        $id = $_GET['productId'];
                        $pId=base64_decode($id);
                        // $productId=base64_encode($pId);
                        $read = $crud->Read("product_details", "`product_id`=$pId");
                    }

                    if ($read) {
                        $product_id = $read[0]['product_id'];
                        $c_Id = $read[0]['categoryId'];
                        $product_image1 = $read[0]['img1'];
                        $product_image2 = $read[0]['img2'];
                        $product_image3 = $read[0]['img3'];
                        $product_image4 = $read[0]['img4'];
                        $product_name = $read[0]['product_name'];
                        $product_details = $read[0]['product_details'];
                        $product_description = $read[0]['product_description'];
                        $product_oldprice = $read[0]['old_price'];
                        $product_newprice = $read[0]['new_price'];     
                ?>
                <div class="col-lg-1 col-sm-2 col-xs-12">
                    <div class="row">
                        <div class="col-12 p-0">
                            <div class="slider-right-nav">
                                <div><img src="admin/<?php echo $product_image1;?>" alt="" class="img-fluid "></div>
                                <div><img src="admin/<?php echo $product_image2;?>" alt="" class="img-fluid "></div>
                                <div><img src="admin/<?php echo $product_image3;?>" alt="" class="img-fluid "></div>
                                <div><img src="admin/<?php echo $product_image4;?>" alt="" class="img-fluid "></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-10 col-xs-12 order-up">
                    <div class="product-right-slick">
                        <!-- Thumbnail images -->
                        <div><img src="admin/<?php echo $product_image1;?>" alt="" class="img-fluid image_zoom_cls-0 thumbnail" data-large="admin/<?php echo $product_image1;?>"></div>
                        <div><img src="admin/<?php echo $product_image2;?>" alt="" class="img-fluid image_zoom_cls-1 thumbnail" data-large="admin/<?php echo $product_image2;?>"></div>
                        <div><img src="admin/<?php echo $product_image3;?>" alt="" class="img-fluid image_zoom_cls-2 thumbnail" data-large="admin/<?php echo $product_image3;?>"></div>
                        <div><img src="admin/<?php echo $product_image4;?>" alt="" class="img-fluid image_zoom_cls-3 thumbnail" data-large="admin/<?php echo $product_image4;?>"></div>
                    </div>
                </div>            
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="product-right product-description-box">
                        <h2><?php echo $product_name;?></h2>
                        <div class="border-product">
                            <h6 class="product-title">Product Details</h6>
                            <p><?php echo $product_details;?></p>
                        </div>
                        <div class="single-product-tables border-product detail-section">
                            <table>
                                <tbody>
                                <tr>
                                    <td>Fabric:</td>
                                    <td>Chiffon</td>
                                </tr>
                                <tr>
                                    <td>Color:</td>
                                    <td>Red</td>
                                </tr>
                                <tr>
                                    <td>Material:</td>
                                    <td>Crepe Printed</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="border-product">
                            <h6 class="product-title">Share It</h6>
                            <div class="product-icon">
                                <ul class="product-social">
                                    <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google-plus"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fa fa-rss"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="border-product">
                            <h6 class="product-title">100% Secure Payment</h6>
                            <div class="payment-card-bottom">
                                <ul>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/visa.png" alt="Visa"></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/mastercard.png" alt="Mastercard"></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/paypal.png" alt="Paypal"></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/american-express.png" alt="American Express"></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/discover.png" alt="Discover"></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="product-right product-form-box">
                        <h4><del>Rs.<?php echo $product_oldprice;?></del><span>55% off</span></h4>
                        <h3>Rs.<?php echo $product_newprice;?>/-</h3>
                        <ul class="color-variant">
                            <li class="bg-light0 active"></li>
                            <li class="bg-light1"></li>
                            <li class="bg-light2"></li>
                        </ul>
                        <div class="product-description border-product">
                            <!-- <h6 class="product-title">Time Reminder</h6>
                            <div class="timer">
                                <p id="demo"><span>25 <span class="padding-l">:</span> <span class="timer-cal">Days</span> </span><span>22 <span class="padding-l">:</span> <span class="timer-cal">Hrs</span> </span><span>13 <span class="padding-l">:</span> <span class="timer-cal">Min</span> </span><span>57 <span class="timer-cal">Sec</span></span>
                                </p>
                            </div> -->
                            <h6 class="product-title">select size</h6>
                            <div class="size-box">
                                <ul>
                                    <li class="active"><a href="javascript:void(0)">s</a></li>
                                    <li><a href="javascript:void(0)">m</a></li>
                                    <li><a href="javascript:void(0)">l</a></li>
                                    <li><a href="javascript:void(0)">xl</a></li>
                                </ul>
                            </div>
                            <h6 class="product-title">quantity (in Kg)</h6>
                            <div class="qty-box">
                                <div class="input-group">
                                    <span class="input-group-prepend">
                                        <button type="button" class="btn quantity-left-minus" data-type="minus" data-field="">
                                            <i class="ti-angle-left"></i>
                                        </button>
                                    </span>
                                    <input type="text" name="quantity" id="quantity" class="form-control input-number" value="0" placeholder="0">
                                    <span class="input-group-prepend">
                                        <button type="button" class="btn quantity-right-plus" data-type="plus" data-field="">
                                            <i class="ti-angle-right"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                       <div class="product-buttons">
                            <form action="product-details" method="post">
                                <input type="hidden" name="" id="productId"value="<?php echo $pId;?>">
                                <a href="#" id="addCartButton" class="btn btn-solid">Add to Cart</a>
                                <!-- <a href="#" id="buyNowButton" class="btn btn-solid">Buy Now</a> -->
                            </form>
                        </div>
                    </div>
                </div>
            <?php }?>
            </div>
        </div>
    </div>
</section>

<!-- Modal for Zoom start(Optional) -->
<!-- Modal for Zoom start(Optional) -->
<div class="modal" id="zoomModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <style>
                    .close {
                    color: #ff0000; /* Set the color */ 
                    font-size: 1.5rem; /* Adjust size */
                    width: 40px;
                    cursor: pointer;
                    }

                    .close:hover {
                    color: #cc0000; /* Darker color on hover */
                    }

                </style>
                <span class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></span>
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
                <!-- <h4 class="modal-title"><?php echo $product_name;?></h4> -->
            </div>
            <!-- Modal Body -->
            <div class="modal-body">
                <button id="prevBtn" class="btn d-none d-md-inline-block"><i class="fa-regular fa-circle-left"></i></button>
                <img id="zoomedImage" src="" alt="" class="img-fluid">
                <button id="nextBtn" class="btn d-none d-md-inline-block"><i class="fa-regular fa-circle-right"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- Include jQuery and Bootstrap JS libraries (required for modal and functionality) -->


<!-- Modal CSS for positioning (optional, if you use Bootstrap already) -->
<style>
    .modal-body {
        text-align: center;
        position: relative;
    }

    #zoomedImage {
        max-width: 100%;
        max-height: 500px;
    }

    #prevBtn, #nextBtn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
    }

    #prevBtn {
        left: 10px;
    }

    #nextBtn {
        right: 10px;
    }
    

    /* Hide prev/next buttons on small screens */
    @media (max-width: 767px) {
        #prevBtn, #nextBtn {
            display: none;
        }
    }
</style>



<!-- Modal for Zoom ends(Optional) -->
<!-- Section ends -->



<!-- product-tab starts -->
<section class="tab-product m-0">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-lg-12">
                <ul class="nav nav-tabs nav-material" id="top-tab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="top-home-tab" data-bs-toggle="tab" href="#top-home" role="tab" aria-selected="true">Description</a>
                        <div class="material-border"></div>
                    </li>
                    <li class="nav-item"><a class="nav-link" id="profile-top-tab" data-bs-toggle="tab" href="#top-profile" role="tab" aria-selected="false">Details</a>
                        <div class="material-border"></div>
                    </li>
                    <!-- <li class="nav-item"><a class="nav-link" id="contact-top-tab" data-bs-toggle="tab" href="#top-contact" role="tab" aria-selected="false">Video</a>
                        <div class="material-border"></div>
                    </li>
                    <li class="nav-item"><a class="nav-link" id="review-top-tab" data-bs-toggle="tab" href="#top-review" role="tab" aria-selected="false">Product Review</a>
                        <div class="material-border"></div>
                    </li> -->
                </ul>
                <div class="tab-content nav-material" id="top-tabContent">
                    <div class="tab-pane fade show active" id="top-home" role="tabpanel" aria-labelledby="top-home-tab">
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                    </div>
                    <div class="tab-pane fade" id="top-profile" role="tabpanel" aria-labelledby="profile-top-tab">
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                        <div class="single-product-tables">
                            <table>
                                <tbody>
                                <tr>
                                    <td>Febric</td>
                                    <td>Chiffon</td>
                                </tr>
                                <tr>
                                    <td>Color</td>
                                    <td>Red</td>
                                </tr>
                                <tr>
                                    <td>Material</td>
                                    <td>Crepe printed</td>
                                </tr>
                                </tbody>
                            </table>
                            <table>
                                <tbody>
                                <tr>
                                    <td>Length</td>
                                    <td>50 Inches</td>
                                </tr>
                                <tr>
                                    <td>Size</td>
                                    <td>S, M, L .XXL</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="top-contact" role="tabpanel" aria-labelledby="contact-top-tab">
                        <div class="mt-4 text-center">
                            <iframe width="560" height="315" src="https://www.youtube.com/embed/BUWzX78Ye_8" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="top-review" role="tabpanel" aria-labelledby="review-top-tab">

                        
                    </div>
                </div>
            </div>
        </div>
    </div>
<style type="text/css">
   
.reviews {
    margin: 50px auto;
    padding: 20px;
}

.reviews-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.reviews h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 2em;
    color: #333;
}

/* Review List */
.review-list {
    margin-bottom: 20px;
}

.review-item {
    display: flex;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-top: 1px solid #ddd;
    flex-direction: column;
}

.review-header img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 15px;
}

.review-user {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 10px;
}

.review-rating {
    display: flex;
    color: #FFD700;
    gap: 3px;
}

.star {
    font-size: 20px;
}

.star.filled {
    color: #FFD700;
}

.review-info {
    display: flex;
    align-items: center;
    gap: 5px;
}

.username {
    font-size: 1.2em;
    font-weight: bold;
    color: #333;
    margin-top: 9px;
}

.rating-score {
    font-size: 1em;
    color: #888;
    margin-top: 1px;
}

.review-text {
    font-size: 1em;
    color: #555;
    line-height: 1.6;
    margin-top: 10px;
}

.review-footer {
    font-size: 0.9em;
    color: #888;
}

.user-location {
    font-style: italic;
}

.review-date {
    font-size: 0.8em;
    color: #aaa;
}

.reviews-header button {
    padding: 10px 20px;
    font-size: 1em;
    transition: all 0.3s ease;
    color: #fff;
    border-radius: 5px;
    text-transform: uppercase;
  font-weight: 600;
}


@media (max-width: 480px) {
    .reviews {
        width: 95%;
        padding: 15px;
    }

    .reviews h2 {
        font-size: 1.5em;
    }

    .review-item {
        flex-direction: column;
    }

    .review-rating {
        font-size: 1.2em;
    }

    .reviews-header button {
        padding: 8px 15px;
        font-size: 0.9em; 
        text-transform: uppercase;
  font-weight: 600;
    }
}


@media (max-width: 768px) {
    .reviews-header button {
        padding: 9px 18px; 
        font-size: 1em; 
        margin-top: -20px;
        text-transform: uppercase;
  font-weight: 600;
    }
}

</style>


    <section class="reviews">
        <div class="reviews-header">
            <h2>Customer Reviews</h2>
           <button class="btn btn-warning" id="rate" data-logged-in="<?php echo $loggedIn ? 'true' : 'false'; ?>" data-id="<?php echo $pId; ?>">
            Give Review
            </button>




        </div>
        <div class="review-list" id="review-list">
            
        </div>

        <div id="loading" style="display:none;">
        
            Loading...
        </div>

        <div class="load-more-sec">
            <a href="javascript:void(0)" class="loadMore">View All Reviews</a>
        </div>
       
    </section>

<!-- review modal -->
<!-- Bootstrap Modal for Review Form -->
<!-- Button that will be visible to all users -->


<!-- Toast Container (hidden by default) -->
<div class="toast-container position-fixed" style="top: 80px; right: 0; padding: 20px;">
    <div id="loginToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header" style="background-color: red; color: #fff;">
            <strong class="me-auto">You need to log in first to submit a review.</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        
    </div>
</div>

<!-- Review Modal (Bootstrap Modal) -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reviewModalLabel">Submit Your Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Review Form -->
        <form id="reviewForm" enctype="multipart/form-data" method="post">
          <!-- Product ID -->
          <input type="hidden" name="product_id" value="<?php echo $pId; ?>">

          <!-- Feedback -->
          <div class="mb-3">
            <label for="feedback" class="form-label">Your Feedback:</label>
            <textarea id="feedback" name="feedback" class="form-control" required></textarea>
            <div class="invalid-feedback" id="feedback-error" style="display: none;">Please provide your feedback.</div>
          </div>

          <!-- Additional Details -->
          <div class="mb-3">
            <label for="details" class="form-label">Additional Details:</label>
            <textarea id="details" name="details" class="form-control"></textarea>
            <div class="invalid-details" id="details-error" style="display: none;font-size: 0.875em;
            color: #dc3545;">Please provide additional feedback about this product.</div>
          </div>

          <!-- Image Upload -->
          <div class="mb-3">
            <label for="image" class="form-label">Upload Image (Optional file size max 200kb):</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
          </div>

          <!-- Rating -->
          <div class="mb-3">
            <label for="rating" class="form-label">Rating:</label>
            <div class="rating-stars" id="rating-stars">
              <span class="star" onclick="setRating(1)">&#9733;</span>
              <span class="star" onclick="setRating(2)">&#9733;</span>
              <span class="star" onclick="setRating(3)">&#9733;</span>
              <span class="star" onclick="setRating(4)">&#9733;</span>
              <span class="star" onclick="setRating(5)">&#9733;</span>
            </div>
            <input type="hidden" id="starRating" name="starRating" value="0">
            <div class="invalid-feedback" id="rating-error" style="display: none;">Please select a rating.</div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary" id="submitReviewBtn" disabled>Submit Review</button>
        </form>
      </div>
    </div>
  </div>
</div>



<!-- Add Bootstrap JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script> -->


<style type="text/css">
  
.rating-stars {
    font-size: 30px;
    color: #ccc;
    cursor: pointer;
    display: flex;
    justify-content: center;
    gap: 5px;
    margin-top: 5px;
}

.star {
    transition: color 0.3s ease;
}

.star.selected {
    color: #FFD700;
}

.modal-content {
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.modal-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #ddd;
    padding: 20px;
}

.modal-title {
    font-weight: bold;
    font-size: 1.5rem;
    color: #333;
}

.modal-body {
    padding: 30px;
    background-color: #fff;
}

.form-label {
    font-weight: 600;
    font-size: 1.1rem;
    color: #333;
   
}

.form-control {
    border-radius: 8px;
    border: 1px solid #ccc;
    padding: 15px;
    font-size: 1rem;
    transition: border 0.3s ease;
}

.form-control:focus {
    border-color: #ff9800; 
    box-shadow: 0 0 5px rgba(255, 152, 0, 0.5); 
}

button[type="submit"] {
    font-size: 1.1rem;
    font-weight: bold;
    padding: 12px;
    background-color: #ff9800;
    border: none;
    color: white;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #e68900; 
}

input[type="file"] {
    padding: 8px;
    font-size: 1rem;
    background-color: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #ddd;
}

@media (max-width: 768px) {
    .modal-dialog {
        max-width: 90%;
    }
    .modal-body {
        padding: 20px;
    }
    .rating-stars {
        font-size: 24px;
    }
}


</style>

<!-- Review Form Modal -->








                            

<!-- product section start -->
<style>
    .quantity {
        margin-top: 10px;
    }

    .quantity input {
        width: 50px;
        padding: 5px;
        margin: 3px;
        border: 1px solid #ced4da;
        text-align: center;
    }

    .addtocart_btn { 
        color: white;
        padding: 7px 6px;
        border: none;
        cursor: pointer;
    }

    .addtocart_btn a {
        color: black;
    }

    .qty-box {
        display: flex;
        align-items: center;
        font-family: Lato, sans-serif;
        font-size: 16px;

    }

    .qty-box button {
        background-color: #ddd;
        border: none;
        padding: 7px 12px;
        cursor: pointer;
        font-size: 16px;
    }

    .qty-box input {
        width: 70px;
        text-align: center;
        padding: 5px;
        margin: 0 5px;
        border: 1px solid #ced4da;
    }

    .qty-box button:focus, .qty-box input:focus {
        outline: none;
    }


    
    /* Add hover effect to the product box */
    .product-box {
    position: relative;
    transition: all 0.3s ease; /* Smooth transition for hover effect */
    }

    .product-box .img-block img {
        transition: transform 0.3s ease; /* Smooth image zoom effect */
    }

    .product-box:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Adding shadow effect */
        transform: scale(1.05); /* Slightly zoom in the product box */
    }

    /* Image zoom effect */
    .product-box:hover .img-block img {
        transform: scale(1.1); /* Zoom in the image */
    }

    /* Cart details hover effect */
    .product-box:hover .cart-details {
        opacity: 1;
        visibility: visible;
        transition: opacity 0.3s ease;
    }

    /* Button hover effect */
    .product-box .cart-details a,
    .product-box .cart-details button {
        opacity: 1; /* Hidden by default */
        visibility: visible;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .product-box:hover .cart-details a,
    .product-box:hover .cart-details button {
        opacity: 1; /* Visible on hover */
        visibility: visible;
    }

    /* Hover effect on product title */
    .product-box:hover .product-info h6 {
        color: #ff5e00; /* Change color of product name */
    }

    /* Select dropdown appearance on hover */
    .product-box:hover .select-dropdown select {
        border-color: #ff5e00; /* Change border color */
    }

    .product-box .qty-add-box button {
        transition: background-color 0.3s ease;
    }

    .product-box:hover .qty-add-box button {
        background-color: #ff5e00 !important; /* Change background on hover */
        color: white !important;
    }

</style>


<section class="section-b-space ratio_square product-related">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="title pt-0">Related Products</h2>
            </div>
        </div>
        <div class="slide-6">
            <?php 
                $products = $crud->Read('product_details', "1");
                if ($products) {
                    foreach ($products as $readKey) {
                        $product_id = $readKey['product_id']; 
                        $product_name = $readKey['product_name']; 
                        $product_price = $readKey['new_price']; 
                        $product_img = $readKey['img1']; 
                        $p_id = base64_encode($product_id);
            ?>
            <div class="product-box">
                <div class="img-block">
                    <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                    <div class="cart-details">
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                    </div>
                </div>
                <div class="product-info">
                    <a href="#"><h6><?php echo $product_name;?></h6></a>
                    <h5>Rs.<?php echo $product_price;?> <del>₹1000.00</del></h5>

                    <!-- Quantity Selector -->                         
                    <div class="qty-add-box">
                        <div class="qty-box">
                            <label>Qty:</label>
                            <div class="input-group">                               
                                <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">                                
                            </div>
                            <div class="addtocart_btn">
                                <a href="javascript:void(0)" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">
                                    <button class="add-to-cart-btn" title="Buy Now">ADD&nbsp;<i class="ti-shopping-cart"></i></button>
                                </a>
                            </div>  
                        </div>
                        <!-- Add to Cart Button -->                                                           
                    </div>                     
                </div>                                      
            </div>
            <?php }}?>           
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.add-to-cart-btn').forEach(function(button) {
            button.addEventListener('click', function() {
                // Get the quantity value from the closest product box
                var quantity = this.closest('.product-box').querySelector('.input-number').value;
                var productId = this.closest('.product-box').querySelector('.product-id').value; // Get product ID dynamically

                // Log for debugging purposes (replace this with actual cart update code)
                console.log('Adding to cart: Product ID ' + productId + ', Quantity: ' + quantity);
                
                // Here you can send the data using AJAX or form submission
            });
        });
    });

    // Quantity increment and decrement functionality
    document.querySelectorAll('.increment-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            var input = this.closest('.qty-box').querySelector('.input-number');
            input.value = parseInt(input.value) + 1;
        });
    });

    document.querySelectorAll('.decrement-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            var input = this.closest('.qty-box').querySelector('.input-number');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        });
    });
</script>

<!-- product section end -->


<!-- footer section start -->
<?php include("include/footer.php");?>
<!-- footer section end -->

<?php include("include/modals.php");?>



<script src="assets/js/jquery-3.3.1.min.js" ></script>

<!-- menu js-->
<script src="assets/js/menu.js"></script>

<!-- timer js-->
<script src="assets/js/flipclock.js"></script>

<!-- slick js-->
<script  src="assets/js/slick.js"></script>

<!-- Bootstrap js-->
<script src="assets/js/bootstrap.bundle.min.js" ></script>


<!-- Bootstrap Notification js-->
<script src="assets/js/bootstrap-notify.min.js"></script>

<!-- Theme js-->
<script src="assets/js/script.js" ></script>
<!-- modal js-->
<script src="assets/js/modal.js" ></script>
<!-- Include SweetAlert2 from CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    var images = [
        "admin/<?php echo $product_image1; ?>",
        "admin/<?php echo $product_image2; ?>",
        "admin/<?php echo $product_image3; ?>",
        "admin/<?php echo $product_image4; ?>"
    ];
    var currentIndex = 0;

    $(".thumbnail").click(function() {
        // Get the 'data-large' attribute which contains the large image path
        var largeImage = $(this).data("large");
        
        // Update the main image src
        $("#zoomedImage").attr("src", largeImage);
        $("#zoomModal").modal("show");
        
        // Find index of the clicked image in the images array
        currentIndex = images.indexOf(largeImage);
    });

    // Next Button functionality
    $("#nextBtn").click(function() {
        if (currentIndex < images.length - 1) {
            currentIndex++;
            $("#zoomedImage").attr("src", images[currentIndex]);
        }
    });

    // Previous Button functionality
    $("#prevBtn").click(function() {
        if (currentIndex > 0) {
            currentIndex--;
            $("#zoomedImage").attr("src", images[currentIndex]);
        }
    });

    // Ensure modal close functionality works (fallback)
    $(".close").click(function() {
        $("#zoomModal").modal("hide");
    });
</script>

    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <script>
     $(document).ready(function() {
    
        $(".quantity-left-minus").off("click").on("click", function(e) {
            var currentValue = parseInt($('#quantity').val(), 10);  
            if (currentValue > 0) {
                $('#quantity').val(currentValue - 1);
            }
        });

        $(".quantity-right-plus").off("click").on("click", function(e) {
            var currentValue = parseInt($('#quantity').val(), 10); 
            $('#quantity').val(currentValue + 1); 
        });

        // Add to cart button functionality
        $('#addCartButton').on("click", function(e) {
        e.preventDefault();

        var productId = $('#productId').val();
        var quantity = $('#quantity').val();

        // Validate the quantity input
        if (quantity <= 0 || isNaN(quantity)) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Quantity',
                text: 'Please enter a valid quantity.',
                confirmButtonText: 'OK'
            });
            return;
        }

        $.ajax({
            type: 'POST',
            url: 'xhr/redirect',
            data: {
                action: 'add_cart',
                product_id: productId,
                quantity: quantity
            },
            success: function(response) {
                var data = JSON.parse(response);

                // 🔴 USER NOT LOGGED IN — SHOW ALERT FIRST
                if (data.status === "not_logged_in") {
                    Swal.fire({
                        icon: 'info',
                        title: 'Login Required',
                        text: data.message,
                        confirmButtonText: 'Login'
                    }).then(() => {
                        window.location.href = data.redirect; // login page
                    });
                    return;
                }

                // 🟢 SUCCESS MESSAGE
                if (data.message) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'cart';
                    });
                    return;
                }

                // 🔴 OTHER ERRORS
                if (data.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.error,
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'An error occurred while processing your request.',
                    confirmButtonText: 'OK'
                });
            }
        });
    });


    // Buy Now button functionality
    $('#buyNowButton').click(function(e) {
        e.preventDefault();

        var productId = $('#productId').val();

        $.ajax({
            type: 'POST',
            url: 'xhr/redirect',
            data: { 
                action: 'buy_now',  
                product_id: productId  
            },
            success: function(response) {
                var data = JSON.parse(response); 

                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            },
            error: function() {
                alert('An error occurred while processing your request.');
            }
        });
    });
    $('#add-to-wishlist').click(function(e) {
        e.preventDefault();

        var productId = $('#productId').val();

        $.ajax({
            type: 'POST',
            url: 'xhr/redirect', 
            data: {
                action: 'wishlist',
                product_id: productId
            },
            success: function(response) {
                var data = JSON.parse(response); 

               
                if (data.message) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                             window.location.reload();   
                        }
                    });
                }

                
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'An error occurred while processing your request.',
                    confirmButtonText: 'OK'
                });
            }
        });
    });

});

    </script>
    
<script type="text/javascript">
    $(document).ready(function () {
        var currentPage = 1;  
        var productId = '<?= $pId ?>'; 

        loadReviews(currentPage);  

        $(".loadMore").on('click', function (e) {
            e.preventDefault();  
            currentPage++; 
   
            if ($('#loading').is(':visible')) return;

            $('#loading').show(); 

            loadReviews(currentPage); 
        });

        function loadReviews(page) {
            $.ajax({
                url: 'xhr/fetch-reviews', 
                type: 'GET', 
                data: { 
                    page: page,
                    productId: productId  
                },
                success: function (response) {
                    $('#loading').hide(); 

                    if (response.trim() !== 'no_more_reviews') {
                        $('#review-list').append(response);  
                    } else {
                        $('.loadMore').hide(); 
                        $('#review-list').append('<p style="text-align: center; font-size: 16px; font-weight: bold; color: #333;">No more reviews</p>');
                    }
                },
                error: function () {
                    $('#loading').hide();
                    $('#loading').text('An error occurred, please try again.');
                }
            });
        }
    });
</script>

    <script type="text/javascript">
 document.getElementById('rate').addEventListener('click', function(e) {
    
    // alert("Button clicked!");

    var isLoggedIn = $(this).data('logged-in');  
    
    // alert("Logged In Status (from button): " + isLoggedIn);
    // alert("Type of Logged In Status: " + typeof isLoggedIn); 

    if (isLoggedIn === true) {
        // alert("User is logged in, showing modal.");

        $('#reviewModal').modal('show');

        var toast = new bootstrap.Toast(document.getElementById('loginToast'));
        toast.hide();
    } else {  
        // alert("User is NOT logged in, showing toast.");

        e.preventDefault();

        $('#reviewModal').modal('hide');

        var toast = new bootstrap.Toast(document.getElementById('loginToast'));
        toast.show();

        setTimeout(function() {
      
            window.location.href = 'login'; 
        }, 3000);
    }
});


</script>

<script>

function setRating(rating) {
   
    $('#starRating').val(rating);

    $('.rating-stars .star').each(function(index) {
        if (index < rating) {
            $(this).addClass('selected');
        } else {
            $(this).removeClass('selected');
        }
    });

    validateForm();
}

function validateForm() {
    var feedback = $('#feedback').val();
    var starRating = $('#starRating').val();
    var details = $('#details').val();
    var submitBtn = $('#submitReviewBtn');

    $('#formErrorMessage').html('');

    if (!feedback.trim()) {
        $('#feedback-error').show();
    } else {
        $('#feedback-error').hide();
    }


    if (starRating === "0") {
        $('#rating-error').show();
    } else {
        $('#rating-error').hide();
    }

    if (!details.trim()) {
        $('#details-error').show();
    } else {
        $('#details-error').hide();
    }

    if (feedback.trim() && starRating !== "0" && details.trim()) {
        submitBtn.prop('disabled', false);
    } else {
        submitBtn.prop('disabled', true);
        $('#formErrorMessage').show();
    }
}

$('#reviewForm').on('submit', function(event) {
    event.preventDefault(); 
    var feedback = $('#feedback').val();
    var details = $('#details').val();
    var starRating = $('#starRating').val();
    var imageFile = $('#image')[0].files[0]; 
    var productId = $("input[name='product_id']").val();

    var formData = new FormData();
    formData.append('feedback', feedback);
    formData.append('details', details);
    formData.append('starRating', starRating);
    formData.append('product_id', productId);

    if (imageFile) {
        formData.append('image', imageFile);
    }

    if (!feedback.trim() || !details.trim() || starRating === "0") {

        $('#formErrorMessage').html("Please fill all the details (feedback, rating, and details).");
        $('#submitReviewBtn').prop("disabled", true);
        return;
    } else {
        $('#formErrorMessage').html(""); 
        $('#submitReviewBtn').prop("disabled", true);

        $.ajax({
            type: "POST",
            processData: false,
            contentType: false, 
            cache: false,
            dataType: "json",
            url: "xhr/submit-reviews", // The PHP script handling the review submission
            mimeType: 'multipart/form-data',
            data: formData,
            beforeSend: function() {
                $('#submitReviewBtn').prop("disabled", true);
            },
            success: function(response) {
                if (response.success) { // Check for success in response
                    Swal.fire({
                        icon: 'success',
                        title: 'Review submitted successfully',
                        showConfirmButton: true,
                        timer: 2000
                    }).then(function() {
                        $('#reviewModal').modal('hide');
                    });
                } else if (response.error) { // Check for error in response
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission failed',
                        html: `<span style="color: red;">${response.error}</span>`
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Request failed',
                    text: 'Something went wrong'
                });
            },
            complete: function() {
                $('#submitReviewBtn').prop("disabled", false);
            }
        });

    }
});

$('#feedback').on('input', validateForm);
$('.star').on('click', validateForm);
$('#details').on('input', validateForm);


</script>
</body>
</html>
