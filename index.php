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

    .category-wrapper-container {
        display: flex; 
        flex-wrap: nowrap; 
        gap: 27px; 
        overflow-x: auto; 
        padding-bottom: 10px; 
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
        min-width: 150px; 
    }

    /* .category-wrapper:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-5px);
    }
    */
    /* Category Image */
    .cat-img {
        max-width: 80px; 
        height: auto;
        margin-bottom: 10px;
    }

    /* Category Title */
    .category-title h5 {
        font-size: 14px;
        color: #333;
        font-weight: bold;
        margin: 0;
        margin-top: -15px;
    }

    .category-title a {
        text-decoration: none;
        color: inherit;
    }

    @media (max-width: 768px) {
        .category-wrapper-container {
            overflow-x: scroll; 
            -webkit-overflow-scrolling: touch; 
        }
        

        .category-wrapper {
            min-width: 115px; 
        }

        .cat-img {
            max-width: 80px; 
        }

        .category-title h5 {
            font-size: 12px; 
        }
    }

   @media (max-width: 480px) {
    .category-wrapper-container {
        padding-left: 5px;
        padding-right: 5px;
        gap: 4px; 
    }

    .category-wrapper {
        padding: 8px; 
    }

    .cat-img {
        max-width: 80px; 
    }

    .category-title h5 {
        font-size: 12px; 
    }
    }

    @media (min-width: 1024px) {
    .category-card {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    }

    @media (min-width: 1450px) {
        .category-wrapper-container {
            gap: 40px; 
        }

        .category-wrapper {
            min-width: 200px; 
        }

        .cat-img {
            max-width: 100px; 
        }

        .category-title h5 {
            font-size: 16px; 
        }

        .category-card {
            padding: 30px; 
        }
    }

    @media (max-width: 1023px) {
    .category-card {
        background-color: #fff;
        border-radius: 4px; /* Smaller border radius for mobile */
        box-shadow: none; /* Remove shadow for mobile devices */
        padding: 15px; /* Adjust padding for mobile */
    }
    }
  
</style>
<section class="section-b-space veg-hero-layout">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="hero-content-box text-center">
                    <!-- Theme Badge -->
                    <!-- <span class="veg-badge">100% Organic & Farm Fresh</span> -->
                    
                    <h1 class="hero-title">Freshness Delivered <br><span>To Your Doorstep</span></h1>
                    <!-- <p class="hero-subtitle">Hand-picked vegetables and seasonal fruits sourced directly from local farmers. No middleman, just nature's best.</p> -->

                    <!-- Search Bar Section -->
                    <div class="hero-search-container">
                       <form action="shop" method="GET" class="hero-search-form" autocomplete="off">
                            <i class="fa fa-map-marker-alt location-icon"></i>
                            
                            <div class="search-input-wrapper" style="position: relative; flex-grow: 1;">
                                <input type="text" id="search-input" name="q" placeholder="Search fresh carrots..." aria-label="Search">
                                <div id="suggestions-box" class="suggestions-dropdown"></div>
                            </div>
                           

                            <button type="submit" class="search-btn">
                                <i class="fa fa-search"></i> <span>Find Food</span>
                            </button>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="hero-btn-group">
                        <a href="shop" class="btn veg-btn-primary">Buy Crops</a>
                        <a href="seller-page" class="btn veg-btn-secondary">Join as Farmer</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- category section start -->
<section class="category-section">
    <div class="container-fluid">
        <!-- Single Card for Multiple Categories -->
        <div class="category-card">
            <div class="category-wrapper-container">
                <!-- Category 1 -->
                <?php 
                //$products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $categories = $crud->Read('categories', "1 limit 8");
                if ($categories) {
                    foreach ($categories as $readKey) {
                        $cat_id = $readKey['cat_id']; 
                        $cat_name = $readKey['cat_name']; 
                        //$product_price = $readKey['new_price']; 
                        $cat_img = $readKey['cat_image']; 
                        $c_id = base64_encode($cat_id);
                ?>
                <div class="category-wrapper">
                    <div class="img-block">
                        <a href="all-products?catId=<?php echo $c_id;?>">
                            <img src="admin/<?php echo $cat_img ;?>" alt="Vegetables" class="cat-img">
                        </a>
                    </div>
                    <div class="category-title">
                        <a href="all-products?catId=<?php echo $c_id;?>"><h5><?php echo $cat_name;?></h5></a>
                    </div>
                </div>

                <!-- Category 2 -->
                <?php }}?>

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
<!-- category section start -->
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
/*font-size: 16px;*/

}

