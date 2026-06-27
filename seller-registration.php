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
                    <h2>seller-register</h2>
                </div>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">seller-register</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb End -->


<!--section start-->
<section class="register-page section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="title pt-0">create account</h3>
                <div class="theme-card">

                    <form class="theme-form" id="verify-mail-section">
                     <div class="row">
                        <!-- Email Section (Inline on large screens) -->
                        <div class="col-md-6 col-lg-6">
                           <label for="email">Email</label>
                           <input type="email" class="form-control" id="email" placeholder="Email" required="">
                           <p id="email-error" style="color: red; margin-top: -22px;"></p>
                           <button class="btn btn-solid w-auto" id="confirm-verify" style="margin-top: 20px">submit</button>
                        </div>
                        <!-- OTP Section (Inline on large screens) -->
                        <div class="col-md-6 col-lg-6" id="otp-section" style="display: none;">
                           <label for="otp">Enter OTP</label>
                           <input type="text" id="otp" class="form-control" placeholder="Enter OTP" required="">
                           <p id="timer" style="color: green; font-size: 14px;"></p>
                           <p id="otp-error" style="color: red;"></p>
                           <button id="verify-otp" class="btn btn-solid w-auto">Verify OTP</button>
                           <button id="resend-otp" class="btn btn-solid w-auto" style="display:none;">Resend OTP</button>
                        </div>
                     </div>
                  </form>
                  <!-- Registration Form (hidden until OTP is verified) -->
                  <form id="registration-form" style="display: none;" class="theme-form"  enctype="multipart/form-data">
                     <div class="row">
                            <div class="col-md-6">
                                <label for="email">Full Name</label>
                                <input type="text" class="form-control" id="fname" placeholder="Full Name" required="">
                            </div>
                            <div class="col-md-6">
                                <label for="review">Phone Number</label>
                                <input type="text" class="form-control" id="phone" placeholder="Phone Number" required="">
                                <p style="color: red;margin-top: -22px;" id="phone-error"></p>
                            </div>
                        </div>
                        <div class="row">
                            
                            <div class="col-md-6">
                                <label for="review">Password</label>
                                <input type="password" class="form-control" id="password"  placeholder="Create password" required="">
                            </div>
                            <div class="col-md-6">
                                <label for="email">company name</label>
                                <input type="text" class="form-control" id="company" placeholder="company name" required="">
                            </div>
                            
                        </div>
                         <div class="row">
                            <div class="col-md-6">
                                <label for="company">Seller/Farmer</label>
                                <select class="form-control" id="userType" required="">
                                    <option value="" disabled selected>Select</option>
                                    <option value="Farmer">Farmer</option>
                                    <option value="Seller">Seller</option>
                                    
                                </select>
                            </div>

                            
                        </div>
                        <div class="row">
                            <div class="col-md-10">
                                <label for="review">documents</label>
                               <input type="file" class="form-control" id="image_upload" accept=".pdf, .jpg, .jpeg, .png" placeholder="Upload PDF or Image" required>
                               
                            </div>
                             <div class="col-md-2">
                                <img id="responseImage" width="100px" height="100px">
                            </div>
                            <p id="formErrorMessage" style="color: red"></p>
                            <input type="button" id="add-seller" name="" value="create Account"class="btn btn-solid w-auto"></a>
                        </div>
                     
                  </form>


                </div>
            </div>
        </div>
    </div>
</section>
<!--Section ends-->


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
<script src="plugins/sweetalert/sweetalert.min.js"></script>
<!-- modal js-->
<script src="assets/js/modal.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- modal js-->
<script src="assets/js/modal.js" ></script>
    <script type="text/javascript">
    function previewImage(input, previewId) {
        var fileInput = input;
        var file = fileInput.files[0];
        var reader = new FileReader();
        var previewImage = document.getElementById(previewId);

        reader.onload = function (e) {
            previewImage.src = e.target.result;
        };

        reader.readAsDataURL(file);
    }

    document.getElementById('image_upload').addEventListener('change', function () {
        previewImage(this, 'responseImage');
    });

    // document.getElementById('upload-button2').addEventListener('change', function () {
    //     previewImage(this, 'chosen-image2');
    // });
