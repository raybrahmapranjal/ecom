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
                    <h2>dashboard</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">dashboard</li>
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
                            <li><a href="javascript:void(0)" onclick="showSection('Address_book'); hideSidebar();">Address Book</a></li>
                            <li><a href="javascript:void(0)" onclick="showSection('my_order'); hideSidebar();">My Orders</a></li>
                            <li><a href="javascript:void(0)" onclick="showSection('wishlist'); hideSidebar();">My Wishlist</a></li>
                            <li><a href="javascript:void(0)" onclick="showSection('my_account'); hideSidebar();">My Account</a></li>
                            <li><a href="javascript:void(0)" onclick="showSection('change_password'); hideSidebar();">Change Password</a></li>
                            <li class="last"><a href="javascript:void(0)" onclick="logout(); hideSidebar();">Log Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Account Info Start -->
            <div id="Account_Info" class="col-lg-9 section" style="display: none;">
                <div class="dashboard-right">
                    <div class="dashboard">
                        <div class="page-title">
                            <h2>My Dashboard</h2>
                        </div>
                        <div class="welcome-msg">
                            <p>Hello, MARK JECNO!</p>
                            <p>From your My Account Dashboard you have the ability to view a snapshot of your recent account activity and update your account information. Select a link below to view or edit information.</p>
                        </div>
                        <div class="box-account box-info">
                            <div class="box-head">
                                <h2>Account Information</h2>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>First Name</h3><a href="#">Edit</a>
                                        </div>
                                        <div class="box-content">
                                            <h6>MARK</h6>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Last Name</h3><a href="#">Edit</a>
                                        </div>
                                        <div class="box-content">
                                        <h6>JECNO</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Phone Number</h3><a href="#">Edit</a>
                                        </div>
                                        <div class="box-content">
                                        <h6>0123456789</h6>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Email</h3><a href="#">Edit</a>
                                        </div>
                                        <div class="box-content">
                                        <h6>mark@yahoo</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Account Info End -->
            <!-- Address Book Section -->
            <div id="Address_book" class="col-lg-9 section" style="display: block;">
                <div class="dashboard-right">
                    <div class="dashboard">
                        <div class="box">
                            <div class="box-title">
                                <h2>Billing Address</h2>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#manageAddressModal">Manage Address</a>
                            </div>
                            <div class="row">
                                <!-- You can uncomment this section if you want placeholder text to show by default in the future -->
                                <!--
                                <div class="col-sm-6">
                                    <h6>Landmark/Area *</h6>
                                    <address>You have not set a default billing address.</address>
                                </div>
                                <div class="col-sm-6">
                                    <h6>Town/City *</h6>
                                    <address>You have not set a default shipping address.</address>
                                </div>
                                <div class="col-sm-6">
                                    <h6>State/Country *</h6>
                                    <address>You have not set a default shipping address.</address>
                                </div>
                                <div class="col-sm-6">
                                    <h6>PIN *</h6>
                                    <address>You have not set a default shipping address.</address>
                                </div>
                                -->
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Landmark/Area *</h3>
                                        </div>
                                        <div class="box-content">
                                            <h6>MARK</h6> <!-- Placeholder or dynamic data -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>Town/City *</h3>
                                        </div>
                                        <div class="box-content">
                                            <h6>JECNO</h6> <!-- Placeholder or dynamic data -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>State/Country *</h3>
                                        </div>
                                        <div class="box-content">
                                            <h6>0123456789</h6> <!-- Placeholder or dynamic data -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="box">
                                        <div class="box-title">
                                            <h3>PIN *</h3>
                                        </div>
                                        <div class="box-content">
                                            <h6>mark@yahoo</h6> <!-- Placeholder or dynamic data -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <!-- Uncomment this section if you want to provide the form in the future for adding/editing addresses -->
                        <!--
                        <h3 class="title pt-0">BILLING ADDRESS</h3>
                        <form class="theme-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="name">Landmark/Area *</label>
                                    <input type="text" class="form-control" id="home-plot" placeholder="Street address" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="name">Town/City *</label>
                                    <input type="text" class="form-control" id="address-two" placeholder="City" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="review">State/Country *</label>
                                    <input type="text" class="form-control" id="region-state" placeholder="State/Country" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email">PIN *</label>
                                    <input type="text" class="form-control" id="zip-code" placeholder="ZIP Code" required>
                                </div>
                                <br>
                                <div class="col-md-8">
                                    <button class="btn btn-sm btn-solid" type="submit">Save Settings</button>
                                </div>
                            </div>
                        </form>
                        -->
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
                                <table class="table cart-table table-responsive-xs">
                                    <thead>
                                        <tr class="table-head">
                                            <th scope="col">Product</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Price</th>
                                            <th scope="col">Details</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Product Row 1 -->
                                        <tr>
                                            <td>
                                                <a href="#"><img src="assets/images/product/1.jpg" alt="Cotton Shirt"></a>
                                            </td>
                                            <td>
                                                <a href="#">Order no: <span class="dark-data">15454841</span><br> Cotton Shirt</a>
                                                <div class="mobile-cart-content row">
                                                    <div class="col-xs-3">
                                                        <div class="qty-box">
                                                            <div class="input-group">
                                                                <input type="text" name="quantity" class="form-control input-number" value="1">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h4 class="td-color">$63.00</h4>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h2 class="td-color"><a href="#" class="icon"><i class="ti-close"></i></a></h2>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><h4>$63.00</h4></td>
                                            <td>
                                                <span>Size: L</span><br>
                                                <span>Quantity: 1</span>
                                            </td>
                                            <td>
                                                <div class="responsive-data">
                                                    <h4 class="price">$63.00</h4>
                                                    <span>Size: L</span> | <span>Quantity: 1</span>
                                                </div>
                                                <span class="dark-data">Delivered</span> </br> (Jul 01, 2019)
                                            </td>
                                        </tr>

                                        <!-- Product Row 2 -->
                                        <tr>
                                            <td>
                                                <a href="#"><img src="assets/images/product/6.jpg" alt="Cotton Shirt"></a>
                                            </td>
                                            <td>
                                                <a href="#">Order no: <span class="dark-data">15454841</span><br> Cotton Shirt</a>
                                                <div class="mobile-cart-content row">
                                                    <div class="col-xs-3">
                                                        <div class="qty-box">
                                                            <div class="input-group">
                                                                <input type="text" name="quantity" class="form-control input-number" value="1">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h4 class="td-color">$63.00</h4>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h2 class="td-color"><a href="#" class="icon"><i class="ti-close"></i></a></h2>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><h4>$63.00</h4></td>
                                            <td>
                                                <span>Size: L</span><br>
                                                <span>Quantity: 1</span>
                                            </td>
                                            <td>
                                                <div class="responsive-data">
                                                    <h4 class="price">$63.00</h4>
                                                    <span>Size: L</span> | <span>Quantity: 1</span>
                                                </div>
                                                <span class="dark-data">Delivered</span></br>(Jul 01, 2019)
                                            </td>
                                        </tr>

                                        <!-- Product Row 3 -->
                                        <tr>
                                            <td>
                                                <a href="#"><img src="assets/images/product/27.jpg" alt="Cotton Shirt"></a>
                                            </td>
                                            <td>
                                                <a href="#">Order no: <span class="dark-data">15454841</span><br> Cotton Shirt</a>
                                                <div class="mobile-cart-content row">
                                                    <div class="col-xs-3">
                                                        <div class="qty-box">
                                                            <div class="input-group">
                                                                <input type="text" name="quantity" class="form-control input-number" value="1">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h4 class="td-color">$63.00</h4>
                                                    </div>
                                                    <div class="col-xs-3">
                                                        <h2 class="td-color"><a href="#" class="icon"><i class="ti-close"></i></a></h2>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><h4>$63.00</h4></td>
                                            <td>
                                                <span>Size: L</span><br>
                                                <span>Quantity: 1</span>
                                            </td>
                                            <td>
                                                <div class="responsive-data">
                                                    <h4 class="price">$63.00</h4>
                                                    <span>Size: L</span> | <span>Quantity: 1</span>
                                                </div>
                                                <span class="dark-data">Delivered</span></br>(Jul 01, 2019)
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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
            <div id="wishlist" class="col-lg-9 section" style="display: none;">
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
                                        <th scope="col">Availability</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Product Row 1 -->
                                    <tr>
                                        <td>
                                            <a href="#"><img src="assets/images/product/1.jpg" alt="Cotton Shirt" class="img-fluid"></a>
                                        </td>
                                        <td>
                                            <a href="#">Cotton Shirt</a>
                                            <div class="mobile-cart-content row">
                                                <div class="col-xs-3">
                                                    <p>In stock</p>
                                                </div>
                                                <div class="col-xs-3">
                                                    <h2 class="td-color">$63.00</h2>
                                                </div>
                                                <div class="col-xs-3">
                                                    <h2 class="td-color">
                                                        <a href="#" class="icon me-1"><i class="ti-close"></i></a>
                                                        <a href="#" class="cart"><i class="ti-shopping-cart"></i></a>
                                                    </h2>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h2>$63.00</h2>
                                        </td>
                                        <td>
                                            <p>In stock</p>
                                        </td>
                                        <td>
                                            <a href="#" class="icon me-3"><i class="ti-close"></i></a>
                                            <a href="#" class="cart"><i class="ti-shopping-cart"></i></a>
                                        </td>
                                    </tr>

                                    <!-- Product Row 2 -->
                                    <tr>
                                        <td>
                                            <a href="#"><img src="assets/images/product/2.jpg" alt="Cotton Shirt" class="img-fluid"></a>
                                        </td>
                                        <td>
                                            <a href="#">Cotton Shirt</a>
                                            <div class="mobile-cart-content row">
                                                <div class="col-xs-3">
                                                    <p>In stock</p>
                                                </div>
                                                <div class="col-xs-3">
                                                    <h2 class="td-color">$63.00</h2>
                                                </div>
                                                <div class="col-xs-3">
                                                    <h2 class="td-color">
                                                        <a href="#" class="icon me-1"><i class="ti-close"></i></a>
                                                        <a href="#" class="cart"><i class="ti-shopping-cart"></i></a>
                                                    </h2>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h2>$63.00</h2>
                                        </td>
                                        <td>
                                            <p>In stock</p>
                                        </td>
                                        <td>
                                            <a href="#" class="icon me-3"><i class="ti-close"></i></a>
                                            <a href="#" class="cart"><i class="ti-shopping-cart"></i></a>
                                        </td>
                                    </tr>

                                    <!-- Product Row 3 -->
                                    <tr>
                                        <td>
                                            <a href="#"><img src="assets/images/product/3.jpg" alt="Cotton Shirt" class="img-fluid"></a>
                                        </td>
                                        <td>
                                            <a href="#">Cotton Shirt</a>
                                            <div class="mobile-cart-content row">
                                                <div class="col-xs-3">
                                                    <p>In stock</p>
                                                </div>
                                                <div class="col-xs-3">
                                                    <h2 class="td-color">$63.00</h2>
                                                </div>
                                                <div class="col-xs-3">
                                                    <h2 class="td-color">
                                                        <a href="#" class="icon me-1"><i class="ti-close"></i></a>
                                                        <a href="#" class="cart"><i class="ti-shopping-cart"></i></a>
                                                    </h2>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h2>$63.00</h2>
                                        </td>
                                        <td>
                                            <p>In stock</p>
                                        </td>
                                        <td>
                                            <a href="#" class="icon me-3"><i class="ti-close"></i></a>
                                            <a href="#" class="cart"><i class="ti-shopping-cart"></i></a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row cart-buttons">
                                <div class="col-6">
                                    <a href="#" class="btn btn-solid">Continue Shopping</a>
                                </div>
                                <div class="col-6 text-right">
                                    <a href="#" class="btn btn-solid">Proceed to Checkout</a>
                                </div>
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

