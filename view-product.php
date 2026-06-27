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
                        <li class="breadcrumb-item active" aria-current="page"> View PRODUCT</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->


<!-- section start -->
<!-- <section>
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
                                <div><img src="admin/<?php echo$product_image1;?>" alt="" class="img-fluid "></div>
                                <div><img src="admin/<?php echo$product_image2;?>" alt="" class="img-fluid "></div>
                                <div><img src="admin/<?php echo$product_image3;?>" alt="" class="img-fluid "></div>
                                <div><img src="admin/<?php echo$product_image4;?>" alt="" class="img-fluid "></div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-sm-10 col-xs-12 order-up">
                    <div class="product-right-slick">
                        <div><img src="admin/<?php echo $product_image1;?>" alt="" class="img-fluid  image_zoom_cls-0"></div>
                        <div><img src="admin/<?php echo $product_image2;?>" alt="" class="img-fluid  image_zoom_cls-1"></div>
                        <div><img src="admin/<?php echo $product_image3;?>" alt="" class="img-fluid  image_zoom_cls-2"></div>
                        <div><img src="admin/<?php echo $product_image4;?>" alt="" class="img-fluid  image_zoom_cls-3"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="product-right product-description-box">
                        <h2><?php echo $product_name;?></h2>
                        <div class="border-product">
                            <h6 class="product-title">product details</h6>
                            <p><?php echo $product_details;?></p>
                        </div>
                        <div class="single-product-tables border-product detail-section">
                            <table>
                                <tbody>
                                <tr>
                                    <td>Febric:</td>
                                    <td>Chiffon</td>
                                </tr>
                                <tr>
                                    <td>Color:</td>
                                    <td>Red</td>
                                </tr>
                                <tr>
                                    <td>Material:</td>
                                    <td>Crepe printed</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="border-product">
                            <h6 class="product-title">share it</h6>
                            <div class="product-icon">
                                <ul class="product-social">
                                    <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google-plus"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fa fa-rss"></i></a></li>
                                </ul>
                                <form class="d-inline-block">
                                    <button type="button" class="wishlist-btn" id="add-to-wishlist" data-product-id="<?php echo $product_id; ?>"><i class="fa fa-heart"></i><span class="title-font">Add To WishList</span></button>
                                </form>

                            </div>
                        </div>
                        <div class="border-product">
                            <h6 class="product-title">100% SECURE PAYMENT</h6>
                            <div class="payment-card-bottom">
                                <ul>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/visa.png" alt=""></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/mastercard.png" alt=""></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/paypal.png" alt=""></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/american-express.png" alt=""></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/images/icon/discover.png" alt=""></a>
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
                            <h6 class="product-title">Time Reminder</h6>
                            <div class="timer">
                                <p id="demo"><span>25 <span class="padding-l">:</span> <span class="timer-cal">Days</span> </span><span>22 <span class="padding-l">:</span> <span class="timer-cal">Hrs</span> </span><span>13 <span class="padding-l">:</span> <span class="timer-cal">Min</span> </span><span>57 <span class="timer-cal">Sec</span></span>
                                </p>
                            </div>
                            <h6 class="product-title">select size</h6>
                            <div class="size-box">
                                <ul>
                                    <li class="active"><a href="javascript:void(0)">s</a></li>
                                    <li><a href="javascript:void(0)">m</a></li>
                                    <li><a href="javascript:void(0)">l</a></li>
                                    <li><a href="javascript:void(0)">xl</a></li>
                                </ul>
                            </div>
                            <h6 class="product-title">quantity</h6>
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
</section> -->
<!-- Section ends -->

<!-- tab section start -->
<style>
/* Default styles */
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
    background-color: #ff5e00; /* Change background on hover */
    color: white;
}
</style>

