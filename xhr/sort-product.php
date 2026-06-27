<?php
session_start();
include '../classes/Crud.php'; 
$crud = new Crud();

$categoryId = isset($_POST['categoryId']) ? $_POST['categoryId'] : 1; 
$sortOption = isset($_POST['sortOption']) ? $_POST['sortOption'] : 'newest'; 
$whereCondition = "`categoryId` = $categoryId";

$sortCondition = '';
switch ($sortOption) {
    case 'low-high':
        $sortCondition = "ORDER BY new_price ASC";
        break;
    case 'high-low':
        $sortCondition = "ORDER BY new_price DESC";
        break;
    case 'newest':
    default:
        $sortCondition = "ORDER BY product_id DESC";
        break;
}

$readProducts = $crud->Read("product_details", $whereCondition . " " . $sortCondition . " LIMIT 4"); 

if ($readProducts) {
    $html = '';
    foreach ($readProducts as $product) {
        $html .= '<div class="col-xl-3 col-md-6 col-6 col-grid-box">';
        $html .= '<div class="product-box">';
        $html .= '<div class="img-block"><a href="product-details.php?productId=' . base64_encode($product['product_id']) . '">';
        $html .= '<img src="admin/' . $product['img1'] . '" class="img-fluid bg-img" alt="' . $product['product_name'] . '"></a></div>';
        $html .= '<div class="product-info"><a href="product-details.php?productId=' . base64_encode($product['product_id']) . '"><h6>' . $product['product_name'] . '</h6></a>';
        $html .= '<p>' . $product['product_description'] . '</p>';
        $html .= '<h5><i class="fa fa-rupee"></i>' . number_format($product['new_price'], 2) . '</h5></div>';
        $html .= '</div></div>';
    }

    echo json_encode(['html' => $html, 'count' => count($readProducts)]);
} else {

    echo json_encode(['html' => '<p>No products found matching the selected filters.</p>', 'count' => 0]);
}
?>