</script>
<script type="text/javascript">
    $(document).ready(function () {

        var otpExpiryTime = 1 * 60; // OTP expiry time (1 minute)
        var otpSentTime = 0; // Timestamp when OTP is sent
        var timerInterval; // Timer interval for countdown

        // Email Validation
        $('#email').on('blur', function () {
            var email = $(this).val().trim();

            if (!email) {
                $('#email-error').text('Please enter an email address').css('color', 'red');
                return;
            }

            $.ajax({
                url: 'xhr/validate-seller-email',
                type: 'POST',
                data: { email: email },
                success: function (response) {
                    var jsonResponse = JSON.parse(response);
                    if (jsonResponse.status === 'invalid') {
                        $('#email-error').text('Invalid Email address').css('color', 'red');
                        $("#signup").prop("disabled", true);
                        $('#otp-section').hide();
                        $('#registration-form').hide();
                    } else if (jsonResponse.status === 'exists') {
                        $('#email-error').text('(Email exists but not verified. Kindly Check Your Mail For OTP)').css('color', 'red');
                        $("#signup").prop("disabled", true);
                        $('#otp-section').show();
                        $('#registration-form').hide();
                        $('#confirm-verify').hide();
                        sendOTP(email);
                        otpSentTime = Date.now();
                        startTimer();
                    } else if (jsonResponse.status === 'verified') {
                        $('#email-error').text('').css('color', '');
                        $("#signup").prop("disabled", false);
                        $('#registration-form').show();
                        $('#otp-section').hide();
                        $('#verify-mail-section').hide();
                        $('#confirm-verify').hide();
                    } else if (jsonResponse.status === 'notfound') {
                        $('#email-error').text('').css('color', '');
                        $("#signup").prop("disabled", false);
                        $('#otp-section').show();
                        $('#confirm-verify').hide();
                        sendOTP(email);
                        $('#registration-form').hide();
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log("AJAX Error:", textStatus, errorThrown);
                    alert('Error during email validation: ' + (textStatus + ": " + errorThrown));
                }
            });
        });

        // Start Timer for OTP Expiry
        function startTimer() {
            timerInterval = setInterval(function () {
                var remainingTime = otpExpiryTime - Math.floor((Date.now() - otpSentTime) / 1000);
                if (remainingTime <= 0) {
                    $('#timer').text('OTP expired');
                    $('#resend-otp').show();
                    clearInterval(timerInterval);
                } else {
                    var minutes = Math.floor(remainingTime / 60);
                    var seconds = remainingTime % 60;
                    $('#timer').text(`Time remaining: ${minutes}:${seconds < 10 ? '0' + seconds : seconds}`);
                }
            }, 1000);
        }

        // Resend OTP when clicked
        $('#resend-otp').on('click', function (event) {
            event.preventDefault();
            var email = $('#email').val();
            sendOTP(email);
        });

        // Send OTP to email
        function sendOTP(email) {
            $.ajax({
                type: "POST",
                url: "xhr/send-seller-otp",
                data: { email: email },
                success: function (response) {
                    var jsonResponse = JSON.parse(response);

                    if (jsonResponse.status === 'success') {
                        otpSentTime = Date.now();
                        startTimer();
                        $('#resend-otp').hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'OTP sent successfully',
                            text: jsonResponse.message
                        });
                    } else {
                        alert('Error sending OTP: ' + (jsonResponse.message || 'Unknown error'));
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log("AJAX Error:", textStatus, errorThrown);
                    alert('Error sending OTP: ' + (textStatus + ": " + errorThrown));
                }
            });
        }

        // OTP Verification
        $('#verify-otp').on('click', function (event) {
            event.preventDefault();
            var otp = $('#otp').val().trim();
            if (!otp) {
                $('#otp-error').text('Please enter the OTP').css('color', 'red');
                return;
            }

            $.ajax({
                type: "POST",
                url: "xhr/verify-seller-otp",
                data: { otp: otp },
                success: function (response) {
                    var jsonResponse = JSON.parse(response);

                    if (jsonResponse.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Email Verified',
                            text: jsonResponse.message
                        });

                        $('#registration-form').show();
                        $('#otp-section').hide();
                        $('#verify-mail-section').hide();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid OTP',
                            text: jsonResponse.message
                        }).then(() => {
                            location.reload();
                        });
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log("AJAX Error:", textStatus, errorThrown);
                    alert('Error during OTP verification: ' + (textStatus + ": " + errorThrown));
                }
            });
        });

        // Phone Validation
        $('#phone').on('blur', function () {
            var phone = $(this).val();
            $.ajax({
                url: 'xhr/validate-seller-phone',
                type: 'POST',
                data: { phone: phone },
                success: function (response) {
                    if (response === 'invalid') {
                        $('#phone-error').text('Invalid Phone Number').css('color', 'red');
                        $("#add-seller").prop("disabled", true);
                    } else if (response === 'exists') {
                        $('#phone-error').text('Phone Number already exists').css('color', 'red');
                        $("#add-seller").prop("disabled", true);
                    } else {
                        $('#phone-error').text('').css('color', '');
                        $("#add-seller").prop("disabled", false);
                    }
                }
            });
        });

        // Form Submission
        $('#add-seller').on('click', function (event) {
            event.preventDefault();
            // Retrieve form values
            var fname = $("#fname").val();
            var phone = $("#phone").val();
            var userType = $("#userType").val();
            var email = $("#email").val();
            var password = $("#password").val();
            var cname = $("#company").val();
            var imageFile = $("#image_upload")[0].files[0];

            // Creating a FormData object for file upload
            var formData = new FormData();
            formData.append('fname', fname);
            formData.append('phone', phone);
            formData.append('userType', userType);
            formData.append('email', email);
            formData.append('password', password);
            formData.append('company', cname);
            formData.append('image', imageFile);

            // Validating form fields
            if (fname == '' || phone == '' || cname == '' || password == '' || userType == '' || !imageFile) {
                $("#formErrorMessage").html("Fill all the details to continue ...");
                return;
            } else {
                $("#formErrorMessage").html(""); // Clear any previous errors

                // Display loading spinner/message while processing the form
                $("#add-seller").hide();
                $("#add-seller-dummy").show();

                // AJAX request to submit form
                $.ajax({
                    type: "POST",
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json",
                    url: "xhr/seller-registration",
                    mimeType: 'multipart/form-data',
                    data: formData,
                    beforeSend: function () {
                        $("#add-seller").hide();
                        $("#add-seller-dummy").show();
                    },
                    success: function (response) {
                        $("#add-seller").show();
                        $("#add-seller-dummy").hide();
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registration successful',
                                showConfirmButton: true,
                                timer: 2000
                            }).then(function () {
                                window.location.href = 'seller-page';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Registration failed',
                                html: `<span style="color: red;">${response.message}</span>`
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request failed',
                            text: 'Something went wrong'
                        });
                    },
                    complete: function () {
                        // Re-enable the button after request completion
                        $("#add-seller").prop("disabled", false);
                    }
                });
            }
        });

    });
</script>

</body>

</html>
