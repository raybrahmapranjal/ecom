<?php
session_start();
include '../classes/Crud.php';

$crud = new Crud();

$categoryId = isset($_POST['categoryId']) ? intval($_POST['categoryId']) : 0;
$sortOption = isset($_POST['sortOption']) ? $_POST['sortOption'] : 'newest';


$selectedCategories = isset($_POST['selectedCategories']) ? $_POST['selectedCategories'] : [];

$where = "1=1";

/* CATEGORY FILTER */
if ($categoryId > 0) {
    $where .= " AND categoryId = $categoryId";
}

if (!empty($selectedCategories)) {
    $safe = array_map('intval', $selectedCategories);
    $where .= " AND categoryId IN (" . implode(',', $safe) . ")";
}

/* SORT */
switch ($sortOption) {
    case 'low-high':
        $order = "ORDER BY new_price ASC";
        break;

    case 'high-low':
        $order = "ORDER BY new_price DESC";
        break;

    default:
        $order = "ORDER BY product_id DESC";
        break;
}

$readProducts = $crud->Read("product_details", "$where $order");

$html = '';

if (!empty($readProducts)) {

    foreach ($readProducts as $product) {

        $html .= '
        <div class="col-xl-3 col-md-6 col-6 col-grid-box">
            <div class="product-box product-select-box">

                <div class="img-block">
                    <a href="product-details.php?productId=' . base64_encode($product['product_id']) . '">
                        <img src="admin/' . $product['img1'] . '" class="img-fluid bg-img">
                    </a>
                </div>

                <div class="product-info">
                    <h6>' . $product['product_name'] . '</h6>
                    <h5>
                        <i class="fa fa-rupee"></i>
                        ' . number_format($product['new_price'], 2) . '
                    </h5>
                </div>

            </div>
        </div>';
    }

} else {
    $html = '<div class="col-12 text-center"><p>No products found</p></div>';
}

echo json_encode([
    "html" => $html,
    "count" => count($readProducts ?? [])
]);
exit;
?>