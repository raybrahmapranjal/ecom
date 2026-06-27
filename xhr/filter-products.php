<?php
session_start();
include '../classes/Crud.php';

$crud = new Crud();

header('Content-Type: application/json');

$selectedCategories = isset($_POST['selectedCategories']) ? $_POST['selectedCategories'] : [];

$where = "1=1";

if (!empty($selectedCategories)) {

    $safe = array_map('intval', $selectedCategories);
    $ids = implode(',', $safe);

    $where .= " AND categoryId IN ($ids)";
}

$readProducts = $crud->Read("product_details", $where);

$html = '';

if (!empty($readProducts)) {

    foreach ($readProducts as $product) {

        $html .= '
        <div class="col-xl-3 col-md-6 col-6 col-grid-box">
            <div class="product-box product-select-box">

                <div class="img-block">
                    <a href="product-details?productId=' . base64_encode($product['product_id']) . '">
                        <img src="admin/' . $product['img1'] . '" class="img-fluid bg-img">
                    </a>
                </div>

                <div class="product-info">
                    <h6>' . $product['product_name'] . '</h6>
                    <h5>
                        <i class="fa fa-rupee"></i>
                        ' . number_format($product['new_price'], 2) . '
                        <del>₹1000.00</del>
                    </h5>
                </div>

                <div class="qty-add-box">
                    <div class="qty-box">
                        <label>qty:</label>
                        <div class="input-group">
                            <input type="number" class="form-control input-number" value="0">
                        </div>
                        <div class="addtocart_btn">
                            <button title="buy now">
                                add <i class="ti-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>';
    }

} else {


    $html = '<div class="col-12 text-center">
                <p style="padding:20px;font-size:16px;color:#888;">
                    No products found
                </p>
             </div>';
}


echo json_encode([
    "html" => $html,
    "count" => count($readProducts ?? [])
]);

exit;
?>