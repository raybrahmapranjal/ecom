<?php include("include/head.php"); ?>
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
   <?php include("include/header.php"); ?>
   <!-- header part end -->
   <!-- breadcrumb start -->
   <section class="breadcrumb-section section-b-space">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <div class="page-title">
                  <h2>Register</h2>
               </div>
            </div>
            <div class="col-12">
               <nav aria-label="breadcrumb" class="theme-breadcrumb">
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                     <li class="breadcrumb-item active" aria-current="page">Register</li>
                  </ol>
               </nav>
            </div>
         </div>
      </div>
   </section>
   <!-- breadcrumb End -->
   <!-- section start -->
   <section class="register-page section-b-space">
      <div class="container">
         <div class="row">
            <div class="col-lg-12">
               <h3 class="title pt-0">Create Account</h3>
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
                  <form id="registration-form" style="display: none;">
                     <div class="row">
                        <div class="col-md-6">
                           <label for="fname">Full Name</label>
                           <input type="text" class="form-control" id="fname" placeholder="First Name" required="">
                        </div>
                        <div class="col-md-6">
                           <label for="phone">Phone Number</label>
                           <input type="text" class="form-control" id="phone" placeholder="Phone Number" required="">
                           <p id="phone-error" style="color: red;"></p>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-md-6">
                           <label for="password">Password</label>
                           <input type="password" class="form-control" id="password" placeholder="Create password" required="">
                        </div>
                     </div>
                     <p id="formErrorMessage" style="color: red"></p>
                     <button class="btn btn-solid w-auto" id="signup" type="submit">Create Account</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Section ends -->
   <!-- footer section start -->
   <?php include("include/footer.php"); ?>
   <!-- footer section end -->
   
   <?php include("include/modals.php");?>
   <!-- tap to top -->
   <div class="tap-top">
      <div>
         <i class="fa fa-angle-double-up"></i>
      </div>
   </div>
   <!-- tap to top End -->
   <!-- latest jquery-->
   <script src="assets/js/jquery-3.3.1.min.js"></script>
   <!-- menu js-->
   <script src="assets/js/menu.js"></script>
   <!-- slick js-->
   <script  src="assets/js/slick.js"></script>
   <!-- Bootstrap js-->
   <script src="assets/js/bootstrap.bundle.min.js"></script>
   <!-- Bootstrap Notification js-->
   <script src="assets/js/bootstrap-notify.min.js"></script>
   <!-- Theme js-->
   <script src="assets/js/script.js"></script>
   <!-- modal js-->
   <script src="assets/js/modal.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <script type="text/javascript">
      $(document).ready(function () {
          
      var otpExpiryTime = 1 * 60;
      var otpSentTime = 0;
      var timerInterval;
      
      $('#email').on('blur', function () {
      var email = $(this).val().trim();
      
      if (!email) {
          $('#email-error').text('Please enter an email address').css('color', 'red');
          return;  
      }
      
      $.ajax({
          url: 'xhr/validate-customer-email', 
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
      
      $('#resend-otp').on('click', function () {
      event.preventDefault();
      var email = $('#email').val();
      sendOTP(email);
      });
      
      function sendOTP(email) {
      $.ajax({
          type: "POST",
          url: "xhr/send-customer-otp", 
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
      
      $('#verify-otp').on('click', function (event) {
      event.preventDefault();
      var otp = $('#otp').val().trim(); 
      if (!otp) {
      $('#otp-error').text('Please enter the OTP').css('color', 'red');
      return;
      }
      
      $.ajax({
      type: "POST",
      url: "xhr/verify-customer-otp",
      data: { otp: otp },
      success: function(response) {
          console.log(response); 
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
      error: function(jqXHR, textStatus, errorThrown) {
          // Handle any unexpected errors
          console.log("AJAX Error:", textStatus, errorThrown);
          alert('Error during OTP verification: ' + (textStatus + ": " + errorThrown));
      }
      });
      });
      
      
      
      
      
      });
      $('#phone').on('blur', function () {
          var phone = $(this).val();
      
          $('#phone-error').text('').css('color', '');
      
          $.ajax({
              url: 'xhr/validate-customer-phone', 
              type: 'POST',
              data: { phone: phone },
              success: function (response) {
      
                  if (response === 'invalid') {
      
                      $('#phone-error').text('Invalid Phone Number').css('color', 'red');
                      $("#signup").prop("disabled", true);  
                  } else if (response === 'exists') {
                   
                      $('#phone-error').text('Phone Number already exists').css('color', 'red');
                      $("#signup").prop("disabled", true);
                  } else if (response === 'valid') {
                      
                      $('#phone-error').text('').css('color', '');
                      $("#signup").prop("disabled", false);
                  }
              },
              error: function () {
           
                  $('#phone-error').text('An error occurred while validating the phone number.').css('color', 'red');
                  $("#signup").prop("disabled", true);  
              }
          });
      });
      
      $(function () {
          $('#signup').on('click', function (event) {
              event.preventDefault();
         
              var fname = $("#fname").val();
              console.log(fname);
              var phone = $("#phone").val();
             
              var email = $("#email").val();
              var password = $("#password").val();
            
      
              var formData = new FormData();
              formData.append('fname', fname);
              formData.append('phone', phone);
            
              formData.append('email', email);
              formData.append('password', password);
              
      
              if (fname==null || fname=='' ||phone==null || phone=='' || email==null || email=='' || password==null || password=='' ) {
                  $("#formErrorMessage").html("Fill all the details to continue ...");
                  $("#signup").preventDefault;                  
              }else{
                          
              $("#formErrorMessage").html("");
           
              $.ajax({
                  type: "POST",
                  processData: false,
                  contentType: false,
                  cache: false,
                  dataType: "json",
                  url: "xhr/customer-registration",
                  mimeType: 'multipart/form-data',
                  data: formData,
                  beforeSend:function(){
                      $("#add-student").hide();
                      $("#add-student-dummy").show();
                  },
                  success: function (response) {
                  
                      $("#add-student").show();
                      $("#add-student-dummy").hide();
                      if (response.status === 'success') {
                          Swal.fire({
                              icon: 'success',
                              // head: 'Registration successful',
                              title:'Signup successful',
                              showConfirmButton: true,
                              timer: 2000
                          }).then(function () {
                              window.location.href = 'login';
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
