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
<style type="text/css">
    .cat-img{
        max-width: 80px;
    }

</style>
<style type="text/css">
    /* Container for the category section */
    .category-section {
        padding: 20px 0;
        margin-top: -35px;
    }

    .container {
        max-width: 100%;
        margin: 0 auto;
    }

    /* Single Category Card */
    .category-card {
        
        /*padding: 20px;*/
    }

    /* Grid for category items inside the card (wrap categories horizontally) */
    .category-wrapper-container {
        display: flex; /* Use flexbox to lay items horizontally */
        flex-wrap: nowrap; /* Prevent items from wrapping to the next line */
        gap: 20px; /* Adjust the gap between items */
        overflow-x: auto; /* Allow horizontal scrolling */
        padding-bottom: 10px; /* Add padding at the bottom */
    }

    /* Category Item */
    .category-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 10px;
        border-radius: 8px;
        transition: all 0.3s ease;
        min-width: 150px; /* Set a minimum width for each category */
    }

    /*.category-wrapper:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-5px);
    }
*/
    /* Category Image */
    .cat-img {
        max-width: 80px; /* Adjust image size */
        height: auto;
        margin-bottom: 10px;
    }

    /* Category Title */
    .category-title h5 {
        font-size: 14px;
        color: #333;
        font-weight: bold;
        margin: 0;
    }

    .category-title a {
        text-decoration: none;
        color: inherit;
    }

    /* Make the category container scrollable on small screens */
    @media (max-width: 768px) {
        .category-wrapper-container {
            overflow-x: scroll; /* Enable horizontal scrolling */
            -webkit-overflow-scrolling: touch; /* Smooth scrolling on mobile */
        }
        

        .category-wrapper {
            min-width: 115px; /* Adjust the minimum width of category items */
        }

        .cat-img {
            max-width: 70px; /* Reduce the size of the images on smaller screens */
        }

        .category-title h5 {
            font-size: 12px; /* Smaller font size for better readability */
        }
    }

    /* Optional: Add styles for mobile devices */
   @media (max-width: 480px) {
    .category-wrapper-container {
        padding-left: 5px;
        padding-right: 5px;
        gap: 4px; /* Adjust the gap to make it smaller on mobile */
    }

    .category-wrapper {
        padding: 8px; /* Reduce padding for category items on smaller screens */
    }

    .cat-img {
        max-width: 60px; /* Optionally, adjust the image size for smaller screens */
    }

    .category-title h5 {
        font-size: 12px; /* Adjust title font size for better readability */
    }
}

    @media (min-width: 1024px) {
    .category-card {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
}

/* Optional: Adjust category card for small screens (e.g., mobile devices) */
@media (max-width: 1023px) {
    .category-card {
        background-color: #fff;
        border-radius: 4px; /* Smaller border radius for mobile */
        box-shadow: none; /* Remove shadow for mobile devices */
        padding: 15px; /* Adjust padding for mobile */
    }
}
</style>

<!-- category section start -->
<section class="category-section">
    <div class="container">
        <!-- Single Card for Multiple Categories -->
        <div class="category-card">
            <div class="category-wrapper-container">
                <!-- Category 1 -->
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/veges.png" alt="Vegetables" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Vegetables</h5></a>
                    </div>
                </div>

                <!-- Category 2 -->
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/seeds.png" alt="Foodgrains" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Foodgrains</h5></a>
                    </div>
                </div>

                <!-- Category 3 -->
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/bakery.png" alt="Bakery" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Bakery</h5></a>
                    </div>
                </div>

                <!-- Category 4 -->
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/gardening.png" alt="Gardening" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Gardening Tools</h5></a>
                    </div>
                </div>

                <!-- Category 5 -->
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/gardening.png" alt="Gardening" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Gardening Tools</h5></a>
                    </div>
                </div>
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/gardening.png" alt="Gardening" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Gardening Tools</h5></a>
                    </div>
                </div>
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/gardening.png" alt="Gardening" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Gardening Tools</h5></a>
                    </div>
                </div>
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="product-details">
                            <img src="assets/images/category/grocery/gardening.png" alt="Gardening" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="product-details"><h5>Gardening Tools</h5></a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- home slider section start-->
<div class="">
    <section class="p-0 full-slider shadow-home">
        <?php include("slider.php");?>
    </section>
</div>
<!-- home slider section end-->


<!-- category section start -->
<section class="section-b-space ratio_square product-related">
    <div class="container">
        <div class="row">
            <div class="col-12 ">
                <h2 class="title pt-0">related products</h2></div>
        </div>
        <div class="slide-6">
             <?php 
                // $products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $products = $crud->Read('product_details', "1");
                if ($products) {
                    foreach ($products as $readKey) {
                        $product_id = $readKey['product_id']; 
                        $product_name = $readKey['product_name']; 
                        $product_price = $readKey['new_price']; 
                        $product_img = $readKey['img1']; 
                        $p_id = base64_encode($product_id);
                ?>
            <div class="">
                <div class="product-box">
                    <div class="img-block">
                        <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class=" img-fluid bg-img" alt=""></a>
                        <div class="cart-details">
                            <button tabindex="0"  class="addcart-box" title="Quick shop"><i class="ti-shopping-cart" ></i></button>
                            <a href="javascript:void(0)" title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                            <a href="compare.html"  title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="#"><h6><?php echo $product_name;?></h6></a>
                        <h5>Rs.<?php echo $product_price;?></h5>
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
            <?php }}?>
            
        </div>
    </div>
</section>
<!-- category section end -->


<!-- collection banner start -->
<section class="ratio2_1 section-b-space">
    <div class="container">
        <div class="row partition-3">
            <?php 
                // $products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $banner2 = $crud->Read('add_two_banners', "1");
                if ($products) {
                    foreach ($banner2 as $readKey) {
                        $banner_id = $readKey['id']; 
                        $banner_name = $readKey['name']; 
                        // $product_price = $readKey['new_price']; 
                        $banner_img = $readKey['image']; 
                        $p_id = base64_encode($banner_id);
                ?>
            <div class="col-md-6">
                <a href="product-details">
                    <div class="collection-banner border-0 p-center text-center">
                        <div class="img-part">
                            <img src="admin/<?php echo $banner_img;?>" class=" img-fluid  bg-img" alt="" style="max-width: 20px">
                        </div>
                        <!-- <div class="contain-banner">
                            <div>
                                <div class="banner-deal">
                                    <h6>free shipping</h6>
                                </div>
                                <h3>Vegetables</h3>
                                <h6>shop now</h6>
                            </div>
                        </div> -->
                    </div>
                </a>
            </div>
        <?php }}?>
            <!-- <div class="col-md-6">
                <a href="product-details">
                    <div class="collection-banner border-0 p-center text-center">
                        <div class="img-part">
                            <img src="assets/images/grocery/banner/fruits.jpg" class=" img-fluid bg-img" alt="">
                        </div>
                        <div class="contain-banner">
                            <div>
                                <div class="banner-deal">
                                    <h6>minimum 30% off</h6>
                                </div>
                                <h3>Fruits</h3>
                                <h6>shop now</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div> -->
        </div>
    </div>
</section>
<!-- collection banner end -->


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



<!-- Category banner section start -->
<section class="ratio2_1">
    <div class="container">
        <div class="row partition-3">
            <?php 
                // $products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $banner2 = $crud->Read('add_three_banners', "1");
                if ($products) {
                    foreach ($banner2 as $readKey) {
                        $banner_id = $readKey['id']; 
                        $banner_name = $readKey['name']; 
                        // $product_price = $readKey['new_price']; 
                        $banner_img = $readKey['image']; 
                        $p_id = base64_encode($banner_id);
                ?>
            <div class="col-md-4">
                <a href="product-details">
                    <div class="collection-banner p-right text-center">
                        <div class="img-part">
                            <img src="admin/<?php echo $banner_img;?>" class=" img-fluid bg-img" alt="">
                        </div>
                        <!-- <div class="contain-banner banner-3">
                            <div>
                                <div class="banner-deal">
                                    <h6>save 10% off</h6>
                                </div>
                                <h3>leather bag</h3>
                                <h6>shop now</h6>
                            </div>
                        </div> -->
                    </div>
                </a>
            </div>
            <?php }}?>
        </div>
    </div>
</section>
<!-- Category banner section end -->


<!-- Product slider section start -->
<section class="slider-section slider-layout-4 section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-6 pe-0 ratio_square line-abjust">
                <div class="tab-head">
                    <h2 class="title">last chance to buy</h2>
                </div>
                <div class="veg-2">
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/4.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/5.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/7.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
             <?php 
                // $products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $verticalBanner = $crud->Read('vertical_banner', "1");
                if ($verticalBanner) {
                   
                        $banner_id = $verticalBanner[0]['id']; 
                        $banner_name = $verticalBanner[0]['name']; 
                        // $product_price = $readKey['new_price']; 
                        $banner_img = $verticalBanner[0]['image']; 
                        $p_id = base64_encode($banner_id);
                ?>
            <div class="col-xl-2 side-banner side-banner3 pe-0 d-none d-xl-block">
                <a href="product-details"><img src="admin/<?php echo $banner_img;?>" alt="" class="img-fluid" style="border-radius: 8px;box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);"></a>
            </div>
        <?php }?>
            <div class="col-xl-6 col-lg-6 ps-0 ratio_square same-slider">
                <div class="tab-head">
                    <h2 class="title">fresh Products</h2>
                </div>
                <div class="veg-3">
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/9.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/7.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/5.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                    <div>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/4.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details"><img src="assets/images/grocery/pro/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="compare.html" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="select-dropdown">
                                <select>
                                    <option value="500">500 g - $8</option>
                                    <option value="250">250 g - $5</option>
                                    <option value="100">100 g - $3</option>
                                </select>
                            </div>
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
</section>
<!-- Product slider section end -->


<!-- blog section start -->
<section class="blog-section grey-bg section-b-space ratio3_2">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-12">
                <div class="review-box">
                    <h2 class="title">Customers Review</h2>
                    <div class="slide-1">
                        <div>
                            <div class="review-content">
                                <div class="avtar">
                                    <img src="assets/images/testimonial/1.jpg" alt="" >
                                </div>
                                <h5>mark jecno</h5>
                                <h6>ratings</h6>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration dummy text .</p>
                            </div>
                        </div>
                        <div>
                            <div class="review-content">
                                <div class="avtar">
                                    <img src="assets/images/testimonial/1.jpg" alt="">
                                </div>
                                <h5>suraj ainai</h5>
                                <h6>ratings</h6>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration dummy text .</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- blog section end -->
<style type="text/css">
    .checked{
        color: orange;
    }
</style>

<!-- section start -->
<!-- <section class="">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 logo no-border">
                <h2 class="title">trusted brand</h2>
                <div class="logo-3 border-logo">
                    <div>
                        <div class="logo-img">
                            <img src="assets/images/logo/1.png" class=" img-fluid" alt="">
                        </div>
                        <div class="logo-img">
                            <img src="assets/images/logo/2.png" class=" img-fluid" alt="">
                        </div>
                    </div>
                    <div>
                        <div class="logo-img">
                            <img src="assets/images/logo/3.png" class=" img-fluid" alt="">
                        </div>
                        <div class="logo-img">
                            <img src="assets/images/logo/4.png" class=" img-fluid" alt="">
                        </div>
                    </div>
                    <div>
                        <div class="logo-img">
                            <img src="assets/images/logo/5.png" class=" img-fluid" alt="">
                        </div>
                        <div class="logo-img">
                            <img src="assets/images/logo/6.png" class=" img-fluid" alt="">
                        </div>
                    </div>
                    <div>
                        <div class="logo-img">
                            <img src="assets/images/logo/7.png" class=" img-fluid" alt="">
                        </div>
                        <div class="logo-img">
                            <img src="assets/images/logo/8.png" class=" img-fluid" alt="">
                        </div>
                    </div>
                    <div>
                        <div class="logo-img">
                            <img src="assets/images/logo/2.png" class=" img-fluid" alt="">
                        </div>
                        <div class="logo-img">
                            <img src="assets/images/logo/3.png" class=" img-fluid" alt="">
                        </div>
                    </div>
                    <div>
                        <div class="logo-img">
                            <img src="assets/images/logo/2.png" class=" img-fluid" alt="">
                        </div>
                        <div class="logo-img">
                            <img src="assets/images/logo/3.png" class=" img-fluid" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 offset-xl-1">
                <div class="app-section">
                    <div class="img-block">
                        <img src="assets/images/app/3.jpg" class=" img-fluid" alt="">
                    </div>
                    <div class="app-content">
                        <div>
                            <h5>download the big market app</h5>
                            <div class="app-buttons">
                                <a href="product-details"><img src="assets/images/app/app-storw.png" class=" img-fluid" alt=""></a>
                                <a href="product-details"><img src="assets/images/app/play-store.png" class=" img-fluid" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!-- section end -->


<!--footer start -->
<?php include("include/footer.php");?>
<!-- footer end -->

<?php include("include/modals.php");?>
<?php include("include/script.php");?>

<!-- <script>
    $(window).on('load', function() {
        $('#exampleModal').modal('show');
    });

    function openSearch() {
        document.getElementById("search-overlay").style.display = "block";
    }

    function closeSearch() {
        document.getElementById("search-overlay").style.display = "none";
    }
</script> -->


</body>

</html>


