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
        
        padding: 20px;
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
            min-width: 150px; /* Adjust the minimum width of category items */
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
        <div class="slide-1 home-slider home-70">
            <div>
                <div class="home p-left">
                    <img src="assets/images/home-banner/20.jpg" class="bg-img " alt="">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="slider-contain">
                                    <div>
                                        <h5>all products</h5>
                                        <h1>buy grocery</h1>
                                        <h4>valid till 25 august</h4>
                                        <a href="#" class="btn btn-solid">shop now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="home text-start p-left">
                    <img src="assets/images/home-banner/19.jpg" class="bg-img " alt="">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="slider-contain">
                                    <div>
                                        <h5>all products</h5>
                                        <h1>buy grocery</h1>
                                        <h4>valid till 25 august</h4>
                                        <a href="#" class="btn btn-solid">shop now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
</section>
<!-- category section end -->


<!-- collection banner start -->
<section class="ratio2_1 section-b-space">
    <div class="container">
        <div class="row partition-3">
            <div class="col-md-6">
                <a href="product-details">
                    <div class="collection-banner border-0 p-center text-center">
                        <div class="img-part">
                            <img src="assets/images/grocery/banner/4.jpg" class=" img-fluid  bg-img" alt="">
                        </div>
                        <div class="contain-banner">
                            <div>
                                <div class="banner-deal">
                                    <h6>free shipping</h6>
                                </div>
                                <h3>Vegetables</h3>
                                <h6>shop now</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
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
            </div>
        </div>
    </div>
</section>
<!-- collection banner end -->


<!-- tab section start -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>Rs.963.00/kg</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="product-details"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <!-- <div class="select-dropdown">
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
                                </div> -->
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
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
            <div class="col-md-4">
                <a href="product-details">
                    <div class="collection-banner p-right text-center">
                        <div class="img-part">
                            <img src="assets/images/grocery/banner/1.jpg" class=" img-fluid bg-img" alt="">
                        </div>
                        <div class="contain-banner banner-3">
                            <div>
                                <div class="banner-deal">
                                    <h6>save 10% off</h6>
                                </div>
                                <h3>leather bag</h3>
                                <h6>shop now</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="product-details">
                    <div class="collection-banner p-left">
                        <div class="img-part">
                            <img src="assets/images/grocery/banner/2.jpg" class=" img-fluid bg-img" alt="">
                        </div>
                        <div class="contain-banner banner-3">
                            <div>
                                <div class="banner-deal">
                                    <h6>-50% off</h6>
                                </div>
                                <h3>sports shoes</h3>
                                <h6>shop now</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="product-details">
                    <div class="collection-banner p-right text-center">
                        <div class="img-part">
                            <img src="assets/images/grocery/banner/3.jpg" class=" img-fluid bg-img" alt="">
                        </div>
                        <div class="contain-banner banner-3">
                            <div>
                                <div class="banner-deal">
                                    <h6>free shipping</h6>
                                </div>
                                <h3>mac book</h3>
                                <h6>shop now</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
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
            <div class="col-xl-2 side-banner side-banner3 pe-0 d-none d-xl-block">
                <a href="product-details"><img src="assets/images/grocery/banner/24.png" alt="" class="img-fluid" style="border-radius: 8px;box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);"></a>
            </div>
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
            <div class="col-lg-9">
                <h2 class="title">blogs</h2>
                <div class="slide-3">
                    <div>
                        <a href="product-details">
                            <div class="blog-image">
                                <img src="assets/images/grocery/blog/2.jpg" class=" img-fluid bg-img" alt="">
                            </div>
                            <div class="blog-info">
                                <div>
                                    <h5>25 july 2018</h5>
                                    <p>Sometimes on purpose ected humour. dummy text.</p>
                                    <h6>by: admin, 0 comment</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div>
                        <a href="product-details">
                            <div class="blog-image">
                                <img src="assets/images/grocery/blog/1.jpg" class=" img-fluid bg-img" alt="">
                            </div>
                            <div class="blog-info">
                                <div>
                                    <h5>25 july 2018</h5>
                                    <p>Sometimes on purpose ected humour. dummy text.</p>
                                    <h6>by: admin, 0 comment</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div>
                        <a href="product-details">
                            <div class="blog-image">
                                <img src="assets/images/grocery/blog/2.jpg" class=" img-fluid bg-img" alt="">
                            </div>
                            <div class="blog-info">
                                <div>
                                    <h5>25 july 2018</h5>
                                    <p>Sometimes on purpose ected humour. dummy text.</p>
                                    <h6>by: admin, 0 comment</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div>
                        <a href="product-details">
                            <div class="blog-image">
                                <img src="assets/images/grocery/blog/3.jpg" class=" img-fluid bg-img" alt="">
                            </div>
                            <div class="blog-info">
                                <div>
                                    <h5>25 july 2018</h5>
                                    <p>Sometimes on purpose ected humour. dummy text.</p>
                                    <h6>by: admin, 0 comment</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div>
                        <a href="product-details">
                            <div class="blog-image">
                                <img src="assets/images/grocery/blog/4.jpg" class=" img-fluid bg-img" alt="">
                            </div>
                            <div class="blog-info">
                                <div>
                                    <h5>25 july 2018</h5>
                                    <p>Sometimes on purpose ected humour. dummy text.</p>
                                    <h6>by: admin, 0 comment</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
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