<script>
// Function to hide the sidebar when a menu item is clicked
function hideSidebar() {
    var sidebar = document.querySelector('.dashboard-left');
    sidebar.classList.remove('show-sidebar'); // Remove class that shows the sidebar
}

// Function to toggle the sidebar visibility on mobile
function toggleSidebar() {
    var sidebar = document.querySelector('.dashboard-left');
    sidebar.classList.toggle('show-sidebar'); // Toggle the class to show/hide the sidebar
}

// Show section (you can add logic to change sections)
function showSection(section) {
    console.log('Showing section:', section); // Replace with your actual section handling code
}

// Example logout function (you can adjust this based on your logout logic)
function logout() {
    console.log('Logging out...');
    // Add your logout functionality here
}
</script>

<style>
/* Add a mobile-friendly responsive sidebar */
.dashboard-left {
    display: block;
    transition: all 0.3s ease;
    visibility: visible;
}

@media (max-width: 767px) {
    .dashboard-left {
        display: none; /* Hide sidebar on mobile by default */
        visibility: hidden;
    }

    /* Add styles to show the sidebar when toggled */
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
<!-- <div id="cart_side" class="add_to_cart right">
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
                        <a href="#">
                            <img alt="" class="me-3" src="assets/images/product/1.jpg">
                        </a>
                        <div class="media-body">
                            <a href="#">
                                <h4>item name</h4>
                            </a>
                            <h4>
                                <span>1 x $ 299.00</span>
                            </h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="#">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="#">
                            <img alt="" class="me-3" src="assets/images/product/2.jpg">
                        </a>
                        <div class="media-body">
                            <a href="#">
                                <h4>item name</h4>
                            </a>
                            <h4>
                                <span>1 x $ 299.00</span>
                            </h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="#">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="#"><img alt="" class="me-3" src="assets/images/product/3.jpg"></a>
                        <div class="media-body">
                            <a href="#"><h4>item name</h4></a>
                            <h4><span>1 x $ 299.00</span></h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="#">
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
                        <a href="#">
                            <img alt="" class="me-3" src="assets/images/product/1.jpg">
                        </a>
                        <div class="media-body">
                            <a href="#">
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
                        <a href="#">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="#">
                            <img alt="" class="me-3" src="assets/images/product/2.jpg">
                        </a>
                        <div class="media-body">
                            <a href="#">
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
                        <a href="#">
                            <i class="ti-trash" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="media">
                        <a href="#"><img alt="" class="me-3" src="assets/images/product/3.jpg"></a>
                        <div class="media-body">
                            <a href="#"><h4>item name</h4></a>
                            <h4>
                                <span>sm</span>
                                <span>, blue</span>
                            </h4>
                            <h4><span>$ 299.00</span></h4>
                        </div>
                    </div>
                    <div class="close-circle">
                        <a href="#">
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
                                    <a href="#">
                                        <img class="img-fluid  pro-img" src="assets/images/product/4.jpg" alt="">
                                    </a>
                                    <div class="media-body align-self-center text-center">
                                        <a href="#">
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
                                                        <img src="assets/images/product/1.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="#"><span>cotton top</span></a></h6>
                                                    <h4><span>$25</span></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-box col-sm-3 col-6">
                                            <div class="img-wrapper">
                                                <div class="front">
                                                    <a href="product-page.html">
                                                        <img src="assets/images/product/6.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="#"><span>cotton top</span></a></h6>
                                                    <h4><span>$25</span></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-box col-sm-3 col-6">
                                            <div class="img-wrapper">
                                                <div class="front">
                                                    <a href="product-page.html">
                                                        <img src="assets/images/product/13.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="#"><span>cotton top</span></a></h6>
                                                    <h4><span>$25</span></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-box col-sm-3 col-6">
                                            <div class="img-wrapper">
                                                <div class="front">
                                                    <a href="product-page.html#">
                                                        <img src="assets/images/product/19.jpg" class="img-fluid  mb-1" alt="cotton top">
                                                    </a>
                                                </div>
                                                <div class="product-detail">
                                                    <h6><a href="#"><span>cotton top</span></a></h6>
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
                        <div class="quick-view-img"><img src="assets/images/product/14.jpg" alt="" class="img-fluid "></div>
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
                                <a href="cart.html" class="btn btn-solid">add to cart</a>
                                <a href="product-page.html" class="btn btn-solid">view detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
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
</a>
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
                    <li class="active"><a href="#" class="color3" ></a></li>
                    <li><a href="#" class="color4" ></a></li>
                    <li><a href="#" class="color5" ></a></li>
                    <li><a href="#" class="color6" ></a></li>
                    <li><a href="#" class="color7" ></a></li>
                    <li><a href="#" class="color8" ></a></li>
                    <li><a href="#" class="color9" ></a></li>
                    <li><a href="#" class="color10" ></a></li>
                    <li><a href="#" class="color11" ></a></li>
                    <li><a href="#" class="color12" ></a></li>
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
</div> -->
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

</body>

</html>