<section class=" tab-layout1 section-b-space">
    <div class="theme-tab">
        <ul class="tabs border-top-0">
            <li class="current">
                <a href="tab-1">top rated</a>
            </li>
            <li class="">
                <a href="tab-2">on sale</a>
            </li>
            <li class="">
                <a href="tab-3">30% off</a>
            </li>
            <li class="">
                <a href="tab-4">most popular</a>
            </li>
            <li class="">
                <a href="tab-5">popular</a>
            </li>
        </ul>
        <div class="tab-content-cls ratio_square">
            <div id="tab-1" class="tab-content active default" >
                <div class="container shadow-cls">
                    <div class="drop-shadow">
                        <div class="left-shadow">
                            <img src="assets/images/left.png" alt="" class=" img-fluid">
                        </div>
                        <div class="right-shadow">
                            <img src="assets/images/right.png" alt="" class=" img-fluid">
                        </div>
                    </div>
                    <div class="row border-row1 m-0">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                        
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>Apple</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option> 
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                        
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/4.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/5.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/7.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/9.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-2" class="tab-content" >
                <div class="container shadow-cls">
                    <div class="drop-shadow">
                        <div class="left-shadow">
                            <img src="assets/images/left.png" alt="" class=" img-fluid">
                        </div>
                        <div class="right-shadow">
                            <img src="assets/images/right.png" alt="" class=" img-fluid">
                        </div>
                    </div>
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/4.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/5.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/7.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/9.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-3" class="tab-content" >
                <div class="container shadow-cls">
                    <div class="drop-shadow">
                        <div class="left-shadow">
                            <img src="assets/images/left.png" alt="" class=" img-fluid">
                        </div>
                        <div class="right-shadow">
                            <img src="assets/images/right.png" alt="" class=" img-fluid">
                        </div>
                    </div>
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/4.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/5.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/7.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/9.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-4" class="tab-content" >
                <div class="container shadow-cls">
                    <div class="drop-shadow">
                        <div class="left-shadow">
                            <img src="assets/images/left.png" alt="" class=" img-fluid">
                        </div>
                        <div class="right-shadow">
                            <img src="assets/images/right.png" alt="" class=" img-fluid">
                        </div>
                    </div>
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/4.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/5.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/7.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/9.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-5" class="tab-content" >
                <div class="container shadow-cls">
                    <div class="drop-shadow">
                        <div class="left-shadow">
                            <img src="assets/images/left.png" alt="" class=" img-fluid">
                        </div>
                        <div class="right-shadow">
                            <img src="assets/images/right.png" alt="" class=" img-fluid">
                        </div>
                    </div>
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/4.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/5.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/7.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/9.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box product-select-box">
                                <div class="img-block">
                                    <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                        <a href="" title="share"><i class="fa-regular fa-share-from-square"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg <del>₹963.00</del><h5>
                                </div>
                                <!-- <div class="select-dropdown">
                                    <select>
                                        <option value="500">500 g - $8</option>
                                        <option value="250">250 g - $5</option>
                                        <option value="100">100 g - $3</option>
                                    </select>
                                </div> -->
                                <div class="qty-add-box">
                                    <div class="qty-box">
                                        <label>qty:</label>
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control input-number" value="1">
                                        </div>
                                        <button  title="buy now">add <i class="ti-shopping-cart" ></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- tab section start -->

<!-- product-tab starts -->
<!-- <section class="tab-product m-0">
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
                    <li class="nav-item"><a class="nav-link" id="contact-top-tab" data-bs-toggle="tab" href="#top-contact" role="tab" aria-selected="false">Video</a>
                        <div class="material-border"></div>
                    </li>
                    <li class="nav-item"><a class="nav-link" id="review-top-tab" data-bs-toggle="tab" href="#top-review" role="tab" aria-selected="false">Write Review</a>
                        <div class="material-border"></div>
                    </li>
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
                        <form class="theme-form">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="media">
                                        <label>Rating</label>
                                        <div class="media-body ms-3">
                                            <div class="rating three-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" placeholder="Enter Your name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control"  placeholder="Email" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="review">Review Title</label>
                                    <input type="text" class="form-control" placeholder="Enter your Review Subjects" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="review">Review Title</label>
                                    <textarea class="form-control" placeholder="Wrire Your Testimonial Here" id="exampleFormControlTextarea1" rows="6"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <button class="btn btn-solid" type="submit">Submit YOur Review</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!-- product-tab ends -->