<!--modal popup start-->
<div class="modal fade bd-example-modal-lg theme-modal newsletter-popup" id="exampleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-12">
                            <div class="modal-bg">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="offer-content">
                                    <h2>good thing</h2>
                                    <h4>come to those who sign up for our newsleeter</h4>
                                    <form action="https://pixelstrap.us19.list-manage.com/subscribe/post?u=5a128856334b598b395f1fc9b&amp;id=082f74cbda" class="auth-form needs-validation" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" target="_blank">
                                        <div class="form-group mx-sm-3">
                                            <input type="text" class="form-control" name="EMAIL" id="mce-EMAIL" placeholder="Enter your email" required="required">
                                            <button type="submit" class="btn btn-solid" id="mc-submit">subscribe</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--modal popup end-->


<!-- Add to cart bar -->
<div id="cart_side" class="add_to_cart right">
    <a href="javascript:void(0)" class="overlay" onclick="closeCart()"></a>
    <div class="cart-inner">
        <div class="cart_top">
            <h3>my cart</h3>
            <div class="close-cart">
                <a href="javascript:void(0)" onclick="closeCart()">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="cart_media">
            <ul class="cart_product">
                <li>
                    <div class="media">
                        <a href="product-details">
                            <img alt="" class="me-3" src="assets/images/cosmetic/1.jpg">
                        </a>
                        <div class="media-body">
                            <a href="product-details">
                                <h4>item name</h4>
                            </a>
                            <h4>
                                <span>1 x $ 299.00</span>
                            </h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="product-details">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="product-details">
                            <img alt="" class="me-3" src="assets/images/cosmetic/2.jpg">
                        </a>
                        <div class="media-body">
                            <a href="product-details">
                                <h4>item name</h4>
                            </a>
                            <h4>
                                <span>1 x $ 299.00</span>
                            </h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="product-details">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="product-details"><img alt="" class="me-3" src="assets/images/cosmetic/3.jpg"></a>
                        <div class="media-body">
                            <a href="product-details"><h4>item name</h4></a>
                            <h4><span>1 x $ 299.00</span></h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="product-details">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
            </ul>
            <ul class="cart_total">
                <li>
                    <div class="total">
                        <h5>subtotal : <span>$299.00</span></h5>
                    </div>
                </li>
                <li>
                    <div class="buttons">
                        <a href="cart.html" class="btn btn-solid btn-block btn-solid-sm view-cart">view cart</a>
                        <a href="#" class="btn btn-solid btn-solid-sm btn-block checkout">checkout</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- Add to cart bar end-->


<!-- Add to wishlist bar -->
<div id="wishlist_side" class="add_to_cart right">
    <a href="javascript:void(0)" class="overlay" onclick="closeWishlist()"></a>
    <div class="cart-inner">
        <div class="cart_top">
            <h3>my wishlist</h3>
            <div class="close-cart">
                <a href="javascript:void(0)" onclick="closeWishlist()">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="cart_media">
            <ul class="cart_product">
                <li>
                    <div class="media">
                        <a href="product-details">
                            <img alt="" class="me-3" src="assets/images/cosmetic/1.jpg">
                        </a>
                        <div class="media-body">
                            <a href="product-details">
                                <h4>item name</h4>
                            </a>
                            <h4>
                                <span>sm</span>
                                <span>, blue</span>
                            </h4>
                            <h4>
                                <span>$ 299.00</span>
                            </h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="product-details">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="product-details">
                            <img alt="" class="me-3" src="assets/images/cosmetic/2.jpg">
                        </a>
                        <div class="media-body">
                            <a href="product-details">
                                <h4>item name</h4>
                            </a>
                            <h4>
                                <span>sm</span>
                                <span>, blue</span>
                            </h4>
                            <h4>
                                <span>$ 299.00</span>
                            </h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="product-details">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="product-details"><img alt="" class="me-3" src="assets/images/cosmetic/3.jpg"></a>
                        <div class="media-body">
                            <a href="product-details"><h4>item name</h4></a>
                            <h4>
                                <span>sm</span>
                                <span>, blue</span>
                            </h4>
                            <h4><span>$ 299.00</span></h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="product-details">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
            </ul>
            <ul class="cart_total">
                <li>
                    <div class="total">
                        <h5>subtotal : <span>$299.00</span></h5>
                    </div>
                </li>
                <li>
                    <div class="buttons">
                        <a href="wishlist.html" class="btn btn-solid btn-block btn-solid-sm view-cart">view wislist</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- Add to wishlist bar end-->


