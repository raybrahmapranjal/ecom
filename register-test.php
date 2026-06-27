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
<section class="register-page section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="title pt-0">create account</h3>
                <div class="theme-card">
                    <form class="theme-form"  enctype="multipart/form-data">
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
                                <label for="email">email</label>
                                <input type="email" class="form-control" id="email" placeholder="Email" required="">
                                <p style="color: red;margin-top: -22px;" id="email-error"></p>
                            </div>
                            <div class="col-md-6">
                                <label for="review">Password</label>
                                <input type="password" class="form-control" id="password"  placeholder="Enter your password" required="">
                            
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

                            <div class="col-md-6">
                                <label for="email">company name</label>
                                <input type="text" class="form-control" id="company" placeholder="company name" required="">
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
<style type="text/css">
    #responseImage {
    border-radius: 8px;  /* Rounded corners */
    border: 2px solid #ddd;  /* Subtle border around the image */
    object-fit: cover;  /* Ensures the image fills the container without distortion */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

</style>

<!-- footer section start -->
<?php include("include/footer.php");?>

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
<script>
$(document).ready(function () {
    
    $('#email').on('blur', function () {
        var email = $(this).val();
        $.ajax({
            url: 'xhr/validate-email', 
            type: 'POST',
            data: { email: email },
            success: function (response) {
                if (response === 'invalid') {
                    $('#email-error').text('Invalid Email address').css('color', 'red');
                    $("#add-seller").prop("disabled", true);
                } else if (response === 'exists') {
                    $('#email-error').text('Email already exists').css('color', 'red');
                    $("#add-seller").prop("disabled", true);
                } else {
                    $('#email-error').text('').css('color', ''); 
                    $("#add-seller").prop("disabled", false);
                }
            }
        });
    });

    
    $('#phone').on('blur', function () {
    var phone = $(this).val();
        $.ajax({
            url: 'xhr/validate-phone', 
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
});
</script>
<script>
        $(function () {
            $('#add-seller').on('click', function (event) {
                event.preventDefault();
                // Retrieve form values
                var fname = $("#fname").val();
                console.log(fname);
                var phone = $("#phone").val();
                var userType=$("#userType").val();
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
                if (fname==null || fname=='' ||phone==null || phone=='' || email==null || email=='' || company==null || company==''|| password==null || password==''  || userType==null || userType=='' || imageFile==null || imageFile=='') {
                    $("#formErrorMessage").html("Fill all the details to continue ...");
                    $("#add-seller").preventDefault;                  
                }else{
                // Displaying a loading spinner or message while processing the form               
                $("#formErrorMessage").html("");
                // Making an AJAX request to the server
                $.ajax({
                    type: "POST",
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json",
                    url: "xhr/seller-registration",
                    mimeType: 'multipart/form-data',
                    data: formData,
                    beforeSend:function(){
                        $("#add-student").hide();
                        $("#add-student-dummy").show();
                    },
                    success: function (response) {
                        // Handle the response from the server
                        $("#add-student").show();
                        $("#add-student-dummy").hide();
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                head: 'Registration successful',
                                title:'Check your email for application process ',
                                showConfirmButton: true,
                                timer: 2000
                            }).then(function () {
                                window.location.href = 'login.php';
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
                        $("#add-student").prop("disabled", false);
                    }
                });
                }
                
            });
        });
    </script>
    </body>
    </html>