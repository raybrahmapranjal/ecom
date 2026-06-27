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
                    <h2>Check-out</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Check-out</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->
<style>
   
    .radio-option {
        display: inline-flex;
        align-items: center;  
    }

    .radio-option label {
        margin-left: 8px;  
    }
    /* Large screens: Show large form, hide small form */
@media (min-width: 768px) {
  #new-address-form, #large-lg {
        display: block;
    }
    #small-sm {
        display: none;
    }
}

/* Small screens: Show small form, hide large form */
@media (max-width: 767px) {
    #new-address-form,#large-lg {
        display: none;
    }
    #small-sm {
        display: block;
    }
}



</style>



<!-- section start -->
<section class="section-b-space">
    <div class="container">
        <div class="checkout-page">
            <div class="checkout-form">
                <form>
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 col-xs-12">
                            <div class="checkout-title">
                                <h3>Billing Address(add this)</h3>
                            </div>
                          
                                <?php
                                
                                if (isset($_SESSION['customerId'])) {
                                    $customerId = $_SESSION['customerId'];

                                    $readaddress = $crud->Read("customer_details", "`customer_Id` = '$customerId'");

                                    if ($readaddress && isset($readaddress[0]['customer_address'])) {
                                        $address = $readaddress[0]['customer_address']; 
                                    } else {
                                        $address = ''; 
                                    }
                                } else {
                                   
                                    $address = '';
                                }
                                ?>

                                <?php
                                if ($address == '' || $address == null) {
                                    
                                    echo "<p>No address found. Please add an address.</p>";
                                } else {
                                ?>
                                <div class="radio-option">
                                    <!-- Checkbox to confirm address selection -->
                                    <input type="checkbox"  value="<?php echo $address; ?>" id="default-address"/>
                                    <!-- <input type="checkbox" name="use-default-address" id="default-address" value="1"> -->
                                    <label for="default-address"><?php echo $address; ?></label>
                                </div>
                                <?php
                                }
                                ?>


                            <hr>
                            <!-- Large Screen Form -->
                            <div class="checkout-title" id="large-lg">
                                <h3>Add New Address</h3>
                            </div>
                            <div class="row check-out" id="new-address-form">
                                <!-- <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <div class="field-label">Country</div>
                                    <select>
                                        <option>India</option>
                                        
                                    </select>
                                </div> -->
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <div class="field-label">Landmark/Area</div>
                                    <input type="text" name="landmark" id="landmark" value="" placeholder="Street address">
                                </div>
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <div class="field-label">Town/City</div>
                                    <input type="text" name="town" id="town" value="" placeholder="">
                                </div>
                                <div class="form-group col-md-12 col-sm-6 col-xs-12">
                                    <div class="field-label">State / County</div>
                                    <input type="text" name="state" id="state" value="" placeholder="">
                                </div>
                                <div class="form-group col-md-12 col-sm-6 col-xs-12">
                                    <div class="field-label">Postal Code</div>
                                    <input type="text" name="pin" id="pin" value="" placeholder="">
                                </div>
                                <!-- <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <input type="checkbox" name="shipping-option" id="account-option"> &ensp;
                                    <label for="account-option">Create An Account?</label>
                                </div> -->
                            </div>

                            <!-- Small Screen Form with toggle button -->
                            <!-- Button to toggle the form visibility -->
                            <div class="checkout-title" id="small-sm">
                                <h3>Add New Address</h3>
                                <input type="button" name=""class="btn btn-primary" id="toggle-add-address" value="Add New Address">
                            </div>

                            <!-- Form to be toggled -->
                            <div class="row check-out" id="new-address-form-small" style="display: none;">
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <div class="field-label">Country</div>
                                    <select>
                                        <option>India</option>
                                        <!-- Additional options can be added here -->
                                    </select>
                                </div>
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <div class="field-label">Landmark/Area</div>
                                    <input type="text" name="landmark" id="landmark" value="" placeholder="Street address">
                                </div>
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <div class="field-label">Town/City</div>
                                    <input type="text" name="town" id="town" value="" placeholder="">
                                </div>
                                <div class="form-group col-md-12 col-sm-6 col-xs-12">
                                    <div class="field-label">State / County</div>
                                    <input type="text" name="state" id="state" value="" placeholder="">
                                </div>
                                <div class="form-group col-md-12 col-sm-6 col-xs-12">
                                    <div class="field-label">Postal Code</div>
                                    <input type="text" name="pin" id="pin" value="" placeholder="">
                                </div>
                                <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <input type="checkbox" name="shipping-option" id="account-option"> &ensp;
                                    <label for="account-option">Create An Account?</label>
                                </div>
                            </div>


                        </div>
                      
                      
                        <div class="col-lg-6 col-sm-12 col-xs-12">
                            <?php 
                                        if (isset($_SESSION['customerId'])) {
                                            $customerId = $_SESSION['customerId']; 
                                            $cartItems = $crud->Read("cart", "`customer_id` = '$customerId'"); 
                                        }

                                        $totalCartPrice = 0; 
                                        $shippingCost = 0; 

                                        if ($cartItems) {
                                            
                                            $cartItemDetails = [];  // Array to hold individual product details
                                            foreach ($cartItems as $cartItem) {
                                                $productId = $cartItem['product_id'];
                                                $product_price = $cartItem['product_price'];
                                                $quantity = $cartItem['quantity'];
                                                $calculatedTotalPrice = $product_price * $quantity;
                                                $totalCartPrice += $calculatedTotalPrice;

                                                // Fetch product details
                                                $productDetails = $crud->Read("product_details", "`product_id` = '$productId'");
                                                if ($productDetails) {
                                                    $productName = $productDetails[0]['product_name'];
                                                    $productImage = $productDetails[0]['img1'];  // Assuming the image is stored in 'img1' column
                                                    $cartItemDetails[] = [
                                                        'productName' => $productName,
                                                        'productPrice' => $product_price,
                                                        'quantity' => $quantity,
                                                        'calculatedTotalPrice' => $calculatedTotalPrice
                                                    ];
                                                }
                                            }
                                        }

                                        ?>

                            <!-- Checkout Page -->
                            <div class="checkout-details">
                                <div class="order-box">
                                    <div class="title-box">
                                        <div>Product <span>Total</span></div>
                                    </div>
                                    <ul class="qty">
                                        <?php 
                                        if (!empty($cartItemDetails)) {
                                            foreach ($cartItemDetails as $item) {
                                                echo "<li>{$item['productName']} <span>Rs.{$item['calculatedTotalPrice']}</span></li>";
                                            }
                                        }
                                        ?>
                                    </ul>

                                    <!-- Shipping and Subtotal -->
                                    <ul class="sub-total">
                                        <!-- <li>Shipping
                                            <div class="shipping">
                                                <div class="shopping-option">
                                                    <input type="checkbox" name="free-shipping" id="free-shipping">
                                                    <label for="free-shipping">Free Shipping</label>
                                                </div>
                                                <div class="shopping-option">
                                                    <input type="checkbox" name="local-pickup" id="local-pickup">
                                                    <label for="local-pickup">Local Pickup</label>
                                                </div>
                                            </div>
                                        </li> -->
                                        <li>Subtotal <span class="count">Rs.<?php echo number_format($totalCartPrice, 2); ?></span></li>
                                    </ul>

                                    <!-- Total Price -->
                                    <ul class="total">
                                        <li>Total <span class="count">Rs.<?php echo number_format($totalCartPrice + $shippingCost, 2); ?></span></li>
                                    </ul>
                                </div>

                                <!-- Payment Options -->
                                <div class="payment-box">
                                    <div class="upper-box">
                                        <div class="payment-options">
                                            <ul>
                                                <li>
                                                    <div class="radio-option">
                                                        <input type="radio" name="payment-group" id="payment-1" checked="checked">
                                                        <label for="payment-1">Check Payments<span class="small-text">Please send a check to Store Name, Store Street, Store Town, Store State / County, Store Postcode.</span></label>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="radio-option">
                                                        <input type="radio" name="payment-group" id="payment-2">
                                                        <label for="payment-2">Cash On Delivery<span class="small-text">Please send a check to Store Name, Store Street, Store Town, Store State / County, Store Postcode.</span></label>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="radio-option paypal">
                                                        <input type="radio" name="payment-group" id="payment-3">
                                                        <label for="payment-3">PayPal<span class="image"><img src="assets/images/paypal.png" alt=""></span></label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- Place Order Button -->
                                    <p id="formErrorMessage" style="color: red"></p>
                                    <div class="text-end"><a href="java" id="payButton" class="btn-solid btn">Place Order</a></div>
                                    <div class="text-end"><a href="java" id="payButton-dummy" class="btn-solid btn">Loading...</a></div>
                                </div>
                            </div>

                        </div>
                       
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- section end -->
<style type="text/css">
    #payButton-dummy{
        display: none;
    }