<!-- My account bar -->
<div id="myAccount" class="add_to_cart right">
    <a href="javascript:void(0)" class="overlay" onclick="closeAccount()"></a>
    <div class="cart-inner">
        <div class="cart_top">
            <h3>my account</h3>
            <div class="close-cart">
                <a href="javascript:void(0)" onclick="closeAccount()">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <form class="theme-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" class="form-control" id="email" placeholder="Email" required="">
            </div>
            <div class="form-group">
                <label for="review">Password</label>
                <input type="password" class="form-control" id="review" placeholder="Enter your password" required="">
            </div>
            <a href="#" class="btn btn-solid btn-solid-sm btn-block ">Login</a>
            <h5 class="forget-class"><a href="forget_pwd.html" class="d-block">forget password?</a></h5>
            <h5 class="forget-class"><a href="register.html" class="d-block">new to store? Signup now</a></h5>
        </form>
    </div>
</div>
<!-- Add to wishlist bar end-->


<!-- Add to cart modal popup start-->
<div class="modal fade bd-example-modal-lg theme-modal cart-modal" id="addtocart" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body modal1">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-12">
                            <div class="modal-bg addtocart">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <div class="media">
                                    <a href="product-details">
                                        <img class="img-fluid  pro-img" src="assets/images/cosmetic/4.jpg" alt="">
                                    </a>
                                    <div class="media-body align-self-center text-center">
                                        <a href="product-details">
                                            <h6>
                                                <i class="fa fa-check"></i>Item
                                                <span>men full sleeves</span>
                                                <span> successfully added to your Cart -</span>
                                                <span>blue,</span>
                                                <span>XS</span>
                                            </h6>
                                        </a>
                                        <div class="buttons">
                                            <a href="cart.html" class="view-cart btn btn-solid">Your cart</a>
                                            <a href="checkout.html" class="checkout btn btn-solid">Check out</a>
                                            <a href="#" data-bs-dismiss="modal" class="continue btn btn-solid">Continue shopping</a>
                                        </div>

                                        <div class="upsell_payment">
                                            <img src="assets/images/payment_cart.png" class="img-fluid " alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="product-section">
                                    <div class="col-12 product-upsell text-center">
                                        <h4>Customers who bought this item also.</h4>
                                    </div>
                                    <div class="row" id="upsell_product">
                                        <div class="product-box col-sm-3 col-6">
                                            <div class="img-wrapper">
                                                <div class="front">
                                                    <a href="product-page.html">
                                                        <img src="assets/images/cosmetic/1.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="product-details"><span>cotton top</span></a></h6>
                                                    <h4><span>$25</span></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-box col-sm-3 col-6">
                                            <div class="img-wrapper">
                                                <div class="front">
                                                    <a href="product-page.html">
                                                        <img src="assets/images/cosmetic/6.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="product-details"><span>cotton top</span></a></h6>
                                                    <h4><span>$25</span></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-box col-sm-3 col-6">
                                            <div class="img-wrapper">
                                                <div class="front">
                                                    <a href="product-page.html">
                                                        <img src="assets/images/cosmetic/13.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="product-details"><span>cotton top</span></a></h6>
                                                    <h4><span>$25</span></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-box col-sm-3 col-6">
                                            <div class="img-wrapper">
                                                <div class="front">
                                                    <a href="product-page.html#">
                                                        <img src="assets/images/cosmetic/19.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="product-details"><span>cotton top</span></a></h6>
                                                    <h4><span>$25</span></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add to cart modal popup end-->


