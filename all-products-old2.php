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
                <?php 
                    if (isset($_GET['catId'])) {
                        $id = $_GET['catId'];
                        $cId=base64_decode($id);
                        // $productId=base64_encode($pId);
                        $read = $crud->Read("categories", "`cat_id`=$cId");
                    }

                    if ($read) {
                        $cat_name = $read[0]['cat_name'];
                        // $product_image1 = $read[0]['img1'];
                        // $product_image2 = $read[0]['img2'];
                        // $product_image3 = $read[0]['img3'];
                        // $product_image4 = $read[0]['img4'];
                        // $product_name = $read[0]['product_name'];
                        // $product_details = $read[0]['product_details'];
                        // $product_description = $read[0]['product_description'];
                        // $product_oldprice = $read[0]['old_price'];
                        // $product_newprice = $read[0]['new_price'];     
                ?>

<!-- breadcrumb start -->
<section class="breadcrumb-section section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <h2><?php echo $cat_name;?></h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $cat_name;?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->
<?php }?>


<!-- section start -->
<section class="section-b-space ratio_square">
    <div class="collection-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-sm-3 collection-filter">
                    <!-- side-bar colleps block stat -->
                    <div class="collection-filter-block">
                        <!-- brand filter start -->
                        <div class="collection-mobile-back"><span class="filter-back"><i class="fa fa-angle-left" aria-hidden="true"></i> back</span></div>
                        <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">Products</h3>
                            <div class="collection-collapse-block-content">
                                <div class="collection-brand-filter">
                                    <?php 
                                    
                                    $readProducts = $crud->Read("product_details", "`categoryId` = $cId LIMIT 6");

                                    if ($readProducts) {
                                        $brands = [];
                                        foreach ($readProducts as $product) {
                                            $brands[] = $product['product_name']; 
                                        }
                                        $brands = array_unique($brands); 
                                        foreach ($brands as $brand) {
                                            ?>
                                            <div class="form-check collection-filter-checkbox">
                                                <input type="checkbox" class="form-check-input brand-filter" id="<?php echo strtolower(str_replace(' ', '-', $brand)); ?>" value="<?php echo $brand; ?>" onclick="filterProducts()">
                                                <label class="form-check-label" for="<?php echo strtolower(str_replace(' ', '-', $brand)); ?>"><?php echo $brand; ?></label>
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        echo "<p>No products found in this category.</p>";
                                    }
                                    ?>
                                </div>




                            </div>
                        </div>
                        <hr>
                        <!-- color filter start here -->
                       <!--  <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">colors</h3>
                            <div class="collection-collapse-block-content">
                                <div class="color-selector">
                                    <ul>
                                        <li class="color-1 active"></li>
                                        <li class="color-2"></li>
                                        <li class="color-3"></li>
                                        <li class="color-4"></li>
                                        <li class="color-5"></li>
                                        <li class="color-6"></li>
                                        <li class="color-7"></li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->
                        <!-- price filter start here -->
                        <div class="collection-collapse-block border-0 open">
                            <h3 class="collapse-block-title">sort by-</h3>
                            <div class="collection-collapse-block-content">
                                <div class="collection-brand-filter">
                                    <div class="form-check collection-filter-checkbox">
                                       <input type="radio" class="form-check-input sort-option" name="sort-option" id="low-high" value="low-high" onclick="sortProducts('low-high')">
                                       <label class="form-check-label" for="fourhundredabove"><i class="fa fa-rupee"></i> Low---High</label>
                                    </div>
                                    <div class="form-check collection-filter-checkbox">
                                        <input type="radio" class="form-check-input sort-option" name="sort-option" id="high-low" value="high-low" onclick="sortProducts('high-low')">
                                       <label class="form-check-label" for="fourhundredabove"><i class="fa fa-rupee"></i> High--Low</label>
                                    </div>
                                    <div class="form-check collection-filter-checkbox">
                                        <!-- <input type="checkbox" class="form-check-input" id="fourhundred"> -->
                                        <input type="radio" class="form-check-input sort-option" name="sort-option" id="newest" value="newest" onclick="sortProducts('newest')">
                                        <label class="form-check-label" for="fourhundredabove">Newest Product</label>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- silde-bar colleps block end here -->
                    <!-- side-bar single product slider start -->
                    <div class="theme-card">
                        <h5 class="title-border">Other Products</h5>
                        <div class="offer-slider slide-1">
                            <div>
                                <?php 

                                            $readProducts = $crud->Read("product_details", "1 ORDER BY product_id asc limit 3");

                                            if ($readProducts) {

                                                foreach ($readProducts as $product) {
                                                    $product_name = $product['product_name'];
                                                    $product_image1 = $product['img1']; 
                                                    $product_price = $product['new_price'];
                                                    $product_description = $product['product_description'];
                                                    $product_url = "product-details?productId=" . base64_encode($product['product_id']); 
                                                    ?>
                                                    <div class="media">
                                                        <a href="<?php echo $product_url; ?>"><img class="img-fluid" src="admin/<?php echo $product_image1; ?>" alt="<?php echo $product_name; ?>"></a>
                                                        <div class="media-body align-self-center">
                                                            <a href="<?php echo $product_url; ?>"><h6><?php echo $product_name; ?></h6></a>
                                                            <h4><i class="fa fa-rupee"></i> <?php echo number_format($product_price, 2); ?></h4>
                                                            <p><?php echo $product_description; ?></p> 
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                            } else {
                                                echo "<p>No products found in this category.</p>";
                                            }
                                        
                                ?>

                            </div>
                            <div>
                                <?php 
   
                                        $readProducts = $crud->Read("product_details", "1 ORDER BY product_id desc limit 3");

                                        if ($readProducts) {
                                            
                                            foreach ($readProducts as $product) {
                                                $product_name = $product['product_name'];
                                                $product_image1 = $product['img1'];
                                                $product_price = $product['new_price']; 
                                                $product_description = $product['product_description'];
                                                $product_url = "product-details.php?productId=" . base64_encode($product['product_id']); 

                                               
                                                ?>
                                                <div class="media">
                                                    <a href="<?php echo $product_url; ?>"><img class="img-fluid" src="admin/<?php echo $product_image1; ?>" alt="<?php echo $product_name; ?>"></a>
                                                    <div class="media-body align-self-center">
                                                        <a href="<?php echo $product_url; ?>"><h6><?php echo $product_name; ?></h6></a>
                                                        <h4><i class="fa fa-rupee"></i> <?php echo number_format($product_price, 2); ?></h4>
                                                        <p><?php echo $product_description; ?></p>
                                                    </div>

                                                </div>
                                                <?php
                                            }
                                        } else {
                                            echo "<p>No products found in this category.</p>";
                                        }
                                    
                            ?>
                            </div>
                        </div>
                    </div>
                    <!-- side-bar single product slider end -->
                </div>
                
                <div class="collection-content col">
                    <div class="page-main-content">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="top-banner-wrapper">
                                    <a href="product-details.php"><img src="assets/images/about/about-us.jpg" class="img-fluid " alt=""></a>
                                    <div class="top-banner-content small-section">
                                        <h5>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h5>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                    </div>
                                </div>
                                <div class="collection-product-wrapper">
                                    <div class="product-top-filter">
                                        <div class="row">
                                            <div class="col-xl-12">
                                                <div class="filter-main-btn"><span class="filter-btn btn btn-theme"><i class="fa fa-filter" aria-hidden="true"></i> Filter</span></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="product-filter-content">
                                                    <div class="search-count">
                                                        <h5>Showing all Products of <?php echo $cat_name;?></h5></div>
                                                    <div class="collection-view">
                                                        <ul>
                                                            <li><i class="fa fa-th grid-layout-view"></i></li>
                                                            <li><i class="fa fa-list-ul list-layout-view"></i></li>
                                                        </ul>
                                                    </div>
                                                    <div class="collection-grid-view">
                                                        <ul>
                                                            <li><a href="javascript:void(0)" class="product-2-layout-view"><ul class="filter-select"><li></li><li></li></ul></a></li>
                                                            <li><a href="javascript:void(0)" class="product-3-layout-view"><ul class="filter-select"><li></li><li></li><li></li></ul></a></li>
                                                            <li><a href="javascript:void(0)" class="product-4-layout-view"><ul class="filter-select"><li></li><li></li><li></li><li></li></ul></a></li>
                                                            <!-- <li><a href="javascript:void(0)" class="product-6-layout-view"><ul class="filter-select"><li></li><li></li><li></li><li></li><li></li><li></li></ul></a></li> -->
                                                        </ul>
                                                    </div>
                                                    <div class="product-page-per-view">
                                                        <select>
                                                            <?php
                                                               
                                                                $readAllCurrentProducts = $crud->Read("product_details", "`categoryId` = $cId");

                                                                $totalProducts = count($readAllCurrentProducts); 
                                                            ?>

                                                            <option value="High to low" selected="">Total Products: <?php echo $totalProducts; ?></option>

                                                           <!--  <option value="Low to High">50 Products Par Page</option>
                                                            <option value="Low to High">100 Products Par Page</option> -->
                                                        </select>
                                                    </div>
                                                    <!-- <div class="product-page-filter">
                                                        <select>
                                                            <option value="High to low">Sorting items</option>
                                                            <option value="Low to High">50 Products</option>
                                                            <option value="Low to High">100 Products</option>
                                                        </select>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="loading" style="padding: 10px;display: none;">
                                        <h3 class="text-center">Loading...</h3>  <!-- You can replace this with a spinner if you prefer -->
                                    </div>
                                    <div class="product-wrapper-grid">
                                        <div class="row" id="products-grid">
                                        </div>
                                    </div>
                                    <div class="product-wrapper-grid product-load-more">

                                        <div class="row" id="products-grid2">
                                            <!-- Initial products will be loaded here -->
                                            <?php
                                            $readProducts = $crud->Read("product_details", "`categoryId`=$cId");

                                            if ($readProducts) {
                                                foreach ($readProducts as $product) {
                                                    $product_name = $product['product_name'];
                                                    $product_image1 = $product['img1'];
                                                    $product_price = $product['new_price'];
                                                    $product_description = $product['product_description'];
                                                    $product_url = "product-details?productId=" . base64_encode($product['product_id']);
                                                    ?>
                                                    <div class="col-xl-3 col-md-6 col-6 col-grid-box">
                                                        <div class="product-box product-select-box">
                                                            <div class="img-block">
                                                                 <a href="<?php echo $product_url; ?>"><img src="admin/<?php echo $product_image1; ?>" class="img-fluid bg-img" alt="<?php echo $product_name; ?>"></a>
                                                                <div class="cart-details">
                                                                    <!-- sdfsdf -->
                                                                    <!-- <button title="Add to Wishlist"><i class="ti-heart" aria-hidden="true"></i></button>
                                                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Quick View"><i class="ti-search" aria-hidden="true"></i></a> -->
                                                                    <!-- <a href="#" title="Compare"><i class="ti-reload" aria-hidden="true"></i></a> -->
                                                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
                                                                </div>
                                                            </div>
                                                            <div class="product-info">
                                                            <a href="product-details"><h6><?php echo $product_name; ?></h6></a>
                                                            <h5><i class="fa fa-rupee"></i> <?php echo number_format($product_price, 2); ?> <del>₹1000.00</del><h5>
                                                            </div>
                                                            <!-- <div class="select-dropdown">
                                                                <select>
                                                                    <option value="500">500 g - $8</option> 
                                                                    <option value="250">250 g - $5</option>
                                                                    <option value="100">100 g - $3</option>
                                                                </select>
                                                            </div> -->
                                                            <!-- Add to Cart Button --> 
                                                            <div class="qty-add-box">
                                                                <div class="qty-box">
                                                                    <label>qty:</label>
                                                                    <div class="input-group">
                                                                        <input type="number" name="quantity" class="form-control input-number" value="0">
                                                                    </div>
                                                                    <div class="addtocart_btn">
                                                                        <a href="javascript:void(0)" class="closeCartbox" data-bs-target="#addtocart" tabindex="0"><button  title="buy now">add<i class="ti-shopping-cart"></i></button></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                        
                                                    <?php
                                                }
                                            } else {
                                                echo "<p>No products found in this category.</p>";
                                            }
                                            ?>
                                        </div>
                                        
    
                                    </div>
                                    
                                    
<!-- Load More Button -->               
                                    <div class="load-more-sec"><a href="javascript:void(0)" class="loadMore">load more</a></div>
                                 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- section End -->


<!-- footer section start -->
<?php include("include/footer.php");?>
<!-- footer section end -->

<?php include("include/modals.php");?>
<!-- Add to cart bar -->

<!-- theme setting -->


<!-- latest jquery-->
<script src="assets/js/jquery-3.3.1.min.js" ></script>

<!-- menu js-->
<script src="assets/js/menu.js"></script>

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
<script type="text/javascript">
    $(".sidebar-back").click(function(){
        $(".collapse").removeClass("show");
    });

    $(function () {
        $(".col-grid-box").slice(0, 8).show();
        $(".loadMore").on('click', function (e) {
            e.preventDefault();
            $(".col-grid-box:hidden").slice(0, 4).slideDown();
            if ($(".col-grid-box:hidden").length == 0) {
                $(".load-more-sec").text('no more products');
            }
        });
    });

    //  category page //
    $('.collapse-block-title').on('click', function(e) {
        e.preventDefault;
        var speed = 300;
        var thisItem = $(this).parent(),
            nextLevel = $(this).next('.collection-collapse-block-content');
        if (thisItem.hasClass('open')){
            thisItem.removeClass('open');
            nextLevel.slideUp(speed);
        }
        else {
            thisItem.addClass('open');
            nextLevel.slideDown(speed);
        }
    });
    $('.color-selector ul li').on('click', function(e) {
        $(".color-selector ul li").removeClass("active");
        $(this).addClass("active");
    });

    //list layout view
    $('.list-layout-view').on('click', function(e) {
        $(".product-wrapper-grid").css("opacity","0.2");
        $('.shop-cart-ajax-loader').css("display","block");
        $('.product-wrapper-grid').addClass("list-view");
        $(".product-wrapper-grid").children().children().removeClass();
        $(".product-wrapper-grid").children().children().addClass("col-lg-12");
        setTimeout(function(){
            $(".product-wrapper-grid").css("opacity","1");
            $('.shop-cart-ajax-loader').css("display","none");
        }, 500);
    });

    //grid layout view
    $('.grid-layout-view').on('click', function(e) {

        $('.product-wrapper-grid').removeClass("list-view");
        $(".product-wrapper-grid").children().children().removeClass();
        $(".product-wrapper-grid").children().children().addClass("col-lg-3");

    });
    $('.product-2-layout-view').on('click', function(e) {
        if($('.product-wrapper-grid').hasClass("list-view")) {}
        else{
            $(".product-wrapper-grid").children().children().removeClass();
            $(".product-wrapper-grid").children().children().addClass("col-lg-6");
        }
    });
    $('.product-3-layout-view').on('click', function(e) {
        if($('.product-wrapper-grid').hasClass("list-view")) {}
        else{
            $(".product-wrapper-grid").children().children().removeClass();
            $(".product-wrapper-grid").children().children().addClass("col-lg-4");
        }
    });
    $('.product-4-layout-view').on('click', function(e) {
        if($('.product-wrapper-grid').hasClass("list-view")) {}
        else{
            $(".product-wrapper-grid").children().children().removeClass();
            $(".product-wrapper-grid").children().children().addClass("col-lg-3");
        }
    });
    $('.product-6-layout-view').on('click', function(e) {
        if($('.product-wrapper-grid').hasClass("list-view")) {}
        else{
            $(".product-wrapper-grid").children().children().removeClass();
            $(".product-wrapper-grid").children().children().addClass("col-lg-2");
        }
    });
</script>
<script type="text/javascript">
    var categoryId = <?php echo $cId; ?>;

    function showLoading() {
        setTimeout(function() {
            $('#loading').hide(); 
            $('#products-grid').show(); 
        }, 500); 
    }

    function hideLoading() {
        $('#loading').show(); 
        $('#products-grid').hide(); 
    }

    function filterProducts() {
        // Uncheck all radio buttons when a checkbox is checked
        $('input[type="radio"]').prop('checked', false);

        var selectedBrands = [];

        $('.brand-filter:checked').each(function() {
            selectedBrands.push($(this).val());
        });

        console.log('Selected Brands:', selectedBrands); 
        showLoading();

        $.ajax({
            url: 'xhr/search-products',
            method: 'POST',
            data: {
                selectedBrands: selectedBrands,
                categoryId: categoryId 
            },
            success: function(response) {
                console.log('Response from server:', response); 
                var data = JSON.parse(response);

                hideLoading();

                if (data.count > 0) {
                    $('#products-grid').html(data.html); 
                    $('#products-grid2').hide(); 
                    $('.load-more-sec').hide();
                } else {
                    $('#products-grid').html('<p>No products found matching the selected filters.</p>');
                    $('.load-more-sec').hide(); 
                }
            },
            error: function() {
                hideLoading(); 
                alert("Error fetching products. Please try again later.");
            }
        });
    }

    $(document).on('change', '.brand-filter', function() {
        filterProducts(); 
    });
</script>


<script>
    var categoryId = <?php echo $cId; ?>; // Category ID from PHP

function showLoading() {
    $('#loading').show();
    $('#products-grid').hide();
}

function hideLoading() {
    $('#loading').hide();
    $('#products-grid').show();
}

function sortProducts(sortOption) {
 
    $('.brand-filter').prop('checked', false); 

    var selectedBrands = [];

    $('.brand-filter:checked').each(function() {
        selectedBrands.push($(this).val());
    });

    showLoading(); 

    $.ajax({
        url: 'xhr/sort-product',
        method: 'POST',
        data: {
            selectedBrands: selectedBrands,
            categoryId: categoryId,
            sortOption: sortOption 
        },
        success: function(response) {
            var data = JSON.parse(response);

            hideLoading();

            if (data.count > 0) {
                $('#products-grid').html(data.html);
                $('#products-grid2').hide(); 
                $('.load-more-sec').hide();
            } else {
                $('#products-grid').html('<p>No products found matching the selected filters.</p>');
            }
        },
        error: function() {
            hideLoading(); 
            alert("Error fetching products. Please try again later.");
        }
    });
}

</script>
</body>

</html>
