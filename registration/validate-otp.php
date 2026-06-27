<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .error { color: red; }
    </style>
</head>
<body>

    <h2>Register</h2>
    <form id="register-form" method="POST">
        <label for="fname">Full Name:</label>
        <input type="text" id="fname" name="fname" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <button type="button" id="send-otp">Send OTP</button>
        <br><br>

        <div id="otp-section" style="display: none;">
            <label for="otp">Enter OTP:</label>
            <input type="text" id="otp" name="otp" required><br><br>
            <button type="submit" id="submit-otp"  disabled>Create Account</button>
        </div>

        <p id="error-message" class="error"></p>
    </form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
    // Send OTP when the user clicks the 'Send OTP' button
    $('#send-otp').on('click', function() {
        var email = $('#email').val();
        if (email === '') {
            $('#error-message').text('Please enter your email.');
            return;
        }

        $.ajax({
            url: 'xhr/send-otp',  // Server endpoint for sending OTP
            type: 'POST',
            data: { email: email },
            success: function(response) {
                console.log("Send OTP Response: " + response); // Log the response from the server
                if (response === 'otp_sent') {
                    $('#error-message').text('');
                    $('#otp-section').show();
                    $('#send-otp').prop('disabled', true);
                } else {
                    $('#error-message').text('Error sending OTP. Please try again.');
                }
            },
            error: function() {
                $('#error-message').text('Something went wrong. Please try again.');
            }
        });
    });

    // Validate OTP and enable "Create Account" button
    $('#submit-otp').on('click', function() {
    // console.log("Keyup triggered"); 
    var otp = $('#otp').val();
    var email = $('#email').val();

    console.log("Entered OTP: " + otp);  // Log the entered OTP
    console.log("Email: " + email);  // Log the email

    if (otp.length === 6) {
        $.ajax({
            url: 'validate-otp', 
            type: 'POST',
            data: { email: email, otp: otp },
            success: function(response) {
                console.log("Server Response: " + response); 
                if (response === 'otp_valid') {
                    $('#submit-otp').prop('disabled', false);
                    $('#error-message').text('');
                } else if (response === 'otp_invalid') {
                    $('#submit-otp').prop('disabled', true);
                    $('#error-message').text('Invalid OTP.');
                } else if (response === 'otp_expired') {
                    $('#submit-otp').prop('disabled', true);
                    $('#error-message').text('OTP expired.');
                } else {
                    $('#submit-otp').prop('disabled', true);
                    $('#error-message').text('Unexpected error: ' + response);
                }
            },
            error: function(xhr, status, error) {
                console.log("AJAX error: " + status + ' ' + error);
                $('#submit-otp').prop('disabled', true);
                $('#error-message').text('An error occurred. Please try again.');
            }
        });
    } else {
        $('#submit').prop('disabled', true);
        $('#error-message').text('');
    }
});


    // Submit the form after OTP validation
    $('#register-form').on('submit', function(event) {
        event.preventDefault();

        var email = $('#email').val();
        var fname = $('#fname').val();
        var otp = $('#otp').val();

        $.ajax({
            url: 'register-user',  // The URL to submit registration data
            type: 'POST',
            data: { fname: fname, email: email, otp: otp },
            success: function(response) {
                if (response === 'registration_success') {
                    alert('Registration successful!');
                    window.location.href = 'login.php';  // Redirect to login page
                } else {
                    $('#error-message').text('Registration failed. Try again later.');
                }
            }
        });
    });
});

    </script>

</body>
</html>