<!-- product section start -->
<!-- <section class="section-b-space ratio_square product-related">
    <div class="container">
        <div class="row">
            <div class="col-12 ">
                <h2 class="title pt-0">related products</h2></div>
        </div>
        <div class="slide-6">
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="#"><img src="assets/images/product/1.jpg" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6>richard mcClintock</h6></a>
                        <h5>$963.00</h5>
                    </div>
                    <div class="addtocart_box">
                        <div class="addtocart_detail">
                            <div>
                                <div class="color">
                                    <h5>color</h5>
                                    <ul class="color-variant">
                                        <li class="light-purple active"></li>
                                        <li class="theme-blue"></li>
                                        <li class="theme-color"></li>
                                    </ul>
                                </div>
                                <div class="size">
                                    <h5>size</h5>
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <div class="addtocart_btn">
                                    <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">add to cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="close-cart">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="#"><img src="assets/images/product/2.jpg" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6>richard mcClintock</h6></a>
                        <h5>$963.00</h5>
                    </div>
                    <div class="addtocart_box">
                        <div class="addtocart_detail">
                            <div>
                                <div class="color">
                                    <h5>color</h5>
                                    <ul class="color-variant">
                                        <li class="light-purple active"></li>
                                        <li class="theme-blue"></li>
                                        <li class="theme-color"></li>
                                    </ul>
                                </div>
                                <div class="size">
                                    <h5>size</h5>
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <div class="addtocart_btn">
                                    <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">add to cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="close-cart">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="#"><img src="assets/images/product/3.jpg" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6>richard mcClintock</h6></a>
                        <h5>$963.00</h5>
                    </div>
                    <div class="addtocart_box">
                        <div class="addtocart_detail">
                            <div>
                                <div class="color">
                                    <h5>color</h5>
                                    <ul class="color-variant">
                                        <li class="light-purple active"></li>
                                        <li class="theme-blue"></li>
                                        <li class="theme-color"></li>
                                    </ul>
                                </div>
                                <div class="size">
                                    <h5>size</h5>
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <div class="addtocart_btn">
                                    <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">add to cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="close-cart">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="#"><img src="assets/images/product/4.jpg" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6>richard mcClintock</h6></a>
                        <h5>$963.00</h5>
                    </div>
                    <div class="addtocart_box">
                        <div class="addtocart_detail">
                            <div>
                                <div class="color">
                                    <h5>color</h5>
                                    <ul class="color-variant">
                                        <li class="light-purple active"></li>
                                        <li class="theme-blue"></li>
                                        <li class="theme-color"></li>
                                    </ul>
                                </div>
                                <div class="size">
                                    <h5>size</h5>
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <div class="addtocart_btn">
                                    <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">add to cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="close-cart">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="#"><img src="assets/images/product/5.jpg" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6>richard mcClintock</h6></a>
                        <h5>$963.00</h5>
                    </div>
                    <div class="addtocart_box">
                        <div class="addtocart_detail">
                            <div>
                                <div class="color">
                                    <h5>color</h5>
                                    <ul class="color-variant">
                                        <li class="light-purple active"></li>
                                        <li class="theme-blue"></li>
                                        <li class="theme-color"></li>
                                    </ul>
                                </div>
                                <div class="size">
                                    <h5>size</h5>
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <div class="addtocart_btn">
                                    <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">add to cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="close-cart">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="#"><img src="assets/images/product/6.jpg" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6>richard mcClintock</h6></a>
                        <h5>$963.00</h5>
                    </div>
                    <div class="addtocart_box">
                        <div class="addtocart_detail">
                            <div>
                                <div class="color">
                                    <h5>color</h5>
                                    <ul class="color-variant">
                                        <li class="light-purple active"></li>
                                        <li class="theme-blue"></li>
                                        <li class="theme-color"></li>
                                    </ul>
                                </div>
                                <div class="size">
                                    <h5>size</h5>
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <div class="addtocart_btn">
                                    <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">add to cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="close-cart">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="#"><img src="assets/images/product/6.jpg" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6>richard mcClintock</h6></a>
                        <h5>$963.00</h5>
                    </div>
                    <div class="addtocart_box">
                        <div class="addtocart_detail">
                            <div>
                                <div class="color">
                                    <h5>color</h5>
                                    <ul class="color-variant">
                                        <li class="light-purple active"></li>
                                        <li class="theme-blue"></li>
                                        <li class="theme-color"></li>
                                    </ul>
                                </div>
                                <div class="size">
                                    <h5>size</h5>
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <div class="addtocart_btn">
                                    <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">add to cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="close-cart">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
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
    $('#addCartButton').on("click", function(e) {  // Fixed: removed duplicate `.on("click")`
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

               
                if (data.message) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                             window.location.href = 'cart';  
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
    
</body>
</html>
