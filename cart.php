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
                    <h2>cart</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Cart</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->
<style type="text/css">
    .cart-section tbody tr td .mobile-cart-content .qty-box .input-group .form-control{
      width: 80px !important;
    }
</style>

<!--section start-->
<section class="cart-section section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <!-- Responsive table -->
                <table class="table cart-table table-responsive-xs striped-table">
                    <thead>
                    <tr class="table-head">
                        <th scope="col">image</th>
                        <th scope="col">product name</th>
                        <th scope="col">price</th>
                        <th scope="col">quantity</th>
                        <th scope="col">action</th>
                        <th scope="col">total</th>
                    </tr>
                    </thead>
                    <?php 
                        
                        if (isset($_SESSION['customerId'])) {
                            $customerId = $_SESSION['customerId']; 
                            $cartItems = $crud->Read("cart", "`customer_id` = '$customerId'"); 
                        }

                        $totalCartPrice = 0; 

                        if ($cartItems) {
                           
                            foreach ($cartItems as $cartItem) {
                                $productId = $cartItem['product_id'];
                                $product_price = $cartItem['product_price'];
                                $quantity = $cartItem['quantity'];
                                $totalPrice = $cartItem['total_price'];  
                                $calculatedTotalPrice = $product_price * $quantity;
                                $totalCartPrice += $calculatedTotalPrice;
                                
                                $productDetails = $crud->Read("product_details", "`product_id` = '$productId'");
                                if ($productDetails) {
                                    $productName = $productDetails[0]['product_name'];
                                    $productPrice = $productDetails[0]['new_price']; 
                                    $productImage = $productDetails[0]['img1'];                                
                     ?>
                    <tbody>
                    <tr>
                        <td>
                        <a href="#"><img src="admin/<?php echo $productImage;?>" alt=""></a>
                        </td>
                        <td scope="col-2">
                            <a href="#"><?php echo $productName;?></a>
                            <div class="mobile-cart-content row">
                                <div class="col-xs-3">
                                    <div class="qty-box">
                                        <div class="input-group">
                                        <input type="number" name="quantity" id="quantity" class="form-control input-number" min="1" max="10" value="<?php echo $quantity; ?>" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-3">
                                    <h2 class="td-color">$63.00</h2>
                                </div>
                                <div class="col-xs-3">
                                <a href="javascript:void(0);"><i class="ti-trash" id="delete-item" data-product-id="<?php echo $productId; ?>" style="color: red;font-size: 18px"></i></a>
                                </div>
                            </div>
                        </td>
                        <td>
                        <h2>Rs.<?php echo  $productPrice;?></h2>
                        <td>
                            <div class="qty-box">
                                <div class="input-group">
                                    <input type="number" name="quantity" id="quantity" class="form-control input-number"min="1" max="10" value="<?php echo $quantity; ?>" placeholder="0">
                                </div>
                            </div>
                        </td>
                        <td scope="col-2">
                                <a href="javascript:void(0);"><i class="ti-trash" id="delete-item" data-product-id="<?php echo $productId; ?>" style="color: red;font-size: 18px"></i></a>
                        </td>
                        <td scope="col-2">
                                <h2 class="td-color">Rs.<?php echo $calculatedTotalPrice;?></h2>
                        </td>
                    </tr>
                    </tbody>
                    <?php
                        }
                    }
                    } else {
                        echo "<tr><td colspan='6'>No products in your cart.</td></tr>";
                    }
                    ?>

                </table>
                <style>
                    /* Small tablet to large tablet view (768px to 858px) */
                    @media (min-width: 768px) and (max-width: 858px) {
                        .container {
                            width: 100%;
                            max-width: 770px;
                            padding: 0px; 
                        }

                        .cart-buttons .col-6 {
                            width: 50%;
                            padding: 10px 20px;
                        }

                        .cart-table tbody td {
                            font-size: 16px;
                            padding: 0px; /* Added padding for better spacing */
                        }
                    }
                    /* Medium tablet to desktop view (859px to 991px) */
    @media (min-width: 859px) and (max-width: 991px) {
        .container {
            width: 100%;
            max-width: 940px;
            padding: 0px; /* Added padding for better spacing */
        }

        .cart-buttons .col-6 {
            width: 50%;
        }

        .cart-table tbody td {
            font-size: 16px;
        }
    }
                </style>

                <!-- Display total price -->
                <table class="table cart-table">
                    <tfoot>
                        <tr>
                            <td>Total Price :</td>
                            <td>
                                <h2>Rs.<?php echo number_format($totalCartPrice, 2); ?></h2>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Cart buttons -->
        <div class="row cart-buttons">
        <div class="col-6"><a href="index" class="btn btn-solid">continue shopping</a></div>
            <?php if ($cartItems && count($cartItems) > 0) { ?>
                <div class="col-6"><a href="checkout" class="btn btn-solid">check out</a></div>
            <?php } ?>
        </div>
    </div>
</section>
<!--section end-->


<!-- footer section start -->
<?php include("include/footer.php");?>
<!-- footer section end -->


<!-- Add to cart bar -->
<?php include("include/modals.php");?>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $('#checkoutButton').click(function(e) {
    e.preventDefault();
    
    
    $.ajax({
        type: 'POST',
        url: 'xhr/customer-order', 
        data: {
            checkout: true 
        },
        success: function(response) {
            var data = JSON.parse(response);
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.success,
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'cart'; 
                    }
                });
            } else {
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
                title: 'Error!',
                text: 'An error occurred while processing your request.',
                confirmButtonText: 'OK'
            });
        }
    });
});
$(document).ready(function() {
    
    $(document).on('click', '#delete-item', function() {
        var productId = $(this).data('product-id');  
        Swal.fire({
            title: 'Are you sure?',
            text: 'This item will be removed from your cart.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
               
                $.ajax({
                    type: 'POST',
                    url: 'xhr/delete-cart',  
                    data: { product_id: productId },
                    success: function(response) {
                        var data = JSON.parse(response); 

                        if (data.success) {
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'The item has been removed from your cart.',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                window.location.reload();  
                            });
                        } else {
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: data.errorMessage,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'There was an error deleting the item.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });
});
</script>
</body>
</html>
