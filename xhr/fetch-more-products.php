<?php
include '../classes/Crud.php'; 
$crud = new Crud();
if (isset($_GET['page'])) {
    $page = (int)$_GET['page'];
    $offset = ($page - 1) * 6;  // Pagination logic (next 12 products)

    // Fetch next 12 products
    $products = $crud->Read('product_details', "1 LIMIT 6 OFFSET $offset");

    if ($products) {
        foreach ($products as $readKey) {
            $product_id = $readKey['product_id']; 
            $product_name = $readKey['product_name']; 
            $product_img = $readKey['img1']; 
            $product_price = $readKey['new_price']; 
            $old_price = $readKey['old_price']; 
            $p_id = base64_encode($product_id);
?>
<div class="col-lg-2 col-sm-4 col-6 p-0 col-grid-box">
    <div class="product-box product-select-box">
        <div class="img-block">
            <a href="product-details"><img src="admin/<?php echo $product_img;?>" class="img-fluid bg-img" alt=""></a>
            <div class="cart-details">
                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shareModal" title="Share"><i class="fa-regular fa-share-from-square"></i></a>
            </div>
        </div>
        <div class="product-info">
            <a href="product-details">
                <h6><?php echo $product_name;?></h6>
            </a>
            <h5><i class="fa fa-rupee"></i> <?php echo $product_price;?> <del> <i class="fa fa-rupee"></i><?php echo $old_price;?></del></h5>
        </div>
        <div class="qty-add-box">
            <div class="qty-box">
                <label>qty:</label>
                <div class="input-group">
                    <input type="number" name="quantity" class="form-control input-number" value="0">
                </div>
                <div class="addtocart_btn">
                    <a href="javascript:void(0)" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">
                        <button title="buy now">add<i class="ti-shopping-cart"></i></button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php }
    } 
    // else {
    //     echo 'no_more_products';  // Return 'no_more_products' when there are no more products
    // }
}
?>
