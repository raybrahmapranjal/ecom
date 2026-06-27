<?php
session_start();
include '../classes/Crud.php'; 
$crud = new Crud();

$categoryId = isset($_POST['categoryId']) ? $_POST['categoryId'] : 1; 
$selectedBrands = isset($_POST['selectedBrands']) ? $_POST['selectedBrands'] : [];

$brandsCondition = '';
if (!empty($selectedBrands)) {
    $brandsCondition = "AND product_name IN ('" . implode("','", $selectedBrands) . "')";
}

$whereCondition = "`categoryId` = $categoryId $brandsCondition";

$readProducts = $crud->Read("product_details", $whereCondition); 
if ($readProducts) {
    $html = '';
    foreach ($readProducts as $product) {
        $html .= '<div class="col-xl-3 col-md-6 col-6 col-grid-box">';

            $html .= '<div class="product-box product-select-box">';

            $html .= '<div class="img-block">
                        <a href="product-details.php?productId=' . base64_encode($product['product_id']) . '">
                            <img src="admin/' . $product['img1'] . '" class="img-fluid bg-img" alt="' . $product['product_name'] . '">
                        </a>

                        <div class="cart-details">
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share">
                                <i class="fa-regular fa-share-from-square"></i>
                            </a>
                        </div>
                      </div>';

            $html .= '<div class="product-info">
                        <a href="product-details.php?productId=' . base64_encode($product['product_id']) . '">
                            <h6>' . $product['product_name'] . '</h6>
                        </a>

                        <h5>
                            <i class="fa fa-rupee"></i> ' . number_format($product['new_price'], 2) . '
                            <del>₹1000.00</del>
                        </h5>
                      </div>';

            $html .= '<div class="qty-add-box">
                        <div class="qty-box">

                            <label>qty:</label>

                            <div class="input-group">
                                <input type="number" name="quantity" class="form-control input-number" value="0">
                            </div>

                            <div class="addtocart_btn">
                                <a href="javascript:void(0)" class="closeCartbox" data-bs-target="#addtocart">
                                    <button title="buy now">
                                        add <i class="ti-shopping-cart"></i>
                                    </button>
                                </a>
                            </div>

                        </div>
                      </div>';

            $html .= '</div>'; 
            $html .= '</div>'; 
    }

    echo json_encode(['html' => $html, 'count' => count($readProducts)]);
} else {
 
    echo json_encode(['html' => '<p>No products found matching the selected filters.</p>', 'count' => 0]);
}
?>