<!-- Quick-view modal popup start-->
<div class="modal fade bd-example-modal-lg theme-modal" id="quick-view" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content quick-view-modal">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="row">
                    <div class="col-lg-6 col-xs-12">
                        <div class="quick-view-img"><img src="assets/images/cosmetic/14.jpg" alt="" class="img-fluid "></div>
                    </div>
                    <div class="col-lg-6 rtl-text">
                        <div class="product-right">
                            <h2>Women Pink Shirt</h2>
                            <h3>$32.96</h3>
                            <div class="border-product">
                                <h6 class="product-title">product details:</h6>
                                <p>this brand is a t-shirt led value brand for men, women and kids. Our range consists of basic and updated basic knit apparel. We offer both singles and packs with the right blend of quality, style and value aimed to delight our customers.</p>
                            </div>
                            <div class="product-description border-product">
                                <h6 class="product-title">color:</h6>
                                <ul class="color-variant">
                                    <li class="light-purple active"></li>
                                    <li class="theme-blue"></li>
                                    <li class="theme-color"></li>
                                </ul>
                                <h6 class="product-title">size:</h6>
                                <div class="size-box">
                                    <ul class="size-box">
                                        <li class="active">xs</li>
                                        <li>s</li>
                                        <li>m</li>
                                        <li>l</li>
                                        <li>xl</li>
                                    </ul>
                                </div>
                                <h6 class="product-title">quantity:</h6>
                                <div class="qty-box">
                                    <div class="input-group"><span class="input-group-prepend"><button type="button" class="btn quantity-left-minus" data-type="minus" data-field=""><i class="ti-angle-left"></i></button> </span>
                                        <input type="text" name="quantity" class="form-control input-number" value="1"> <span class="input-group-prepend"><button type="button" class="btn quantity-right-plus" data-type="plus" data-field=""><i class="ti-angle-right"></i></button></span></div>
                                </div>
                            </div>
                            <div class="product-buttons">
                                <a href="cart.html" class="btn btn-solid bg-gradient">add to cart</a>
                                <a href="product-page.html" class="btn btn-solid bg-gradient">view detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Quick-view modal popup end-->


<!-- tap to top -->
<div class="tap-top">
    <div>
        <i class="fa fa-angle-double-up"></i>
    </div>
</div>
<!-- tap to top End -->


<!-- theme setting -->
<!-- <a href="javascript:void(0)" onclick="openSetting()">
    <div class="setting-sidebar" id="setting-icon">
        <div>
            <i class="fa fa-cog" aria-hidden="true"></i>
        </div>
    </div>