.qty-box button {
background-color: #ddd;
border: none;
padding: 7px 12px;
cursor: pointer;
/*font-size: 16px;*/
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
               <a href="#">
                  <h6><?php echo $product_name;?></h6>
               </a>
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
                        <button class="add-to-cart-btn addCartBtn"data-id="<?php echo $product_id; ?>"
                         data-qty-input="quantity-<?php echo $product_id; ?>" title="Buy Now">ADD&nbsp;<i class="ti-shopping-cart"></i></button>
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




<!-- category section end -->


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
                        $cat_ID = $readKey['cat_ID']; 
                        $banner_name = $readKey['name']; 
                        // $product_price = $readKey['new_price']; 
                        $banner_img = $readKey['image']; 
                        $cat_Id = base64_encode($cat_ID);
                ?>
            <div class="col-md-6">
                <a href="all-products?catId=<?php echo $cat_Id;?>">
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
<!-- Product slider section start -->
<section class="slider-section slider-layout-4 section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-6 pe-0 ratio_square line-abjust">
                <div class="tab-head">
                    <h2 class="title">Last Change to Buy</h2>
                </div>
                <div class="veg-2">

                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'vegetables') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                    <?php }}}?>
                        
                    </div>
                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'bakery') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                        <?php }}}?>
                    </div>
                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'gardening') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                        <?php }}}?>
                    </div>
                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'seeds') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                    <?php }}}?>
                        
                    </div>
                </div>
            </div>
             <?php 
                // $products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $verticalBanner = $crud->Read('vertical_banner', "1");
                if ($verticalBanner) {
                   
                        // $banner_id = $verticalBanner[0]['id']; 
                        $cat_ID = $readKey['cat_ID']; 
                        $banner_name = $verticalBanner[0]['name']; 
                        // $product_price = $readKey['new_price']; 
                        $banner_img = $verticalBanner[0]['image']; 
                        $cat_Id = base64_encode($cat_ID);
                ?>
            <div class="col-xl-2 side-banner side-banner3 pe-0 d-none d-xl-block">
                <a href="all-products?catId=<?php echo $cat_Id;?>"><img src="admin/<?php echo $banner_img;?>" alt="" class="img-fluid" style="border-radius: 8px;box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);"></a>
            </div>
        <?php }?>
            <div class="col-xl-6 col-lg-6 ps-0 ratio_square same-slider">
                <div class="tab-head">
                    <h2 class="title">Fresh Vegetables</h2>
                </div>
                <div class="veg-3">
                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'plants') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                    <?php }}}?>
                        
                    </div>
                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'plants') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                    <?php }}}?>
                        
                    </div>
                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'plants') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                    <?php }}}?>
                        
                    </div>
                    <div>
                        <?php 
                            // Fetch all categories (no WHERE clause)
                            $categories = $crud->Read('categories', "1"); 

                            if ($categories) {
                                // Find the category for 'vegetables'
                                foreach ($categories as $category) {
                                    if ($category['cat_name'] == 'plants') {
                                        $cat_id = $category['cat_id']; 
                                        break; // Stop once the 'vegetables' category is found
                                    }
                                }

                                // Fetch all products (no WHERE clause)
                                $products = $crud->Read('product_details', "`categoryId` = '$cat_id' limit 2");

                                if ($products) {
                                    // Display products under 'vegetables' category
                                    foreach ($products as $product) {
                                        $product_id = $product['product_id'];
                                        $p_id = base64_encode($product_id);
                                        $product_name = $product['product_name'];
                                        $product_price = $product['new_price'];
                                        $product_img = $product['img1']; // Assuming img1 is the product image column
                        ?>
                        <div class="product-box product-select-box">
                            <div class="img-block">
                                <a href="product-details?productId=<?php echo $p_id;?>"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                             
                                  <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                     <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                  <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                               </div>
                            </div>
                            <div class="product-info">
                                <a href="product-details"><h6><?php echo $product_name;?></h6></a>
                                <h5>Rs.963.00/kg <del>₹1000.00</del><h5>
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
                                     <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                  </div>
                                  <div class="addtocart_btn">
                                       <button class="addCartBtn" 
                                               data-id="<?php echo $product_id; ?>"
                                               data-qty-input="quantity-<?php echo $product_id; ?>">
                                           add <i class="ti-shopping-cart"></i>
                                       </button>
                                    </div>
                               </div>
                            </div>
                        </div>
                    <?php }}}?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product slider section end -->