</style>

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
   
    $('#toggle-add-address').click(function() {
        $('#new-address-form-small').toggle();
    });
});
</script>
<!-- <script type="text/javascript">
    $('#payButton').click(function(e) {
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
</script> -->
<script type="text/javascript">
    $(function () {
    $('#payButton').on('click', function (event) {
        event.preventDefault();

        var default_address = $("input[type='checkbox']:checked").val();
        var landmark = $("#landmark").val();
        var town = $("#town").val();
        var state = $("#state").val();
        var pin = $("#pin").val();

        if (!default_address && (landmark == null || landmark == '' || town == null || town == '' || state == null || state == '' || pin == null || pin == '')) {
            $("#formErrorMessage").html("Please select a default address or complete all the address fields.");
            return;  
        }

        var formData = new FormData();
        formData.append('default_address', default_address || '');
        formData.append('landmark', landmark);
        formData.append('town', town);
        formData.append('state', state);
        formData.append('pin', pin);

        $("#formErrorMessage").html("");  

        $.ajax({
            type: "POST",
            processData: false,
            contentType: false,
            cache: false,
            dataType: "json",  
            url: "xhr/customer-order",  
            mimeType: 'multipart/form-data',
            data: formData,
            beforeSend: function () {
                $("#payButton").hide();
                $("#payButton-dummy").show();
            },
            success: function (response) {
                console.log("Response:", response); 
                
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Order placed successfully!',
                        showConfirmButton: true,
                        timer: 2000
                    }).then(function () {
                        window.location.href = 'cart';  
                    });
                } else if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Order failed',
                        html: `<span style="color: red;">${response.error}</span>`
                    });
                } else {
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Unexpected response format',
                        text: 'The response from the server was not as expected.'
                    });
                }
            },
            error: function (xhr, status, error) {
            
                console.log("AJAX Error:", xhr.responseText);
                console.log("AJAX Status:", status);
                console.log("AJAX Error Message:", error);

                Swal.fire({
                    icon: 'error',
                    title: 'Request failed',
                    text: 'Something went wrong'
                });
            },
            complete: function () {
                $("#payButton").prop("disabled", false);
            }
        });
    });
});

</script>
</body>

</html>
