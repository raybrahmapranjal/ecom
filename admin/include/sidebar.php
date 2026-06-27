<aside class="sidebar-wrapper" data-simplebar="true">
      <div class="sidebar-header">
        <a href="index"><div class="logo-icon">
          <img src="assets/images/logo-icon.png" class="logo-img" alt="" />
        </div>
        <div class="logo-name flex-grow-1">
          <h5 class="mb-0">E-com</h5>
        </div>
        
        <div class="sidebar-close">
          <span class="material-icons-outlined">close</span>
        </div></a>
      </div>
      <div class="sidebar-nav">
        <!--navigation-->
        <ul class="metismenu" id="sidenav">
          <li>
            <a href="index">
              <div class="parent-icon">
                <i class="material-icons-outlined">home</i>
              </div>
              <div class="menu-title">Dashboard</div>
            </a>
            
          </li>
          <?php
          if($userType=='admin')
          {
          ?>
          <li class="menu-label">Manage Website</li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">person</i>
              </div>
              <div class="menu-title">Banners</div>
            </a>
            <ul>
              <li>
                <a href="home-slider"
                  ><i class="material-icons-outlined">arrow_right</i>Home Slider</a
                >
              </li>
              <li>
                <a href="home-two-banners"
                  ><i class="material-icons-outlined">arrow_right</i>Home Banner</a
                >
              </li>
              <li>
                <a href="home-three-banners"
                  ><i class="material-icons-outlined">arrow_right</i>Home Banner Ads</a
                >
              </li>
               <li>
                <a href="vertical-banner"
                  ><i class="material-icons-outlined">arrow_right</i>Vertical Banner</a
                >
              </li>
              
            </ul>
          </li>
        <?php }?>
          <?php
          if($userType=='admin')
          {
          ?>
          <li class="menu-label">Manage Sellers/Farmers</li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">store</i>
              </div>
              <div class="menu-title">Sellers/Farmers</div>
            </a>
            <ul>
              <li>
                <a href="add-farmer-seller"
                  ><i class="material-icons-outlined">arrow_right</i>Manage Accounts</a
                >
              </li>
            </ul>
            <ul>
              <li>
                <a href="verify-seller-farmer"
                  ><i class="material-icons-outlined">arrow_right</i>Verify</a
                >
              </li>
            </ul>
          </li>
          <?php }?>
          <li class="menu-label">Manage Products</li>
          <?php
          if($userType=='admin')
          {
          ?>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">shopping_bag</i>
              </div>
              <div class="menu-title">Products</div>
            </a>
            <ul>
              <li>
                <a href="add-category"
                  ><i class="material-icons-outlined">arrow_right</i>Add
                  Category</a
                >
              </li>
              <li>
                <a href="select-product-category"
                  ><i class="material-icons-outlined">arrow_right</i>Add Products</a
                >
              </li>
              <li>
                <a href="view-all-products"
                  ><i class="material-icons-outlined">arrow_right</i
                  >View all Products</a
                >
              </li>
              <!-- <li>
                <a href="ecommerce-customer-details.html"
                  ><i class="material-icons-outlined">arrow_right</i>Customer
                  Details</a
                >
              </li>
              <li>
                <a href="ecommerce-orders.html"
                  ><i class="material-icons-outlined">arrow_right</i>Orders</a
                >
              </li>
              <li>
                <a href="ecommerce-order-details.html"
                  ><i class="material-icons-outlined">arrow_right</i>Order
                  Details</a
                >
              </li> -->
            </ul>
          </li>
          <?php }?>
          <?php
          if($userType=='Farmer' || $userType=='Seller')
          {
          ?>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">shopping_bag</i>
              </div>
              <div class="menu-title">Products</div>
            </a>
            <ul>
              
              <li>
                <a href="select-product-category"
                  ><i class="material-icons-outlined">arrow_right</i>Add My Products</a
                >
              </li>
              <li>
                <a href="view-my-products"
                  ><i class="material-icons-outlined">arrow_right</i
                  >View all Products</a
                >
              </li>
              <!-- <li>
                <a href="ecommerce-customer-details.html"
                  ><i class="material-icons-outlined">arrow_right</i>Customer
                  Details</a
                >
              </li>
              <li>
                <a href="ecommerce-orders.html"
                  ><i class="material-icons-outlined">arrow_right</i>Orders</a
                >
              </li>
              <li>
                <a href="ecommerce-order-details.html"
                  ><i class="material-icons-outlined">arrow_right</i>Order
                  Details</a
                >
              </li> -->
            </ul>
          </li>
        <?php }?>
        

        <?php 
        if($userType=='admin')
        {
        ?>
          <li class="menu-label">Manage Customers</li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">face_5</i>
              </div>
              <div class="menu-title">Customers</div>
            </a>
            <ul>
              <li>
                <a href="customer-details"
                  ><i class="material-icons-outlined">arrow_right</i>Customer Details</a
                >
              </li>
            </ul>
          </li>
        <?php }?>
          <li class="menu-label">Manage Orders</li>
          <?php 
          if($userType=='admin')
          {
          ?>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">card_giftcard</i>
              </div>
              <div class="menu-title">Orders</div>
            </a>
            <ul>
              <li>
                <a href="order-details"
                  ><i class="material-icons-outlined">arrow_right</i>Order Details</a
                >
              </li>
            </ul>
          </li>
          <?php }?>

          <?php 
          if($userType=='Farmer' || $userType=='Seller')
          {
          ?>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">card_giftcard</i>
              </div>
              <div class="menu-title">Orders</div>
            </a>
            <ul>
              <li>
                <a href="my-customer-orders"
                  ><i class="material-icons-outlined">arrow_right</i>Order Details</a
                >
              </li>
            </ul>
          </li>
        <?php }?>

          <?php
          if($userType=='admin')
          {
          ?>
          <li class="menu-label">Manage Carts</li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">shopping_cart</i>
              </div>
              <div class="menu-title">Carts</div>
            </a>
            <ul>
              <li>
                <a href="customers-cart"
                  ><i class="material-icons-outlined">arrow_right</i>Customers Cart</a
                >
              </li>
            </ul>
          </li>
        <?php }?>
        <?php 
          if($userType=='Farmer' || $userType=='Seller')
          {
          ?>
          <li class="menu-label">Manage Profile</li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">person</i>
              </div>
              <div class="menu-title">My profile</div>
            </a>
            <ul>
              <li>
                <a href="user-profile"
                  ><i class="material-icons-outlined">arrow_right</i>Profile</a
                >
              </li>
              <li>
                <a href="reset-password"
                  ><i class="material-icons-outlined">arrow_right</i>Change Password</a
                >
              </li>
              <li>
                <a href="session/seller-session-destroy"
                  ><i class="material-icons-outlined">arrow_right</i>Log Out</a
                >
              </li>
            </ul>
          </li>
        <?php }?>
        <?php 
          if($userType=='admin')
          {
            ?>
            <li class="menu-label">Manage Profile</li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon">
                <i class="material-icons-outlined">person</i>
              </div>
              <div class="menu-title">My profile</div>
            </a>
            <ul>
              <li>
                <a href="admin-profile"
                  ><i class="material-icons-outlined">arrow_right</i>Profile</a
                >
              </li>
              <li>
                <a href="reset-password"
                  ><i class="material-icons-outlined">arrow_right</i>Change Password</a
                >
              </li>
              <li>
                <a href="session/session-destroy"
                  ><i class="material-icons-outlined">arrow_right</i>Log Out</a
                >
              </li>
            </ul>
          </li>
        <?php }?>
          
        </ul>
        <!--end navigation-->
      </div>
    </aside>