<!-- Category banner section start -->
<section class="ratio2_1">
    <div class="container">
        <div class="row partition-3">
            <?php 
                // $products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $banner2 = $crud->Read('add_three_banners', "1");
                if ($products) {
                    foreach ($banner2 as $readKey) {
                        // $banner_id = $readKey['id']; 
                        $cat_ID = $readKey['cat_ID']; 
                        $banner_name = $readKey['name']; 
                        // $product_price = $readKey['new_price']; 
                        $banner_img = $readKey['image']; 
                        $cat_Id = base64_encode($cat_ID);
                ?>
            <div class="col-md-4">
                <a href="all-products?catId=<?php echo $cat_Id;?>">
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
<!-- tab section start -->
<style>
/* Default styles */

.product-box {
    position: relative;
    transition: all 0.3s ease;
}

.product-box .img-block img {
    transition: transform 0.3s ease;
}

.product-box:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); 
    transform: scale(1.05); 
}

/* Image zoom effect */
.product-box:hover .img-block img {
    transform: scale(1.1); 
}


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

<section class="tab-layout1 section-b-space" style="margin-top: 20px">
    <div class="theme-tab">
        <ul class="tabs border-top-0">
            <li class="current">
                <a href="tab-1">All-Products</a>
            </li>
            <li class="">
                <a href="tab-2"><i class="fa fa-rupee"></i> High-Low</a>
            </li>
            <li class="">
                <a href="tab-3"><i class="fa fa-rupee"></i> Low-High</a>
            </li>
            <!-- <li class="">
                <a href="tab-4">New-Products</a>
            </li> -->
           <!--  <li class="">
                <a href="tab-4">most popular</a>
            </li>
            <li class="">
                <a href="tab-5">popular</a>
            </li> -->
        </ul>
        <div class="tab-content-cls ratio_square">
            <!-- Tab-1 content: All Products -->
            <div id="tab-1" class="tab-content active default">
                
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
                        <!-- Products will be displayed here -->
                        <?php 
                            // Fetch products ordered by new_price in descending order and limit to 12
                            $products = $crud->Read('product_details', "1 LIMIT 6");

                            if ($products) {
                                foreach ($products as $readKey) {
                                    $product_id = $readKey['product_id']; 
                                    $product_name = $readKey['product_name']; 
                                    $product_img = $readKey['img1']; 
                                    $new_price = $readKey['new_price'];  // Assuming new_price is the field for the price
                                    $old_price = $readKey['old_price'];  // Assuming old_price is the field for the original price
                                    $p_id = base64_encode($product_id);
                            ?>  

                                <div class="col-lg-2 col-sm-4 col-6 p-0">
                                     <div class="product-box product-select-box">
                                        <div class="img-block">
                                           <a href="product-details?productId=<?php echo $p_id; ?>"><img src="admin/<?php echo $product_img; ?>" class="img-fluid bg-img" alt="<?php echo $product_name; ?>"></a>
                                           <div class="cart-details">
                                              <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                                 <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                              <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                                           </div>
                                        </div>
                                        <div class="product-info">
                                            <!-- Display actual product name -->
                                            <a href="product-details?productId=<?php echo $p_id; ?>"><h6><?php echo $product_name; ?></h6></a>
                                            <!-- Display new price and old price -->
                                            <h5>Rs. <?php echo number_format($new_price, 2); ?> <del>₹<?php echo number_format($old_price, 2); ?></del></h5>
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
                                                 <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                              </div>
                                              <div class="addtocart_btn">
                                                   <button class="addCartBtn" 
                                                           data-id="<?php echo $product_id; ?>"
                                                           data-qty-input="quantity-<?php echo $product_id; ?>">
                                                       add <i class="ti-shopping-cart"></i>
                                                   </button>
                                                </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>


                                
                            <?php 
                                }
                            }
                            ?>
                    </div>
                    <!-- Load More Section -->
                    <div class="load-more-sec"><a href="javascript:void(0)" class="loadMore">Load More</a></div>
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
                        <?php 
                            // Fetch products ordered by new_price in descending order and limit to 12
                            $products = $crud->Read('product_details', "1 ORDER BY `new_price` DESC LIMIT 12");

                            if ($products) {
                                foreach ($products as $readKey) {
                                    $product_id = $readKey['product_id']; 
                                    $product_name = $readKey['product_name']; 
                                    $product_img = $readKey['img1']; 
                                    $new_price = $readKey['new_price'];  // Assuming new_price is the field for the price
                                    $old_price = $readKey['old_price'];  // Assuming old_price is the field for the original price
                                    $p_id = base64_encode($product_id);
                            ?>


                                <div class="col-lg-2 col-sm-4 col-6 p-0">
                                     <div class="product-box product-select-box">
                                        <div class="img-block">
                                           
                                           <a href="product-details?productId=<?php echo $p_id; ?>"><img src="admin/<?php echo $product_img; ?>" class="img-fluid bg-img" alt="<?php echo $product_name; ?>"></a>
                                           <div class="cart-details">
                                              <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                                 <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                              <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                                           </div>
                                        </div>
                                        <div class="product-info">
                                            <!-- Display actual product name -->
                                            <a href="product-details?productId=<?php echo $p_id; ?>"><h6><?php echo $product_name; ?></h6></a>
                                            <!-- Display new price and old price -->
                                            <h5>Rs. <?php echo number_format($new_price); ?> <del>₹<?php echo number_format($old_price); ?></del></h5>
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
                                                 <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                              </div>
                                              <div class="addtocart_btn">
                                                   <button class="addCartBtn" 
                                                           data-id="<?php echo $product_id; ?>"
                                                           data-qty-input="quantity-<?php echo $product_id; ?>">
                                                       add <i class="ti-shopping-cart"></i>
                                                   </button>
                                                </div>
                                           </div>
                                        </div>
                                     </div>
                                  </div>


                                
                            <?php 
                                }
                            }
                            ?>

                        
                    </div>
                    <!-- <div class="load-more-sec"><a href="javascript:void(0)" class="loadMore">View All Products</a></div> -->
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
                        <?php 
                            // Fetch products ordered by new_price in descending order and limit to 12
                            $products = $crud->Read('product_details', "1 ORDER BY `new_price` ASC LIMIT 12");

                            if ($products) {
                                foreach ($products as $readKey) {
                                    $product_id = $readKey['product_id']; 
                                    $product_name = $readKey['product_name']; 
                                    $product_img = $readKey['img1']; 
                                    $new_price = $readKey['new_price'];  // Assuming new_price is the field for the price
                                    $old_price = $readKey['old_price'];  // Assuming old_price is the field for the original price
                                    $p_id = base64_encode($product_id);
                            ?>
                                <div class="col-lg-2 col-sm-4 col-6 p-0">
                                     <div class="product-box product-select-box">
                                        <div class="img-block">
                                           <a href="product-details?productId=<?php echo $p_id; ?>"><img src="admin/<?php echo $product_img; ?>" class="img-fluid bg-img" alt="<?php echo $product_name; ?>"></a>
                                           <div class="cart-details">
                                              <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                                 <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view" title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                              <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                                           </div>
                                        </div>
                                        <div class="product-info">
                                            <!-- Display actual product name -->
                                            <a href="product-details?productId=<?php echo $p_id; ?>"><h6><?php echo $product_name; ?></h6></a>
                                            <!-- Display new price and old price -->
                                            <h5>Rs. <?php echo number_format($new_price, 2); ?> <del>₹<?php echo number_format($old_price, 2); ?></del></h5>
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
                                                 <input type="number" name="quantity" class="input-number" value="1" min="1" id="quantity-<?php echo $product_id; ?>">
                                              </div>
                                                <div class="addtocart_btn">
                                                   <button class="addCartBtn" 
                                                           data-id="<?php echo $product_id; ?>"
                                                           data-qty-input="quantity-<?php echo $product_id; ?>">
                                                       add <i class="ti-shopping-cart"></i>
                                                   </button>
                                                </div>
                                           </div>
                                        </div>
                                     </div>
                                </div>
                            <?php 
                                }
                            }
                            ?>
                        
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
                        <?php 
                            // Fetch products ordered by new_price in descending order and limit to 12
                            $products = $crud->Read('product_details', "1 ORDER BY `product_id` DESC LIMIT 12");

                            if ($products) {
                                foreach ($products as $readKey) {
                                    $product_id = $readKey['product_id']; 
                                    $product_name = $readKey['product_name']; 
                                    $product_img = $readKey['img1']; 
                                    $new_price = $readKey['new_price'];  // Assuming new_price is the field for the price
                                    $old_price = $readKey['old_price'];  // Assuming old_price is the field for the original price
                                    $p_id = base64_encode($product_id);
                            ?>
                                <div class="col-lg-2 col-sm-4 col-6 p-0">
                                    <div class="product-box product-select-box">
                                        <div class="img-block">
                                            <!-- Display actual image for each product -->
                                            <a href="product-details?productId=<?php echo $p_id; ?>"><img src="admin/<?php echo $product_img; ?>" class="img-fluid bg-img" alt="<?php echo $product_name; ?>"></a>
                                            <div class="cart-details">
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <!-- Display actual product name -->
                                            <a href="product-details?productId=<?php echo $p_id; ?>"><h6><?php echo $product_name; ?></h6></a>
                                            <!-- Display new price and old price -->
                                            <h5>Rs. <?php echo number_format($new_price, 2); ?> <del>₹<?php echo number_format($old_price, 2); ?></del></h5>
                                        </div>
                                        <div class="qty-add-box">
                                            <div class="qty-box">
                                                <label>qty:</label>
                                                <div class="input-group">
                                                    <input type="number" name="quantity" class="form-control input-number" value="0">
                                                </div>
                                                <div class="addtocart_btn">
                                                   <button class="addCartBtn" 
                                                           data-id="<?php echo $product_id; ?>"
                                                           data-qty-input="quantity-<?php echo $product_id; ?>">
                                                       add <i class="ti-shopping-cart"></i>
                                                   </button>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                }
                            }
                            ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- View Layout Options -->




