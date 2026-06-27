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
                    <h2>forget password</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">forget password</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->


<!--section start-->
<section class="pwd-page section-b-space" id="display-email">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h2>Forget Your Password</h2>
                <form class="theme-form" id="email-form">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="email" id="email" class="form-control" placeholder="Enter Your Email" required>
                        </div>
                    </div>
                    <p id="email-error" style="color: red;"></p>
                    <button type="submit" id="check-user" class="btn btn-solid">Submit</button>
                </form>
            </div>
        </div>
    </div>
</section>
<section class="pwd-page section-b-space" id="create-password" style="display: none;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h2>Create Password</h2>
                <form class="theme-form" id="password-form">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" class="form-control" id="user-id" placeholder="Enter New Password" readonly="">
                            <input type="text" class="form-control" id="newPassword" placeholder="Enter New Password" >
                            <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm New Password" >
                        </div>
                    </div>
                    <p id="formErrorMessage" style="color: red"></p>
                    <button type="submit" id="change-password" class="btn btn-solid">Submit</button>
                </form>
            </div>
        </div>
    </div>
</section>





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
<script src="admin/plugins/sweetalert/sweetalert.min.js"></script>
<!-- modal js-->
<script src="assets/js/modal.js" ></script>
<script type="text/javascript">
    $(document).ready(function () {

    // Handle form submission
    $('#email-form').on('submit', function (e) {
        e.preventDefault(); 
        
        var email = $('#email').val(); 

        $.ajax({
            url: 'xhr/check-user-mail',
            type: 'POST',
            dataType: "json",
            data: { email: email },
            success: function (response) {
                
                $('#email-error').text('').css('color', ''); 
                $('#create-password').hide(); 

                if (response.status === 'invalid') {
                    $('#email-error').text('Invalid Email address').css('color', 'red');
                    $("#check-user").prop("disabled", true);  
                } else if (response.status === 'exists') {
                    $('#email-error').text('Email already exists').css('color', 'red');
                    $("#check-user").prop("disabled", true);
                    
                    $('#display-email').hide(); 
                    $('#user-id').val(response.userId);  
                    $('#create-password').show();  
                } else if (response.status === 'notfound') {
                    $('#email-error').text('Email not found').css('color', 'red');
                    $("#check-user").prop("disabled", true);  
                } else {
                    $("#check-user").prop("disabled", false); 
                    $('#email-error').text('').css('color', '');  
                    $('#create-password').show(); 
                    $('#check-email').hide();
                }
            }
        });
    });

    $('#email').on('input blur', function () {
        var email = $(this).val(); 

        if (email !== "") {
            $('#email-error').text('').css('color', ''); 
            $.ajax({
                url: 'xhr/check-customer-mail', 
                type: 'POST',
                dataType: "json",
                data: { email: email },
                success: function (response) {
                    
                    if (response.status === 'invalid') {
                        $('#email-error').text('Invalid Email address').css('color', 'red');
                        $("#check-user").prop("disabled", true); 
                    } else if (response.status === 'exists') {
                        $('#email-error').text('Email already exists').css('color', 'red');
                        $("#check-user").prop("disabled", true);
                        
                        $('#display-email').hide(); 
                        $('#user-id').val(response.userId);  
                        $('#create-password').show(); n
                    } else if (response.status === 'notfound') {
                        $('#email-error').text('Email not found').css('color', 'red');
                        $("#check-user").prop("disabled", true); 
                    } else {
                        $('#email-error').text('').css('color', '');  
                        $("#check-user").prop("disabled", false); 
                    }
                }
            });
        } else {
           
            $('#email-error').text('Email is required').css('color', 'red');
            $("#check-user").prop("disabled", true);  
        }
    });
});

</script>
<script type="text/javascript">
    $(function () {
        $('#password-form').on('submit', function (e) {
            e.preventDefault(); 

            var userId = $("#user-id").val();
            var newPassword = $("#newPassword").val();
            var confirmPassword = $("#confirmPassword").val();

            if (userId === "" || userId === null || newPassword === "" || newPassword === null || confirmPassword === "" || confirmPassword === null) {
                $("#formErrorMessage").html("Fill all the details to continue...");
                return; 
            }

            if (newPassword !== confirmPassword) {
                $("#formErrorMessage").html("New Password and Confirm Password do not match.");
                return; 
            }

            $("#formErrorMessage").html("");

            $("#change-password").css("display", "none"); 
            var formData = {
                'userId': userId,
                'newPassword': newPassword,
                'confirmPassword': confirmPassword
            };

            $.ajax({
                type: "POST",
                dataType: "json",
                url: "xhr/change-customer-password",  // Make sure this path matches the PHP file
                data: formData,
                success: function(response) {
                    if (response.successMessage) {
                        // Success - Show message and reload the page
                        swal("Success!", response.successMessage + " Reloading", "success");

                        setTimeout(function () {
                            window.location.reload(); 
                        }, 3000);
                    } else if (response.errorMessage) {
                        // Error - Show error message
                        swal("Error!", response.errorMessage, "error");
                        
                        // If the error message indicates email is not verified, redirect to login
                        if (response.redirectTo) {
                            setTimeout(function () {
                                window.location.href = response.redirectTo; // Redirect to login page
                            }, 2000); // Wait for 2 seconds before redirecting
                        }

                        // Reset button visibility
                        $("#change-password-dummy").css("display", "none"); 
                        $("#change-password").css("display", "inline-block");
                    }
                },
                error: function(error) {
                    // General error handler for AJAX failure
                    swal("Error!", "Something went wrong", "error");

                    // Reset button visibility
                    $("#change-password-dummy").css("display", "none");  
                    $("#change-password").css("display", "inline-block");
                }
            });
        });
    });
</script>



</body>

</html>
