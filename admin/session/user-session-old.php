<?php
session_start();

include '../../classes/Crud.php';

ini_set('display_errors', 1);

include 'deviceInfo.php';

$crud = new Crud();



$appNameLower = strtolower($appName);


date_default_timezone_set('Asia/Kolkata');
	$connection = new DbConfig();
	$con = $connection -> connect();
	$email=$_POST['email'];
	$password=$_POST['password'];
	

	$salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN'; // random string

	$hash = hash('sha512', $password . $salt);

	$stmt=$con->prepare("SELECT * FROM `customer_details` WHERE (`customer_email`='$email' || `customer_phone` = '$phone') AND `password`='$hash'");
	$stmt->execute();
	$row = $stmt -> fetch(PDO:: FETCH_ASSOC);
	if($stmt->rowCount()==1)
	{	
		
			$_SESSION[$appNameLower . '_email'] = $email;
			$_SESSION['this_user_id'] = $row['customer_id'];
			$_SESSION['this_user_name'] = $row['customer_name'];
			// $_SESSION['this_user_username'] = $row['username'];
			$_SESSION['userType'] = $row['userType'];
			 $_SESSION['customerId'] = $row['customer_Id'];
			// $user_id = $row['customer_Id'];

			$os = getOs();

			$browser = getBrowser();

			$ip = $_SERVER['REMOTE_ADDR'];

			$login_date = date('Y-m-d');

			$login_time = date('H:i:s');

			$sql2 = $con -> prepare("INSERT INTO `user_login_details` (`user_id`, `os`, `browser`, `ip`, `login_date`, `login_time`) VALUES ('$user_id', '$os', '$browser', '$ip', '$login_date', '$login_time')");

			$sql2 -> execute();

			$_SESSION['errorLogin'] = "";

			header("location: ../../index");
		
	}
	else
	{
		$_SESSION['errorLogin'] = "Email or Password is incorrect. Please try again.";
		header("location: ../../login");

	}

?>