<!-- tab section start -->









<!-- blog section start -->
<!-- <section class="blog-section grey-bg section-b-space ratio3_2">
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
</section> -->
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SEARCH PRODUCTS -->
<script type="text/javascript">
        const searchInput = document.getElementById('search-input');
            const suggestionsBox = document.getElementById('suggestions-box');
            // 1. Select your search button
            const searchBtn = document.querySelector('.search-btn'); 
            let debounceTimer;

            searchInput.addEventListener('input', function() {
                const query = this.value.trim();

                clearTimeout(debounceTimer);

                if (query.length === 0) {
                    suggestionsBox.style.opacity = '0';
                    setTimeout(() => { suggestionsBox.style.display = 'none'; }, 200);
                    
                    // 2. Re-enable button if input is cleared
                    searchBtn.disabled = false;
                    searchBtn.style.opacity = '1';
                    searchBtn.style.cursor = 'pointer';
                    return;
                }

                debounceTimer = setTimeout(async () => {
                    try {
                        const response = await fetch(`xhr/live-search?term=${encodeURIComponent(query)}`);
                        const data = await response.json();

                        suggestionsBox.innerHTML = '';
                        suggestionsBox.style.display = 'block';
                        setTimeout(() => { suggestionsBox.style.opacity = '1'; }, 10);

                        if (data.length > 0) {
                            // 3. ENABLE button if items are found
                            searchBtn.disabled = false;
                            searchBtn.style.opacity = '1';
                            searchBtn.style.cursor = 'pointer';

                            data.forEach(productName => {
                                const div = document.createElement('div');
                                div.classList.add('suggestion-item');
                                const regex = new RegExp(`(${query})`, 'gi');
                                const highlightedName = productName.replace(regex, '<strong>$1</strong>');
                                
                                div.innerHTML = `<i class="fa fa-search"></i> <span>${highlightedName}</span>`;
                                
                                div.onclick = () => {
                                    searchInput.value = productName;
                                    suggestionsBox.style.display = 'none';
                                    
                                    // This ensures the redirect includes the query: shop.php?q=ProductName
                                    const form = searchInput.closest('form');
                                    form.action = "shop"; 
                                    form.submit();
                                };
                                suggestionsBox.appendChild(div);
                            });
                        } else {
                            // 4. DISABLE button if no matches found
                            searchBtn.disabled = true;
                            searchBtn.style.opacity = '0.5'; // Visual feedback
                            searchBtn.style.cursor = 'not-allowed';

                            suggestionsBox.innerHTML = `
                                <div class="no-result-item">
                                    <i class="fa fa-info-circle"></i> No result found for "${query}"
                                </div>`;
                        }
                    } catch (error) {
                        console.error("Search Error:", error);
                    }
                }, 300); 
        });
