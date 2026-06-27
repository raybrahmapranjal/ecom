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
                    <h2>Our Products</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Our Products</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->

<?php

// =====================================
// GET ALL CATEGORIES
// =====================================

$allCategories = $crud->Read("categories", "1");

// =====================================
// GET ALL PRODUCTS
// =====================================

$allProducts = $crud->Read("product_details", "1");

?>

<!-- SECTION START -->
<section class="section-b-space ratio_square">

    <div class="collection-wrapper">

        <div class="container">

            <div class="row">

                <!-- =====================================
                     SIDEBAR CATEGORY FILTER
                ====================================== -->
                <div class="col-sm-3 collection-filter">

                    <div class="collection-filter-block">

                        <div class="collection-mobile-back">

                            <span class="filter-back">
                                <i class="fa fa-angle-left"></i> back
                            </span>

                        </div>

                        <!-- CATEGORY FILTER -->
                        <div class="collection-collapse-block open">

                            <h3 class="collapse-block-title">
                                Categories
                            </h3>

                            <div class="collection-collapse-block-content">

                                <div class="collection-brand-filter">

                                    <?php

                                    if ($allCategories) {

                                        foreach ($allCategories as $cat) {

                                            $catId = $cat['id'];

                                            $catName = $cat['cat_name'];

                                            $categorySlug = strtolower(
                                                str_replace(' ', '-', $catName)
                                            );
                                            ?>

                                            <div class="form-check collection-filter-checkbox">

                                                <input
                                                    type="checkbox"
                                                    class="form-check-input category-filter"
                                                    id="<?php echo $categorySlug; ?>"
                                                    value="<?php echo $catId; ?>"
                                                >

                                                <label
                                                    class="form-check-label"
                                                    for="<?php echo $categorySlug; ?>"
                                                >
                                                    <?php echo $catName; ?>
                                                </label>

                                            </div>

                                            <?php
                                        }
                                    }
                                    ?>

                                </div>

                            </div>

                        </div>

                        <!-- =====================================
                             SORT FILTER
                        ====================================== -->
                        <div class="collection-collapse-block border-0 open">

                            <h3 class="collapse-block-title">
                                Sort By
                            </h3>

                            <div class="collection-collapse-block-content">

                                <div class="collection-brand-filter">

                                    <div class="form-check collection-filter-checkbox">

                                        <input
                                            type="radio"
                                            class="form-check-input sort-option"
                                            name="sort-option"
                                            id="low-high"
                                            value="low-high"
                                        >

                                        <label
                                            class="form-check-label"
                                            for="low-high"
                                        >
                                            Price: Low to High
                                        </label>

                                    </div>

                                    <div class="form-check collection-filter-checkbox">

                                        <input
                                            type="radio"
                                            class="form-check-input sort-option"
                                            name="sort-option"
                                            id="high-low"
                                            value="high-low"
                                        >

                                        <label
                                            class="form-check-label"
                                            for="high-low"
                                        >
                                            Price: High to Low
                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- =====================================
                     PRODUCT GRID
                ====================================== -->
                <div class="col-sm-9">

                    <div class="collection-product-wrapper">

                        <!-- LOADING -->
                        <div
                            id="loading"
                            style="
                                display:none;
                                text-align:center;
                                padding:50px;
                            "
                        >

                            <div class="spinner-border text-primary"></div>

                            <p>Loading Products...</p>

                        </div>

                        <!-- PRODUCT GRID -->
                        <div class="product-wrapper-grid">

                            <div class="row" id="products-grid">

                                <?php

                                if ($allProducts) {

                                    foreach ($allProducts as $p) {
                                        ?>

                                        <div
                                            class="col-xl-3 col-md-4 col-6 col-grid-box product-item"
                                            data-category="<?php echo $p['cat_id']; ?>"
                                            data-price="<?php echo $p['new_price']; ?>"
                                        >

                                            <div class="product-box">

                                                <div class="img-wrapper">

                                                    <div class="front">

                                                        <a href="product-page.php?id=<?php echo base64_encode($p['id']); ?>">

                                                            <img
                                                                src="admin/<?php echo $p['img1']; ?>"
                                                                class="img-fluid blur-up lazyload"
                                                                alt=""
                                                            >

                                                        </a>

                                                    </div>

                                                </div>

                                                <div class="product-detail">

                                                    <a href="product-page.php?id=<?php echo base64_encode($p['id']); ?>">

                                                        <h6>
                                                            <?php echo $p['product_name']; ?>
                                                        </h6>

                                                    </a>

                                                    <h4>

                                                        ₹<?php echo $p['new_price']; ?>

                                                        <del>
                                                            ₹<?php echo $p['old_price']; ?>
                                                        </del>

                                                    </h4>

                                                </div>

                                            </div>

                                        </div>

                                        <?php
                                    }

                                } else {

                                    echo '
                                    <div class="col-12">
                                        <h3>No products found.</h3>
                                    </div>';
                                }

                                ?>

                            </div>

                        </div>

                        <!-- LOAD MORE -->
                        <div
                            class="load-more-sec"
                            style="
                                text-align:center;
                                margin-top:20px;
                            "
                        >

                            <a
                                href="javascript:void(0)"
                                class="btn btn-solid loadMore"
                            >
                                Load More
                            </a>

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

<script>

// =====================================
// FILTER CATEGORY
// =====================================

$('.category-filter').on('change', function () {

    var selectedCategories = [];

    $('.category-filter:checked').each(function () {

        selectedCategories.push($(this).val());

    });

    if (selectedCategories.length == 0) {

        $('.product-item').show();

    } else {

        $('.product-item').hide();

        $('.product-item').each(function () {

            var categoryId = $(this).data('category').toString();

            if (selectedCategories.includes(categoryId)) {

                $(this).show();
            }

        });
    }

});

// =====================================
// SORT PRODUCTS
// =====================================

$('.sort-option').on('change', function () {

    var sortValue = $(this).val();

    var products = $('.product-item').get();

    products.sort(function (a, b) {

        var priceA = parseFloat($(a).data('price'));

        var priceB = parseFloat($(b).data('price'));

        if (sortValue == 'low-high') {

            return priceA - priceB;

        } else {

            return priceB - priceA;
        }

    });

    $.each(products, function (index, item) {

        $('#products-grid').append(item);

    });

});

// =====================================
// LOAD MORE
// =====================================

$(document).ready(function () {

    $(".product-item").hide();

    $(".product-item").slice(0, 8).show();

    $(".loadMore").on('click', function (e) {

        e.preventDefault();

        $(".product-item:hidden")
            .slice(0, 4)
            .slideDown();

        if ($(".product-item:hidden").length == 0) {

            $(".load-more-sec").html(
                '<p>No more products</p>'
            );
        }

    });

});

// =====================================
// COLLAPSE FILTER
// =====================================

$('.collapse-block-title').on('click', function (e) {

    e.preventDefault();

    var speed = 300;

    var thisItem = $(this).parent();

    var nextLevel = $(this)
        .next('.collection-collapse-block-content');

    if (thisItem.hasClass('open')) {

        thisItem.removeClass('open');

        nextLevel.slideUp(speed);

    } else {

        thisItem.addClass('open');

        nextLevel.slideDown(speed);
    }

});

</script>
</body>

</html>