</a> -->
<div id="setting_box" class="setting-box">
    <a href="javascript:void(0)" class="overlay" onclick="closeSetting()"></a>
    <div class="setting_box_body">
        <div onclick="closeSetting()">
            <div class="sidebar-back text-start"><i class="fa fa-angle-left pe-2" aria-hidden="true"></i> Back</div>
        </div>
        <div class="setting-body">
            <div class="setting-title">
                <h4>layout</h4>
            </div>
            <div class="setting-contant">
                <div class="row demo-section">
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo1"></div>
                            <div class="demo-text">
                                <h4>Mega store 1</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('index.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo2"></div>
                            <div class="demo-text">
                                <h4>mega store 2</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-2.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo3"></div>
                            <div class="demo-text">
                                <h4>mega store 3</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-3.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo4"></div>
                            <div class="demo-text">
                                <h4>mega store 4</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-4.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo5"></div>
                            <div class="demo-text">
                                <h4>kids</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-5.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo6"></div>
                            <div class="demo-text">
                                <h4>furniture</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-6.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo7"></div>
                            <div class="demo-text">
                                <h4>electronics</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-7.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo8"></div>
                            <div class="demo-text">
                                <h4>sports</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-8.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo9"></div>
                            <div class="demo-text">
                                <h4>fashion</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-9.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo10"></div>
                            <div class="demo-text">
                                <h4>cosmetic</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-10.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo11"></div>
                            <div class="demo-text">
                                <h4>tools</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-11.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo12"></div>
                            <div class="demo-text">
                                <h4>vegetables</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('layout-12.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="setting-title">
                <h4>shop</h4>
            </div>
            <div class="setting-contant">
                <div class="row demo-section">
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo13"></div>
                            <div class="demo-text">
                                <h4>left sidebar</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo14"></div>
                            <div class="demo-text">
                                <h4>right sidebar</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(right).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo15"></div>
                            <div class="demo-text">
                                <h4>no sidebar</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(no-sidebar).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo16"></div>
                            <div class="demo-text">
                                <h4>popup</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(sidebar-popup).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo17"></div>
                            <div class="demo-text">
                                <h4>metro</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(metro).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo18"></div>
                            <div class="demo-text">
                                <h4>full width</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(full-width).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo19"></div>
                            <div class="demo-text">
                                <h4>infinite scroll</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(infinite-scroll).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo20"></div>
                            <div class="demo-text">
                                <h4>three grid</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(3-grid).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects mb-0">
                        <div class="set-position">
                            <div class="layout-container demo21"></div>
                            <div class="demo-text">
                                <h4>six grid</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(6-grid).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects mb-0">
                        <div class="set-position">
                            <div class="layout-container demo22"></div>
                            <div class="demo-text">
                                <h4>list view</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('category-page(list-view).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="setting-title">
                <h4>product</h4>
            </div>
            <div class="setting-contant">
                <div class="row demo-section">
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo23"></div>
                            <div class="demo-text">
                                <h4>four image </h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(4-image).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo24"></div>
                            <div class="demo-text">
                                <h4>left sidebar</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page.html')" class="btn new-tab-btn">Preview</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo25"></div>
                            <div class="demo-text">
                                <h4>right sidebar</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(right-sidebar).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo26"></div>
                            <div class="demo-text">
                                <h4>no sidebar</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(no-sidebar).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo27"></div>
                            <div class="demo-text">
                                <h4>bundle</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(bundle).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo28"></div>
                            <div class="demo-text">
                                <h4>image swatch</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(image-swatch).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo29"></div>
                            <div class="demo-text">
                                <h4>left image</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(left-image).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo30"></div>
                            <div class="demo-text">
                                <h4>right image</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(right-image).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo31"></div>
                            <div class="demo-text">
                                <h4>image outside</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(image-outside).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo32"></div>
                            <div class="demo-text">
                                <h4>3-col left</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(3-col-left).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo33"></div>
                            <div class="demo-text">
                                <h4>3-col right</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(3-col-right).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo34"></div>
                            <div class="demo-text">
                                <h4>3-col bottom</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(3-column).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo35"></div>
                            <div class="demo-text">
                                <h4>sticky</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(sticky).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects">
                        <div class="set-position">
                            <div class="layout-container demo36"></div>
                            <div class="demo-text">
                                <h4>accordian</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(accordian).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 text-center demo-effects mb-0">
                        <div class="set-position">
                            <div class="layout-container demo37"></div>
                            <div class="demo-text">
                                <h4>vertical tab</h4>
                                <div class="btn-group demo-btn" role="group" aria-label="Basic example"> <button type="button" onClick="window.open('product-page(vertical-tab).html')" class="btn new-tab-btn">Preview</button> </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="setting-title">
                <h4>color option</h4>
            </div>
            <div class="setting-contant">
                <ul class="color-box">
                    <li><a href="#" class="color1" ></a></li>
                    <li><a href="#" class="color2" ></a></li>
                    <li><a href="#" class="color3" ></a></li>
                    <li><a href="#" class="color4" ></a></li>
                    <li><a href="#" class="color5" ></a></li>
                    <li><a href="#" class="color6" ></a></li>
                    <li><a href="#" class="color7" ></a></li>
                    <li><a href="#" class="color8" ></a></li>
                    <li><a href="#" class="color9" ></a></li>
                    <li><a href="#" class="color10" ></a></li>
                    <li><a href="#" class="color11" ></a></li>
                    <li class="active"><a href="#" class="color12" ></a></li>
                </ul>
            </div>
            <div class="setting-title">
                <h4>RTL</h4>
            </div>
            <div class="setting-contant">
                <ul class="setting_buttons">
                    <li class="active" id="ltr_btn"><a href="javascript:void(0)" class="btn setting_btn">LTR</a></li>
                    <li id="rtl_btn"><a href="javascript:void(0)" class="btn setting_btn">RTL</a></li>
                </ul>
            </div>
            <div class="buy_btn">
                <a href="http://themes.pixelstrap.com/bigboost/" target="_blank" class="btn btn-block purchase_btn"><i class="fa fa-desktop" aria-hidden="true"></i> View Showcase</a>
                <a href="#" target="_blank" class="btn btn-block purchase_btn blue-btn"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Purchase theme now!</a>
            </div>
        </div>
    </div>
</div>
<!-- theme setting -->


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


