<?php
session_start();
include '../../classes/Crud.php';
include 'deviceInfo.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Kolkata');

// GET BASE URL
function getBaseUrl() {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']); 
    $parts = explode('/', trim($scriptDir, '/'));
    return '/' . $parts[0]; 
}

$crud = new Crud();
$connection = new DbConfig();
$con = $connection->connect();

$appNameLower = strtolower($appName);

$email = $_POST['email'];
$password = $_POST['password'];

// ⭐ SAFE RETURN URL
$returnUrl = $_POST['return_url'] ?? 'index';

// Hash password
$salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN';
$hash = hash('sha512', $password . $salt);

// QUERY
$stmt = $con->prepare("SELECT * FROM customer_details WHERE customer_email = :email AND password = :hash");
$stmt->execute([
    ':email' => $email,
    ':hash'  => $hash
]);

// NOW FETCH (THIS WAS THE ERROR)
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {

    // SESSION VALUES
    $_SESSION[$appNameLower . '_email'] = $email;
    $_SESSION['this_user_id'] = $row['customer_id'];
    $_SESSION['this_user_name'] = $row['customer_name'];
    $_SESSION['userType'] = $row['userType'];
    $_SESSION['customerId'] = $row['customer_Id'];

    // LOGIN LOG
    $sql2 = $con->prepare("INSERT INTO user_login_details 
        (user_id, os, browser, ip, login_date, login_time) 
        VALUES (:uid, :os, :browser, :ip, :ldate, :ltime)");

    $sql2->execute([
        ':uid'   => $row['customer_Id'],
        ':os'    => getOs(),
        ':browser' => getBrowser(),
        ':ip'    => $_SERVER['REMOTE_ADDR'],
        ':ldate' => date('Y-m-d'),
        ':ltime' => date('H:i:s')
    ]);

    // FIX RETURN URL (no double domain, no admin/session)
    $returnUrl = str_replace(['admin/session/', '../'], '', $returnUrl);

    // if full URL → use as is
    if (preg_match('/^https?:\/\//', $returnUrl)) {
        header("Location: $returnUrl");
        exit;
    }

    // avoid redirecting to login page again
    if (strpos($returnUrl, "login") !== false) {
        $returnUrl = "index";
    }

    // normalize
    $returnUrl = ltrim($returnUrl, '/');

    // FINAL REDIRECT
    $finalUrl = getBaseUrl() . '/' . $returnUrl;

    header("Location: $finalUrl");
    exit;
}

// FAILED LOGIN
$_SESSION['errorLogin'] = "Email or Password is incorrect. Please try again.";
header("Location: ../../login?return=" . urlencode($returnUrl));
exit;

?>
