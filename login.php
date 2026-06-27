<?php include("include/head.php");?>
<?php
if (isset($_SESSION['customerId'])) {

    // If return URL exists, go there
    if (isset($_GET['return']) && !empty($_GET['return'])) {
        $return = $_GET['return'];

        // If it's a full URL just redirect
        if (preg_match('/^https?:\/\//', $return)) {
            header("Location: $return");
            exit;
        }

        // Otherwise redirect inside project
        header("Location: /ecom/" . ltrim($return, '/'));
        exit;
    }

    // Default redirect when no return URL
    header("Location: /ecom/index");
    exit;
}
?>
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
                    <h2>CUSTOMER'S LOGIN</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">login</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->


<!--section start-->
<section class="login-page section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h3 class="title">Login</h3>
                <p style="color: red"><?php if (isset($_SESSION['errorLogin'])) {
                  echo $_SESSION['errorLogin'];
                  unset($_SESSION['errorLogin']);

                  } 
                      
                  ?>
                    
                </p>
                <div class="theme-card">
                    <?php
                        $returnUrl = isset($_GET['return']) ? $_GET['return'] : "../../index";
                        ?>
                    <form class="theme-form" action="admin/session/user-session" method="post">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" class="form-control" placeholder="Email" name="email" required="">
                            <input type="hidden" name="return_url" value="<?php echo isset($_GET['return']) ? $_GET['return'] : 'index'; ?>">

                        </div>
                        <div class="form-group">
                            <label for="review">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Enter your password" required="">
                        </div>
                         <div class="form-actions">
                            <button type="submit" class="btn btn-solid">Login</button>
                            <span>or</span>
                            <a href="customer-forgot-password" class="forgot-password">Forgot password?</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 right-login">
                <h3 class="title">New Customer</h3>
                <div class="theme-card authentication-right">
                    <h6 class="title-font">Create A Account</h6>
                    <p>Sign up for a free account at our store. Registration is quick and easy. It allows you to be able to order from our shop. To start shopping click register.</p><a href="customer-registration" class="btn btn-solid">Create an Account</a></div>
            </div>
        </div>
    </div>
</section>
<!--Section ends-->

<style type="text/css">
 
.form-actions {
    display: flex;
    align-items: center;
    gap: 10px; 
    justify-content: center; 
  
}



</style>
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

<script>
    function openSearch() {
        document.getElementById("search-overlay").style.display = "block";
    }

    function closeSearch() {
        document.getElementById("search-overlay").style.display = "none";
    }
</script>

</body>

</html>