</script>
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
</script>


<script>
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
<script type="text/javascript">
    var currentPage = 1;  // Starting page
        $(".col-grid-box").slice(0, 6).show(); // Initial products displayed

        // When "Load More" is clicked
        $(".loadMore").on('click', function (e) {
            e.preventDefault();
            currentPage++;  // Increment page number
            $.ajax({
                url: 'xhr/fetch-more-products',  // Ensure correct URL
                type: 'GET',
                data: { page: currentPage },  // Send current page number
                success: function(response) {
                    if (response.trim() != '' && response.trim() !== 'no_more_products') {
                        // Append new products
                        $(".row.border-row1.m-0").append(response);
                    } else {
                        // No more products to load
                        $(".load-more-sec").text('No more Products');
                        // $(".loadMore").hide(); 
                    }
                },
                error: function() {
                    console.log("Error occurred during AJAX request");
                    $(".load-more-sec").text('No more Products');
                    // $(".loadMore").hide();  
                }
            });
        });

        // Layout view changes for product grid
        $('.list-layout-view').on('click', function(e) {
            $(".product-wrapper-grid").css("opacity", "0.2");
            $('.shop-cart-ajax-loader').css("display", "block");
            $('.product-wrapper-grid').addClass("list-view");
            $(".product-wrapper-grid").children().children().removeClass();
            $(".product-wrapper-grid").children().children().addClass("col-lg-12");
            setTimeout(function(){
                $(".product-wrapper-grid").css("opacity", "1");
                $('.shop-cart-ajax-loader').css("display", "none");
            }, 500);
        });

        $('.grid-layout-view').on('click', function(e) {
            $('.product-wrapper-grid').removeClass("list-view");
            $(".product-wrapper-grid").children().children().removeClass();
            $(".product-wrapper-grid").children().children().addClass("col-lg-3");
        });

        // Different product layout views
        $('.product-2-layout-view').on('click', function(e) {
            if($('.product-wrapper-grid').hasClass("list-view")) {} 
            else {
                $(".product-wrapper-grid").children().children().removeClass();
                $(".product-wrapper-grid").children().children().addClass("col-lg-6");
            }
        });

        $('.product-3-layout-view').on('click', function(e) {
            if($('.product-wrapper-grid').hasClass("list-view")) {}
            else {
                $(".product-wrapper-grid").children().children().removeClass();
                $(".product-wrapper-grid").children().children().addClass("col-lg-4");
            }
        });

        $('.product-4-layout-view').on('click', function(e) {
            if($('.product-wrapper-grid').hasClass("list-view")) {}
            else {
                $(".product-wrapper-grid").children().children().removeClass();
                $(".product-wrapper-grid").children().children().addClass("col-lg-3");
            }
        });

        $('.product-6-layout-view').on('click', function(e) {
            if($('.product-wrapper-grid').hasClass("list-view")) {}
            else {
                $(".product-wrapper-grid").children().children().removeClass();
                $(".product-wrapper-grid").children().children().addClass("col-lg-2");
            }
        });
        $(document).on("click", ".addCartBtn", function (e) {
    e.preventDefault();

    let productId = $(this).data("id");
    let qtyInputId = $(this).data("qty-input");
    let quantity = $("#" + qtyInputId).val();

    // Validate Quantity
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
        type: "POST",
        url: "xhr/redirect",
        data: {
            action: "add_cart",
            product_id: productId,
            quantity: quantity
        },
        success: function (response) {
            let data = JSON.parse(response);

            // 🔴 NOT LOGGED IN
            if (data.status === "not_logged_in") {
                Swal.fire({
                    icon: "info",
                    title: "Login Required",
                    text: data.message,
                    confirmButtonText: "Login"
                }).then(() => {
                    window.location.href = data.redirect;
                });
                return;
            }

            // 🟢 SUCCESS MESSAGE
            if (data.message) {
                Swal.fire({
                    icon: "success",
                    title: "Added to Cart!",
                    text: data.message,
                    confirmButtonText: "OK"
                }).then(() => {
                    window.location.href = "cart";
                });
                return;
            }

            // 🔴 ERROR MESSAGE
            if (data.error) {
                Swal.fire({
                    icon: "error",
                    title: "Error!",
                    text: data.error,
                });
            }
        },
        error: function () {
            Swal.fire({
                icon: "error",
                title: "Server Error",
                text: "Something went wrong. Please try again.",
            });
        }
    });
});

 
</script>

</body>

</html>


