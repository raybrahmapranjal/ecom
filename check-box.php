<!DOCTYPE html>
<html>
<head>
	<title>Checkbox Value Example</title>
</head>
<body>
<form>
    <input type="checkbox" value="123" id="default-address" /> Male<br/>
    <!-- <input type="checkbox" name="use-default-address" id="default-address" value="1"> -->
    
    <button type="submit" id="submit">Submit</button>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript">
    $(function () {
        $('#submit').on('click', function (event) {
            event.preventDefault();  // Prevent form submission
            
            // Check if the checkbox is checked and get its value
            var default_address = $("input[type='checkbox']:checked").val();
            
            // If checked, show the value, else show a message
            if (default_address) {
                alert("Checkbox value: " + default_address);
            } else {
                alert("Checkbox is not checked.");
            }
        });
    });
</script>
</body>
</html>
