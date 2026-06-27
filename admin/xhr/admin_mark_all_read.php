<?php
header("Content-Type: application/json");
require_once "../../classes/Crud.php";

$crud = new Crud();

// Update all notifications
$update = $crud->Update("admin_notifications", ["is_read" => 1], "1");

if ($update) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
