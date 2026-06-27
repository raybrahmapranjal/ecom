<?php
// Check if the form is submitted and handle POST data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Check if the 'default_address' is provided (this is usually the radio or checkbox value)
    if (isset($_POST['default_address']) && !empty($_POST['default_address'])) {
        // Use the default address if available
        $address = $_POST['default_address'];
    } else {
        // If no default address, use input fields like landmark, town, state, and pin
        $landmark = isset($_POST['landmark']) ? $_POST['landmark'] : '';
        $town = isset($_POST['town']) ? $_POST['town'] : '';
        $state = isset($_POST['state']) ? $_POST['state'] : '';
        $pin = isset($_POST['pin']) ? $_POST['pin'] : '';

        // Combine the address fields if they are provided
        if ($landmark && $town && $state && $pin) {
            $address = $landmark . ', ' . $town . ', ' . $state . ', ' . $pin;
        } else {
            // If one or more fields are missing, display an error
            echo "All address fields are required.";
            exit; // Stop further execution
        }
    }

    // Now $address holds the final address, either from default_address or the input fields
    echo "The address is: " . $address;

    // You can now proceed to insert this into the database or process the order as needed.
    // Example:
    // $sql = "INSERT INTO orders (address) VALUES ('$address')";
    // $result = mysqli_query($conn, $sql);

    // Do further actions like redirecting, processing, etc.
}

?>

<!-- Sample HTML form for testing -->
<form method="POST" action="">
    <label>
        <input type="radio" name="default_address" value="123 Default St, City, State, 12345"> Use Default Address
    </label><br>

    <!-- If default_address is not selected, use these fields -->
    <label>Landmark: </label>
    <input type="text" name="landmark" placeholder="Landmark"><br>
    <label>Town/City: </label>
    <input type="text" name="town" placeholder="Town/City"><br>
    <label>State/County: </label>
    <input type="text" name="state" placeholder="State/County"><br>
    <label>Postal Code: </label>
    <input type="text" name="pin" placeholder="Postal Code"><br>

    <button type="submit">Submit</button>
</form>
