
<?php include("include/head.php");?>
<?php

    if ($loggedIn) {
 ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.1/dist/sweetalert2.min.css">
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
<?php
include("include/header.php");
?>
<!-- header part end -->



<!-- breadcrumb start -->
<section class="breadcrumb-section section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <h2>My Profile</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">my profile</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->
 
<!-- section start -->
 <section class="section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="account-sidebar">
                    <a class="popup-btn" href="javascript:void(0)" onclick="toggleSidebar()">my account</a>
                </div>
                <div class="dashboard-left">
                    <div class="collection-mobile-back">
                        <span class="filter-back">
                            <i class="fa fa-angle-left" aria-hidden="true"></i> back
                        </span>
                    </div>
                    <div class="block-content">
                        <ul>
                            <li><a href="javascript:void(0)" onclick="showSection('Account_Info'); hideSidebar();">Account Info</a></li>
                            <!-- <li><a href="javascript:void(0)" onclick="showSection('Address_book'); hideSidebar();">Shipping Address</a></li> -->
                            <li><a href="javascript:void(0)" onclick="showSection('my_order'); hideSidebar();">My Orders</a></li>
                            <!-- <li><a href="javascript:void(0)" onclick="showSection('my-cart'); hideSidebar();">My Cart</a></li> -->
                            <!-- <li><a href="javascript:void(0)" onclick="showSection('my_account'); hideSidebar();">My Account</a></li>
                            <li><a href="javascript:void(0)" onclick="showSection('change_password'); hideSidebar();">Change Password</a></li> -->
                            <li class="last"><a href="admin/session/user-session-destroy" onclick="logout(); hideSidebar();">Log Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Account Info Start -->
            <div id="Account_Info" class="col-lg-9 section" >
               
                <div class="dashboard-right" >
                    <div class="dashboard">
                        <div class="page-title">
                            <h2>Account Information</h2>
                        </div>
                        <!-- <div class="welcome-msg">
                            <p>Hello, MARK JECNO!</p>
                            <p>From your My Account Dashboard you have the ability to view a snapshot of your recent account activity and update your account information. Select a link below to view or edit information.</p>
                        </div> -->
                        <div class="box-account box-info">
                           <!--  <div class="box-head">
                                <h2>Account Information</h2>
                            </div> -->
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Full Name</h3>
                                            <a href="javascript:void(0);" class="edit-btn" data-field="customer_name">Edit</a>
                                        </div>
                                        <div class="box-content">
                                            <h6 class="name-display"></h6>
                                            <input type="text" class="name-edit form-control form-control-sm" style="display:none;">
                                            <button class="btn btn-outline-info btn-sm save-btn" style="display:none;">Save</button> 
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Phone Number</h3>
                                            <a href="javascript:void(0);" class="edit-btn" data-field="customer_phone">Edit</a>
                                        </div>
                                        <div class="box-content">
                                            <h6 class="phone-display"></h6> 
                                            <input type="text" class="phone-edit form-control form-control-sm" style="display:none;">
                                            <button class="btn btn-outline-info btn-sm save-btn" style="display:none;">Save</button> 
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Email</h3>
                                            <!-- <a href="javascript:void(0);" class="edit-btn" data-field="customer_email">Edit</a> -->
                                        </div>
                                        <div class="box-content">
                                            <h6 class="email-display"></h6> 
                                            <input type="text" class="email-edit form-control form-control-sm" style="display:none;"> 
                                            <button class="btn btn-outline-info btn-sm save-btn" style="display:none;">Save</button> 
                                        </div>
                                    </div>
                                </div>
                                <?php
                                if ($loggedIn) {
                                     $customerId = $_SESSION['customerId'];
                                    $customerAddress = $crud->Read("customer_details", "`customer_Id` = '$customerId'");

                                    if ($customerAddress) {
                                        $address = $customerAddress[0]['customer_address'];
                                    } else {
                                        $address = null; 
                                    }
                                ?>
                                    <div class="col-sm-6">
                                        <div class="box">
                                            <div class="box-title">
                                    <h3>Shipping Address</h3>
                                    <?php if ($address): ?>
                                       
                                        <a href="javascript:void(0); " class=" change-link" onclick="showSection('Address_book'); hideSidebar();">Change </a>
                                        <a href="javascript:void(0);" class="edit-btn" data-field="customer_address">Edit</a>
                                    <?php else: ?>
                                        
                                        <a href="javascript:void(0);" onclick="showSection('Address_book'); hideSidebar();" >Add</a>
                                    <?php endif; ?>
                                </div>

                                            <div class="box-content">
                                                <?php if ($address): ?>
                                                    <h6 class="address-display"><?php echo htmlspecialchars($address); ?></h6> 
                                                    <input type="text" class="address-edit form-control form-control-sm" style="display:none;" value="<?php echo htmlspecialchars($address); ?>"> 
                                                <?php else: ?>
                                                    <h6 class="address-display">Address not yet added.</h6>
                                                    <input type="text" class="address-edit form-control form-control-sm" style="display:none;" placeholder="Enter your address..."> 
                                                <?php endif; ?>
                                                <button class="btn btn-outline-info btn-sm save-btn" style="display:none;">Save</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php 
                                } else {
                                    
                                    echo '<p>You need to be logged in to view your shipping address.</p>';
                                }
                                ?>
                                <style type="text/css">
                                    .change-link {
                                    margin-right: 50px;  
                                }

                                </style>

                            </div>



                        </div>
                    </div>
                </div>
            </div>
             <!-- Account Info End -->
            <!-- Address Book Section -->
         
            <div id="Address_book" class="col-lg-9 section">
            <div class="dashboard-right">
                <div class="dashboard">
                    <div class="box">
                        <div class="box-title">
                            <h2>Shipping Address</h2>
                        </div>
                        <div class="row">
                            <!-- Landmark/Area Input -->
                            <div class="col-sm-6">
                                <div class="box">
                                    <div class="box-title">
                                        <h3>Landmark/Area *</h3>
                                    </div>
                                    <div class="box-content">
                                        <input type="text" name="landmark" class="form-control form-control-sm" placeholder="Landmark">
                                    </div>
                                </div>
                            </div>

                            <!-- Town/City Input -->
                            <div class="col-sm-6">
                                <div class="box">
                                    <div class="box-title">
                                        <h3>Town/City *</h3>
                                    </div>
                                    <div class="box-content">
                                        <input type="text" name="town" class="form-control form-control-sm" placeholder="Town/City">
                                    </div>
                                </div>
                            </div>

                            <!-- State/Country Input -->
                            <div class="col-sm-6">
                                <div class="box">
                                    <div class="box-title">
                                        <h3>State/Country *</h3>
                                    </div>
                                    <div class="box-content">
                                        <input type="text" name="state" class="form-control form-control-sm" placeholder="State/Country">
                                    </div>
                                </div>
                            </div>

                            <!-- PIN Code Input -->
                            <div class="col-sm-6">
                                <div class="box">
                                    <div class="box-title">
                                        <h3>PIN *</h3>
                                    </div>
                                    <div class="box-content">
                                        <input type="text" name="pin" class="form-control form-control-sm" placeholder="PIN">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <br>
                        <button class="btn btn-primary text-center" id="add-address">Add Address</button>
                    </div>
                </div>
            </div>
        </div>



            <!-- Modal for Manage Addresses -->
            <div class="modal fade" id="manageAddressModal" tabindex="-1" aria-labelledby="manageAddressModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="manageAddressModalLabel">Manage Address</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="theme-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="modal-landmark">Landmark/Area *</label>
                                        <input type="text" class="form-control" id="modal-landmark" placeholder="Enter your Landmark or Area" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="modal-town">Town/City *</label>
                                        <input type="text" class="form-control" id="modal-town" placeholder="Enter your Town or City" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="modal-state">State/Country *</label>
                                        <input type="text" class="form-control" id="modal-state" placeholder="Enter your State or Country" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="modal-zip">PIN *</label>
                                        <input type="text" class="form-control" id="modal-zip" placeholder="Enter your ZIP or Postal Code" required>
                                    </div>
                                    <div class="col-md-12 d-flex justify-content-center">
                                        <button class="btn btn-sm btn-solid" type="submit">Save Address</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Book End -->
              
            <!-- My_order Section start-->
            <div id="my_order" class="col-lg-9 section" style="display: none; overflow: hidden;">
                <div class="dashboard-right">
                    <div class="dashboard">
                        <div class="page-title">
                            <h2>My Order</h2>
                        </div>
                        <div class="welcome-msg">


                            <div class="cart-section order-history section-b-space">      
                                <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                    <table class="table cart-table table-responsive-xs" style="table-layout: fixed; width: 100%;">
                                    <thead>
                                        <tr class="table-head">
                                            <th scope="col">Product</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Total Price</th>
                                            <th scope="col">Details</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <?php
                                    
                                    if ($loggedIn) {
                                        $customer_Id = $_SESSION['customerId'];

 
                                        $customerOrders = $crud->Read("customers_order", "`customer_Id` = '$customer_Id'");

                                        if ($customerOrders && !empty($customerOrders)) {

                                            foreach ($customerOrders as $order) {
                                                $productId = $order['product_id'];

                                                $productDetails = $crud->Read("product_details", "`product_id` = '$productId'");
           
                                                $productName = $productDetails ? $productDetails[0]['product_name'] : 'Unknown Product';
                                                $productImage = $productDetails ? $productDetails[0]['img1'] : 'no image'; 
                                    ?>
                                    <tbody>
                                        <!-- Product Row -->
                                        <tr>
                                            <td>
                                                <a href="#"><img src="admin/<?php echo htmlspecialchars($productImage); ?>" alt="<?php echo htmlspecialchars($productName); ?>"></a>
                                            </td>
                                            <td>
                                                <a href="#">Order no: <span class="dark-data"><?php echo htmlspecialchars($order['orderId']); ?></span><br> 
                                                Product: <?php echo htmlspecialchars($productName); ?></a> <!-- Dynamic product name -->
                                                <div class="mobile-cart-content row">
                                                    <div class="col-xs-3">
                                                        <div class="qty-box">
                                                            <div class="input-group">
                                                                <input type="text" name="quantity" class="form-control input-number" value="1" disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h4 class="td-color"><?php echo htmlspecialchars('$' . number_format($order['seller_id'], 2)); ?></h4>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h2 class="td-color"><a href="#" class="icon"><i class="ti-close"></i></a></h2>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><h4><?php echo htmlspecialchars('Rs' . number_format($order['total_price'], 2)); ?></h4></td>
                                            <td>
                                                <!-- <span>Size: <?php echo htmlspecialchars($order['quantity']); ?>kg</span><br> -->
                                                <span>Quantity: <?php echo htmlspecialchars($order['quantity']); ?>kg</span>
                                            </td>
                                            <td>
                                                <div class="responsive-data">
                                                    <h4 class="price"><?php echo htmlspecialchars('Rs' . number_format($order['total_price'], 2)); ?></h4>
                                                    <span>Product: <?php echo htmlspecialchars($productName); ?></span> 
                                                    <span>Quantity: <?php echo htmlspecialchars($order['quantity']) . ' Kg'; ?></span>
                                                </div>
                                                <?php 
                                                  
                                                    $paymentStatus = $order['payment_status'];
                                                    if ($paymentStatus == 0) {
                                                        $paymentStatusText = "Pending";
                                                    } elseif ($paymentStatus == 1) {
                                                        $paymentStatusText = "Paid";
                                                    } elseif ($paymentStatus == 2) {
                                                        $paymentStatusText = "Failed";
                                                    } else {
                                                        $paymentStatusText = "Unknown";
                                                    }
                                                ?>
                                                <span class="dark-data"><?php echo htmlspecialchars($paymentStatusText); ?></span><br> 
                                                (<?php echo date("M d, Y", strtotime($order['order_date'])); ?>)
                                            </td>

                                        </tr>
                                    <?php
                                            }
                                        } else {
                                           
                                            echo '<tr><td colspan="5"><p>No orders yet.</p></td></tr>';
                                        }
                                    } else {
                                       
                                        echo '<tr><td colspan="5"><p>Please log in to view your orders.</p></td></tr>';
                                    }
                                    ?>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="row cart-buttons">
                            <div class="col-12 pull-right">
                                <a href="#" class="btn btn-solid btn-sm">Show All Orders</a>
                            </div>
                        </div>                              
                    </div>
                </div>
            </div>

            <!-- My_order End -->

            <!-- Wishlist start -->
            <div id="my-cart" class="col-lg-9 section" style="display: none;">
                <div class="dashboard-right">
                    <div class="dashboard">
                        <div class="page-title">
                            <h2>My Wishlist</h2>
                        </div>
                        <div class="wishlist-section section-b-space">

                            <table class="table cart-table table-responsive-xs">
                                <thead>
                                    <tr class="table-head">
                                        <th scope="col">Image</th>
                                        <th scope="col">Product Name</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Action</th>
                                        <th scope="col">Total</th>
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
                                    
                                    <!-- Product Row 1 -->
                                    <tr>
                                        <td>
                                            <a href="#"><img src="admin/<?php echo $productImage;?>" alt=""></a>
                                        </td>
                                        <td>
                                            <a href="#"><?php echo $productName;?></a>
                                            <div class="mobile-cart-content row">
                                                <div class="col-xs-3">
                                                    <div class="qty-box">
                                                        <div class="input-group">
                                                            <p>Quantity: <?php echo $quantity;?>kg</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-3">
                                                    <h2 class="td-color">Rs.<?php echo $product_price;?></h2>
                                                </div>
                                                <div class="col-xs-3">
                                                    <a href="javascript:void(0);"><i class="ti-trash" data-product-id="<?php echo $productId; ?>" id="delete-item" style="color: red;font-size: 18px"></i></a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h2>Rs.<?php echo $product_price;?></h2>
                                        </td>
                                        <td>
                                            <?php echo $quantity;?>
                                        </td>
                                        <td><a href="javascript:void(0);"><i class="ti-trash" id="delete-item" data-product-id="<?php echo $productId; ?>" style="color: red;font-size: 18px"></i></a>
                                        </td>
                                        <td>
                                            <h2 class="td-color">Rs.<?php echo $calculatedTotalPrice;?></h2>
                                        </td>
                                    </tr>

                                    <!-- Product Row 2 -->
                                    
                                </tbody>
                                <?php
                                    }
                                }
                                } else {
                                    echo "<tr><td colspan='6'>No products in your cart.</td></tr>";
                                }
                                ?>
                            </table>
                            <table class="table cart-table table-responsive-md">
                                <tfoot>
                                    <tr>
                                        <td>Total Price :</td>
                                        <td>
                                            <h2>Rs.<?php echo number_format($totalCartPrice, 2); ?></h2>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="row cart-buttons">
                                <div class="col-6"><a href="index" class="btn btn-solid">Continue Shopping</a></div>
                                <!-- Hide this button if the cart is empty -->
                                <?php if ($cartItems && count($cartItems) > 0) { ?>
                                    <div class="col-6"><a href="checkout" id="proceed" class="btn btn-solid">Proceed to Order</a></div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Wishlist End -->

            <!-- My account start -->
            <div id="my_account" class="col-lg-9 section" style="display: none;">
                <div class="dashboard-right">
                    <div class="dashboard">
                        <div class="page-title">
                            <h2>My Account</h2></div>
                        <div class="welcome-msg">
                        <div class="contact-page register-page">
                            <h3 class="title pt-0">PERSONAL DETAIL</h3>
                            <form class="theme-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="name">First Name</label>
                                        <input type="text" class="form-control" id="name" placeholder="Enter Your name" required="">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email">Last Name</label>
                                        <input type="text" class="form-control" id="last-name" placeholder="Email" required="">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="review">Phone number</label>
                                        <input type="text" class="form-control" placeholder="Enter your number" required="">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email">Email</label>
                                        <input type="text" class="form-control"  placeholder="Email" required="">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="review">Write Your Message</label>
                                        <textarea class="form-control mb-0" placeholder="Write Your Message" id="exampleFormControlTextarea1" rows="6"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                                  
                                    
                        


                        <!-- address section start -->
                        <section class="contact-page register-page section-b-space">                           
                                <h3 class="title pt-0">SHIPPING ADDRESS</h3>
                                <form class="theme-form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="name">flat / plot</label>
                                            <input type="text" class="form-control" id="home-ploat" placeholder="company name" required="">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="name">Address *</label>
                                            <input type="text" class="form-control" id="address-two" placeholder="Address" required="">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="email">Zip Code *</label>
                                            <input type="text" class="form-control" id="zip-code" placeholder="zip-code" required="">
                                        </div>
                                        <div class="col-md-6 select_input">
                                            <label for="review">Country *</label>
                                            <select class="form-control" size="1">
                                                <option value="India">India</option>
                                                <option value="UAE">UAE</option>
                                                <option value="U.K">U.K</option>
                                                <option value="US">US</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="review">City *</label>
                                            <input type="text" class="form-control" id="city" placeholder="City" required="">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="review">Region/State *</label>
                                            <input type="text" class="form-control" id="region-state" placeholder="Region/state" required="">
                                        </div>
                                        <div class="col-md-12">
                                            <button class="btn btn-sm btn-solid" type="submit">Save setting</button>
                                        </div>
                                    </div>
                                </form>                                   
                         </section>
                        </div>
                        <!-- Content here... -->
                    </div>
                </div>
            </div> 
            <!-- My account End -->
            
            <!-- Change password start -->
            <div id="change_password" class="col-lg-9 section" style="display: none;">
                <div class="dashboard-right">
                    <div class="dashboard">
                        <div class="page-title">
                            <h2>Forget Password</h2>
                        </div>
                        <div class="welcome-msg">
                            <div class="pwd-page section-b-space">
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-6">
                                            <h2>Forget Your Password</h2>
                                            <form class="theme-form">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="email" class="form-label">Enter Your Email</label>
                                                        <input type="email" id="email" class="form-control" placeholder="Enter Your Email" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 text-center mt-3">
                                                        <a href="#" class="btn btn-solid">Submit</a>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content here... -->
                    </div>
                </div>
            </div>

            <!-- Change password End -->
        </div>
    </div>
</section>



<style>

.dashboard-left {
    display: block;
    transition: all 0.3s ease;
    visibility: visible;
}

@media (max-width: 767px) {
    .dashboard-left {
        display: none;
        visibility: hidden;
    }

    .dashboard-left.show-sidebar {
        display: block;
        visibility: visible;
    }
    
    .popup-btn {
        display: block;
        cursor: pointer;
    }
    
    .account-sidebar {
        display: flex;
        justify-content: flex-start;
    }
}

.filter-back {
    display: block;
    cursor: pointer;
}
</style>



<!-- section end -->



<!-- footer section start -->
<?php
include("include/footer.php");
?>
<!-- footer section end -->

<?php
include("include/modals.php");
?>
<!-- Add to cart bar -->

<!-- Include SweetAlert2 CSS and JS -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.1/dist/sweetalert2.min.js"></script>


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
// Function to hide the sidebar when a menu item is clicked
function hideSidebar() {
    var sidebar = document.querySelector('.dashboard-left');
    sidebar.classList.remove('show-sidebar'); 
}

function toggleSidebar() {
    var sidebar = document.querySelector('.dashboard-left');
    sidebar.classList.toggle('show-sidebar'); 
}

function showSection(section) {
    console.log('Showing section:', section);
}

function logout() {
    console.log('Logging out...');

}
</script>

<script>
    function showSection(sectionId) {
      
        const sections = document.querySelectorAll('.section');
        sections.forEach(function(section) {
            section.style.display = 'none';
        });

 
        const sectionToShow = document.getElementById(sectionId);
        if (sectionToShow) {
            sectionToShow.style.display = 'block';
        }
    }

   
    document.addEventListener('DOMContentLoaded', function() {
        showSection('Account_Info');
    });
</script>
<script>
    $(document).ready(function () {

    $.ajax({
        url: 'xhr/fetch-customer-details',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.status === 'success') {
                var customer = response.data;
                $('.name-display').text(customer.customer_name);
                $('.phone-display').text(customer.customer_phone);
                $('.email-display').text(customer.customer_email);
                
         
                if (customer.customer_address) {
                    $('.address-display').text(customer.customer_address);
                    $('.address-edit').val(customer.customer_address);
                } else {
                    $('.address-display').text('Address not yet added.');
                    $('.address-edit').attr('placeholder', 'Enter your address...');
                }

                $('.name-edit').val(customer.customer_name);
                $('.phone-edit').val(customer.customer_phone);
                $('.email-edit').val(customer.customer_email);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error fetching customer data: ' + response.message
                });
            }
        }
    });

   
    $('.edit-btn').on('click', function () {
        var boxContent = $(this).closest('.box').find('.box-content');
        var nameDisplay = boxContent.find('.name-display, .phone-display, .email-display, .address-display');
        var nameEdit = boxContent.find('.name-edit, .phone-edit, .email-edit, .address-edit');
        var saveBtn = boxContent.find('.save-btn');
        
        // Toggle visibility
        nameDisplay.toggle();
        nameEdit.toggle();
        saveBtn.toggle();
    });

  
    $('.save-btn').on('click', function () {
        var boxContent = $(this).closest('.box').find('.box-content');
        var nameDisplay = boxContent.find('.name-display, .phone-display, .email-display, .address-display');
        var nameEdit = boxContent.find('.name-edit, .phone-edit, .email-edit, .address-edit');
        var saveBtn = boxContent.find('.save-btn');

        var newValue = nameEdit.val();
        var field = $(this).closest('.box').find('.edit-btn').data('field'); 

        $.ajax({
            url: 'xhr/update-customer-details',
            type: 'POST',
            dataType: 'json',
            data: {
                field: field, 
                value: newValue
            },
            success: function (response) {
                if (response.status === 'success') {
                    nameDisplay.text(newValue);
                    nameDisplay.show();
                    nameEdit.hide();
                    saveBtn.hide();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: field.replace('_', ' ') + ' has been updated successfully.'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating data: ' + (response.message || 'Unknown error')
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating. Please try again.'
                });
            }
        });
    });
});

</script>
<script type="text/javascript">
    $(document).ready(function () {

    $("#add-address").on("click", function () {

        var landmark = $("input[name='landmark']").val();
        var town = $("input[name='town']").val();
        var state = $("input[name='state']").val();
        var pin = $("input[name='pin']").val();
        
        // Validate fields
        if (landmark == '' || town == '' || state == '' || pin == '') {
            $("#formErrorMessage").html("Please complete all the address fields.");
            return;
        }


        $("#formErrorMessage").html("");  

        var formData = new FormData();
        formData.append('landmark', landmark);
        formData.append('town', town);
        formData.append('state', state);
        formData.append('pin', pin);

        $.ajax({
            type: "POST",
            processData: false,
            contentType: false,
            cache: false,
            dataType: "json",  
            url: "xhr/add-address", 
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
                        title: 'Address added successfully!',
                        showConfirmButton: true,
                        timer: 2000
                    }).then(function () {
                        
                        location.reload();  
                    });
                } else if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Address addition failed',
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
                    text: 'Something went wrong while adding the address.'
                });
            },
            complete: function () {
                $("#payButton").prop("disabled", false);  
            }
        });
    });

});

</script>
    <?php
} else {

    header("Location: login");
    exit();
}?>
</body>

</html>
