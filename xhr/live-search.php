<?php
session_start();
// Include your Crud class
include '../classes/Crud.php';
$crud = new Crud();

$searchTerm = $_GET['term'] ?? '';
$data = [];

if (!empty($searchTerm)) {

    $column = "product_name";
    $table = "product_details";
    $where = "`product_name` LIKE '%$searchTerm%' AND `status` = '1'"; 
    
    $results = $crud->Read($table, $where);

    if ($results) {
        foreach ($results as $row) {
            $data[] = $row['product_name'];
        }
    }
}

// Ensure we always return JSON, even if empty
header('Content-Type: application/json');
echo json_encode($data);
exit();