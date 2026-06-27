<?php include("include/head.php")?>
<?php

if (isset($_GET['category_id'])) {
    
    $encodedCategoryId = $_GET['category_id'];
    $categoryId = base64_decode($encodedCategoryId);

    if ($categoryId === false || empty($categoryId)) {

        header("Location: 404");
        exit();
    }

    $categoryDetails = $crud->Read('categories', "`cat_id` = '$categoryId'");


    if (!$categoryDetails) {
      
        header("Location: 404");
        exit();
    }
    else{
      $catName=$categoryDetails[0]['cat_name'];
    }


} else {

    header("Location: 404");
    exit();
}
?>


  <body>
    <!--start header-->
    <?php include("include/header.php");?>
    <!--end top header-->

    <!--start sidebar-->
    <?php include("include/sidebar.php");?>
    <!--end sidebar-->

    <!--start main wrapper-->
    <main class="main-wrapper">
      <div class="main-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Add Product Details</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                  <a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                  <a href="index">
                  Home</a>
                </li>
              </ol>
            </nav>
          </div>
          <div class="ms-auto">
            <!-- <div class="btn-group">
              <button type="button" class="btn btn-primary">Settings</button>
              <button
                type="button"
                class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split"
                data-bs-toggle="dropdown"
              >
                <span class="visually-hidden">Toggle Dropdown</span>
              </button>
              <div
                class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end"
              >
                <a class="dropdown-item" href="javascript:;">Action</a>
                <a class="dropdown-item" href="javascript:;">Another action</a>
                <a class="dropdown-item" href="javascript:;"
                  >Something else here</a
                >
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="javascript:;">Separated link</a>
              </div>
            </div> -->
          </div>
        </div>
        <!--end breadcrumb-->
          <!-- toggle -->

          <button type="button" class="btn btn-grd btn-grd-branding px-5 d-flex mb-3" id="toggle-form">
                        Click here to add products <i class="material-icons-outlined">expand_circle_down</i>
          </button>
          <!-- <button class="btn btn-primary mb-3" id="toggle-form">click here to add products</button> -->
          <!-- toggle ends -->
        <div class="row"id="form-row" style="display: none;">
          <div class="col-12 col-xl-12">
            <div class="card">
              <div class="card-body p-4">
                <h5 class="mb-4">Add Product Details of <span style="color: red; text-transform: uppercase;"><?php echo $catName;?></span></h5>

                <form class="row g-3">
                  <div class="col-md-6">
                      <label for="username" class="form-label">Seller/Farmer Name</label>
                      <select class="form-control" name="username" id="username" onchange="fetchSellerId(this.value)">
                          <option value="" selected>Select Name</option>
                          <?php
                          $readUser = $crud->Read('admin', "`userType`='Farmer' OR `userType`='Seller'");
                          if (!empty($readUser)) {
                              foreach ($readUser as $row) {
                                  echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['username']) . '</option>';
                              }
                          } else {
                              echo '<option value="" disabled>No names available</option>';
                          }
                          ?>
                      </select>
                  </div>

                  <div class="col-md-6">
                      <label for="sellerId" class="form-label">Seller/Farmer ID</label>
                      <input type="text" class="form-control" id="sellerId" name="sellerId" value="" readonly>
                  </div>




                  <div class="col-md-12">
                    <label for="input4" class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="product_name" id="product_name" />
                    <input type="hidden" class="form-control" id="category_id" value="<?php echo $categoryId;?>" />
                  </div>
                  <div class="col-md-6">
                      <label for="input1" class="form-label">Product(Image1)</label>
                      <input type="file" class="form-control" name="cat_image" accept="image/*" id="image_upload1" required>
                      <figure class="image-container">
                          <img id="chosen-image1" class="image-style" style="max-width: 200px;margin-top: 10px">
                      </figure>
                  </div>

                  <div class="col-md-6">
                      <label for="input2" class="form-label">Product(Image2)</label>
                      <input type="file" class="form-control" name="cat_image" accept="image/*" id="image_upload2" required>
                      <figure class="image-container">
                          <img id="chosen-image2" class="image-style" style="max-width: 200px;margin-top: 10px">
                      </figure>
                  </div>

                  <div class="col-md-6">
                      <label for="input3" class="form-label">Product(Image3)</label>
                      <input type="file" class="form-control" name="cat_image" accept="image/*" id="image_upload3" required>
                      <figure class="image-container">
                          <img id="chosen-image3" class="image-style" style="max-width: 200px;margin-top: 10px">
                      </figure>
                  </div>

                  <div class="col-md-6">
                      <label for="input4" class="form-label">Product(Image4)</label>
                      <input type="file" class="form-control" name="cat_image" accept="image/*" id="image_upload4" required>
                      <figure class="image-container">
                          <img id="chosen-image4" class="image-style" style="max-width: 200px;margin-top: 10px">
                      </figure>
                  </div>

                  
                  <div class="col-md-6">
                    <label for="input5" class="form-label">Original Price</label>
                    <input type="text" class="form-control" name="original_price" id="original_price" />
                    <p id="originalPriceErrorMessage" style="color: red"></p>
                  </div>
                  <div class="col-md-6">
                    <label for="input6" class="form-label">Discount Price</label>
                    <input type="text" class="form-control" name="discount_price" id="discount_price" />
                    <p id="discountPriceErrorMessage" style="color: red"></p>
                  </div>
                  <div class="col-md-12">
                    <label for="discountPrice1" class="form-label">Product Details</label>
                    <textarea class="form-control" name="product_details" id="product_details" rows="3"></textarea>
                  </div>

                  <div class="col-md-12">
                    <label for="discountPrice2" class="form-label">Product Description</label>
                    <textarea class="form-control" name="product_description" id="product_description" rows="3"></textarea>
                  </div>

                  <div class="col-md-12"><p id="formErrorMessage" style="color: red"></p></div>
                  <div class="col-md-12">
                    <div class="d-md-flex d-grid align-items-center gap-3">

                      
                      <button type="button" class="btn btn-grd-primary px-4" id="add-product">
                        Submit
                      </button>
                      <!-- <button type="button" class="btn btn-grd-royal px-4">
                        Reset
                      </button> -->
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          
        </div>
        <!--end row-->
          <h6 class="mb-0 text-uppercase">Product Details</h6>
          <hr />
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table id="example2" class="table table-striped table-bordered">
                  <thead>
                    
                    <tr>
                      <th>Sl. no.</th>
                      <th>Product Name</th>
                      <th>Seller ID</th>

                      <th>Seller Name</th>
                      <th>Category</th>
                      <th>Image 1</th>
                      <th>Image 2</th>
                      <th>Image 3</th>
                      <th>Image 4</th>
                      <th>Original Price</th>
                      <th>Discount Price</th>
                      <th>Product Details</th>
                      <th>Product Description</th>
                      <th>Date Uploaded</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                      $readProducts = $crud->Read('product_details', "`categoryId`='$categoryId'");
                      if ($readProducts) {
                          $n = 0;
                          foreach ($readProducts as $readKey) {
                              $cat_Id = $readKey['categoryId'];
                              $product_name = $readKey['product_name'];
                              $sellerId = $readKey['seller_id'];
                              $readsellerId = $crud->Read('admin', "`id`='$sellerId'");
                              $seller_name = $readsellerId  ? $readsellerId [0]['username'] : "Unknown";


                              // Fetch the category name using categoryId
                              $readCategory = $crud->Read('categories', "`cat_id`='$cat_Id'");
                              $category_name = $readCategory ? $readCategory[0]['cat_name'] : "Unknown";

                    ?>
                    <tr>
                      <td><?php echo ++$n; ?></td>
                      <td><?php echo $product_name; ?></td>
                      <td><?php echo $sellerId; ?></td>
                      <td><?php echo $seller_name; ?></td>
                      <td><?php echo $category_name; ?></td>
                      <td><img src="<?php echo $readKey['img1']; ?>" alt="Image 1" class="img-fluid" width="50"></td>
                      <td><img src="<?php echo $readKey['img2']; ?>" alt="Image 2" class="img-fluid" width="50"></td>
                      <td><img src="<?php echo $readKey['img3']; ?>" alt="Image 3" class="img-fluid" width="50"></td>
                      <td><img src="<?php echo $readKey['img4']; ?>" alt="Image 4" class="img-fluid" width="50"></td>
                      <td><?php echo $readKey['old_price']; ?></td>
                      <td><?php echo $readKey['new_price']; ?></td>
                      <td><?php echo $readKey['product_details']; ?></td>
                      <td><?php echo $readKey['product_description']; ?></td>
                      <td><?php echo $readKey['date_uploaded']; ?></td>
                      <td>
                          <?php 
                          if ($readKey['status'] == 1) {
                              echo '<span class="badge bg-grd-success">Active</span>';
                          } else {
                              echo '<span class="badge bg-grd-danger">Out of Stock</span>';
                          }
                          ?>
                      </td>
                      <td>
                        <a href="<?php echo $readKey['product_id']; ?>" class="badge bg-grd-danger edit-product" type="button" data-bs-toggle="modal"  data-bs-target="#editModal" onclick="openEditForm(this)" data-id="<?php echo $readKey['product_id']; ?>" >
                          Edit
                        </a>
                      </td>
                    </tr>
                    <?php }} ?>

                    <!-- Repeat for more products -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        
        <!--end row-->
      </div>
    </main>
    <!--end main wrapper-->

    <!-- edit modal starts -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editProductForm" enctype="multipart/form-data">
            <!-- Product Name Input -->
            

            <div class="mb-3">
              <label for="productName" class="form-label">Product Name</label>
              <input type="text" class="form-control" id="edit_productName" name="productName" required>
              <input type="hidden" class="form-control" id="edit_productId" name="productId" required>
            </div>

            <!-- Image Uploads -->
            <div class="row mb-3">
              <div class="col-6">
                <label for="image1" class="form-label">Image 1</label>
                <input type="file" class="form-control" id="image1" name="image1" accept="image/*">
                <img id="responseImage1" width="100px" height="100px" alt="Preview Image 1">
              </div>
              <div class="col-6">
                <label for="image2" class="form-label">Image 2</label>
                <input type="file" class="form-control" id="image2" name="image2" accept="image/*">
                <img id="responseImage2" width="100px" height="100px" alt="Preview Image 2">
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-6">
                <label for="image3" class="form-label">Image 3</label>
                <input type="file" class="form-control" id="image3" name="image3" accept="image/*">
                <img id="responseImage3" width="100px" height="100px" alt="Preview Image 3">
              </div>
              <div class="col-6">
                <label for="image4" class="form-label">Image 4</label>
                <input type="file" class="form-control" id="image4" name="image4" accept="image/*">
                <img id="responseImage4" width="100px" height="100px" alt="Preview Image 4">
              </div>
            </div>

            <!-- Prices -->
            <div class="row mb-3">
              <div class="col-6">
                <label for="originalPrice" class="form-label">Original Price</label>
                <input type="text" class="form-control" id="edit_originalPrice" name="originalPrice" min="0" required>
                <p id="update_originalPriceErrorMessage" class="text-danger"></p>
              </div>
              <div class="col-6">
                <label for="discountPrice" class="form-label">Discount Price</label>
                <input type="text" class="form-control" id="edit_discountPrice" name="discountPrice" min="0" required>
                <p id="update_discountPriceErrorMessage" class="text-danger"></p>
              </div>
            </div>

            <!-- Product Details (with CKEditor) -->
            <div class="mb-3">
              <label for="productDetails" class="form-label">Product Details</label>
              <textarea class="form-control" id="edit_productDetails" name="productDetails" rows="3" required></textarea>
            </div>

            <!-- Product Description (with CKEditor) -->
            <div class="mb-3">
              <label for="productDescription" class="form-label">Product Description</label>
              <textarea class="form-control" id="edit_productDescription" name="productDescription" rows="3" required></textarea>
            </div>

            <!-- Status -->
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select class="form-control" name="status" id="edit_status" aria-label="Default select example">
                <option selected>select</option>
                <option value="0">Out of Stock</option>
                <option value="1">Active</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <p id="updateErrorMessage" class="text-danger"></p>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-grd btn-grd-danger px-5" id="delete-product">Delete</button>
          <button type="button" class="btn btn-grd btn-grd-info px-5" id="update-product">Save changes</button>
        </div>
      </div>
    </div>
  </div>


    <!-- edit modal ends -->

    <!--start overlay-->
    <div class="overlay btn-toggle"></div>
    <!--end overlay-->

    <!--start footer-->
  <footer class="page-footer">
      <p class="mb-0">Copyright © 2024. All right reserved. SmartBTR</p>
    </footer>
    <!--top footer-->

    <!--start cart-->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart">
      <div class="offcanvas-header border-bottom h-70">
        <h5 class="mb-0" id="offcanvasRightLabel">8 New Orders</h5>
        <a
          href="javascript:;"
          class="primaery-menu-close"
          data-bs-dismiss="offcanvas"
        >
          <i class="material-icons-outlined">close</i>
        </a>
      </div>
      <div class="offcanvas-body p-0">
        <div class="order-list">
          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/01.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">White Men Shoes</h5>
              <p class="mb-0 order-price">$289</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>

          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/02.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">Red Airpods</h5>
              <p class="mb-0 order-price">$149</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>

          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/03.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">Men Polo Tshirt</h5>
              <p class="mb-0 order-price">$139</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>

          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/04.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">Blue Jeans Casual</h5>
              <p class="mb-0 order-price">$485</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>

          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/05.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">Fancy Shirts</h5>
              <p class="mb-0 order-price">$758</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>

          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/06.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">Home Sofa Set</h5>
              <p class="mb-0 order-price">$546</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>

          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/07.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">Black iPhone</h5>
              <p class="mb-0 order-price">$1049</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>

          <div
            class="order-item d-flex align-items-center gap-3 p-3 border-bottom"
          >
            <div class="order-img">
              <img
                src="assets/images/orders/08.png"
                class="img-fluid rounded-3"
                width="75"
                alt=""
              />
            </div>
            <div class="order-info flex-grow-1">
              <h5 class="mb-1 order-title">Goldan Watch</h5>
              <p class="mb-0 order-price">$689</p>
            </div>
            <div class="d-flex">
              <a class="order-delete"
                ><span class="material-icons-outlined">delete</span></a
              >
              <a class="order-delete"
                ><span class="material-icons-outlined">visibility</span></a
              >
            </div>
          </div>
        </div>
      </div>
      <div class="offcanvas-footer h-70 p-3 border-top">
        <div class="d-grid">
          <button
            type="button"
            class="btn btn-grd btn-grd-primary"
            data-bs-dismiss="offcanvas"
          >
            View Products
          </button>
        </div>
      </div>
    </div>
    <!--end cart-->

    <!--start switcher-->
    <button
      class="btn btn-grd btn-grd-primary position-fixed bottom-0 end-0 m-3 d-flex align-items-center gap-2"
      type="button"
      data-bs-toggle="offcanvas"
      data-bs-target="#staticBackdrop"
    >
      <i class="material-icons-outlined">tune</i>Customize
    </button>

    <div
      class="offcanvas offcanvas-end"
      data-bs-scroll="true"
      tabindex="-1"
      id="staticBackdrop"
    >
      <div class="offcanvas-header border-bottom h-70">
        <div class="">
          <h5 class="mb-0">Theme Customizer</h5>
          <p class="mb-0">Customize your theme</p>
        </div>
        <a
          href="javascript:;"
          class="primaery-menu-close"
          data-bs-dismiss="offcanvas"
        >
          <i class="material-icons-outlined">close</i>
        </a>
      </div>
      <div class="offcanvas-body">
        <div>
          <p>Theme variation</p>

          <div class="row g-3">
            <div class="col-12 col-xl-6">
              <input
                type="radio"
                class="btn-check"
                name="theme-options"
                id="BlueTheme"
                checked
              />
              <label
                class="btn btn-outline-secondary d-flex flex-column gap-1 align-items-center justify-content-center p-4"
                for="BlueTheme"
              >
                <span class="material-icons-outlined">contactless</span>
                <span>Blue</span>
              </label>
            </div>
            <div class="col-12 col-xl-6">
              <input
                type="radio"
                class="btn-check"
                name="theme-options"
                id="LightTheme"
              />
              <label
                class="btn btn-outline-secondary d-flex flex-column gap-1 align-items-center justify-content-center p-4"
                for="LightTheme"
              >
                <span class="material-icons-outlined">light_mode</span>
                <span>Light</span>
              </label>
            </div>
            <div class="col-12 col-xl-6">
              <input
                type="radio"
                class="btn-check"
                name="theme-options"
                id="DarkTheme"
              />
              <label
                class="btn btn-outline-secondary d-flex flex-column gap-1 align-items-center justify-content-center p-4"
                for="DarkTheme"
              >
                <span class="material-icons-outlined">dark_mode</span>
                <span>Dark</span>
              </label>
            </div>
            <div class="col-12 col-xl-6">
              <input
                type="radio"
                class="btn-check"
                name="theme-options"
                id="SemiDarkTheme"
              />
              <label
                class="btn btn-outline-secondary d-flex flex-column gap-1 align-items-center justify-content-center p-4"
                for="SemiDarkTheme"
              >
                <span class="material-icons-outlined">contrast</span>
                <span>Semi Dark</span>
              </label>
            </div>
            <div class="col-12 col-xl-6">
              <input
                type="radio"
                class="btn-check"
                name="theme-options"
                id="BoderedTheme"
              />
              <label
                class="btn btn-outline-secondary d-flex flex-column gap-1 align-items-center justify-content-center p-4"
                for="BoderedTheme"
              >
                <span class="material-icons-outlined">border_style</span>
                <span>Bordered</span>
              </label>
            </div>
          </div>
          <!--end row-->
        </div>
      </div>
    </div>
    <!--start switcher-->

    <!--bootstrap js-->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!--plugins-->
    <script src="assets/js/jquery.min.js"></script>
    <!--plugins-->
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="assets/plugins/metismenu/metisMenu.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="plugins/sweetalert/sweetalert.min.js"></script>
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/super-build/ckeditor.js"></script>
    <script type="text/javascript">
   let globalEditorDetails;
  let globalEditorDescription;
  let globalEditorEditDetails;

  let globalEditorEditDescriptions;
    
    function initializeCKEditor() {
    const editors = document.querySelectorAll("#product_details, #product_description, #edit_productDetails, #edit_productDescription");

    editors.forEach((element) => {
        CKEDITOR.ClassicEditor
            .create(element, {
                toolbar: {
                    items: [
                        'exportPDF', 'exportWord', '|',
                        'findAndReplace', 'selectAll', '|',
                        'heading', '|',
                        'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                        'bulletedList', 'numberedList', 'todoList', '|',
                        'outdent', 'indent', '|',
                        'undo', 'redo', '-',
                        'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                        'alignment', '|',
                        'link', 'uploadImage', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                        'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                        'textPartLanguage', '|',
                        'sourceEditing'
                    ],
                    shouldNotGroupWhenFull: true
                },
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                    ]
                },
                placeholder: 'Type your content here',
                fontFamily: {
                    options: [
                        'default',
                        'Arial, Helvetica, sans-serif',
                        'Courier New, Courier, monospace',
                        'Georgia, serif',
                        'Lucida Sans Unicode, Lucida Grande, sans-serif',
                        'Tahoma, Geneva, sans-serif',
                        'Times New Roman, Times, serif',
                        'Trebuchet MS, Helvetica, sans-serif',
                        'Verdana, Geneva, sans-serif'
                    ],
                    supportAllValues: true
                },
                fontSize: {
                    options: [10, 12, 14, 'default', 18, 20, 22],
                    supportAllValues: true
                },
                htmlSupport: {
                    allow: [
                        {
                            name: /.*/,
                            attributes: true,
                            classes: true,
                            styles: true
                        }
                    ]
                },
                htmlEmbed: {
                    showPreviews: true
                },
                link: {
                    decorators: {
                        addTargetToExternalLinks: true,
                        defaultProtocol: 'https://',
                        toggleDownloadable: {
                            mode: 'manual',
                            label: 'Downloadable',
                            attributes: {
                                download: 'file'
                            }
                        }
                    }
                },
                mention: {
                    feeds: [
                        {
                            marker: '@',
                            feed: [
                                '@apple', '@bears', '@brownie', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                '@sugar', '@sweet', '@topping', '@wafer'
                            ],
                            minimumCharacters: 1
                        }
                    ]
                },
                removePlugins: [
                    'AIAssistant',
                    'CKBox',
                    'CKFinder',
                    'EasyImage',
                    'RealTimeCollaborativeComments',
                    'RealTimeCollaborativeTrackChanges',
                    'RealTimeCollaborativeRevisionHistory',
                    'PresenceList',
                    'Comments',
                    'TrackChanges',
                    'TrackChangesData',
                    'RevisionHistory',
                    'Pagination',
                    'WProofreader',
                    'MathType',
                    'SlashCommand',
                    'Template',
                    'DocumentOutline',
                    'FormatPainter',
                    'TableOfContents',
                    'PasteFromOfficeEnhanced',
                    'CaseChange'
                ]
            })

           .then(editor => {
                  if (element.id === 'product_details') {
                      globalEditorDetails = editor;
                      console.log("globalEditorDetails initialized: ", globalEditorDetails);
                  } else if (element.id === 'product_description') {
                      globalEditorDescription = editor;
                      console.log("globalEditorDescription initialized: ", globalEditorDescription);
                  } else if (element.id === 'edit_productDetails') {
                      globalEditorEditDetails = editor;
                      console.log("globalEditorEditDetails initialized: ", globalEditorEditDetails);
                  } else if (element.id === 'edit_productDescription') {
                      globalEditorEditDescriptions = editor;
                      console.log("globalEditorEditDescriptions initialized: ", globalEditorEditDescriptions);
                  }
              })


            .catch(error => {
                console.error(error);
            });
    });
}

// Initialize CKEditor when the DOM content is fully loaded
document.addEventListener('DOMContentLoaded', initializeCKEditor);


</script>
    <script>
      $(document).ready(function () {
        $("#example").DataTable();
      });
    </script>
    <script>
      $(document).ready(function () {
        var table = $("#example2").DataTable({
          lengthChange: false,
          buttons: ["copy", "excel", "pdf", "print"],
        });

        table
          .buttons()
          .container()
          .appendTo("#example2_wrapper .col-md-6:eq(0)");
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function () {
      $("#toggle-form").click(function () {
        $("#form-row").slideToggle(); // Toggle the form's visibility
      });
    });

    </script>

<script>
function fetchSellerId(userId) {
    if (userId) {
        fetch(`xhr/get-sellerId?userId=${userId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('sellerId').value = data.id || 'Not Found';
            })
            .catch(error => console.error('Error fetching seller ID:', error));
    } else {
        document.getElementById('sellerId').value = '';
    }
}
</script>
   <script type="text/javascript">
      function previewImage(input, previewId) {
          var fileInput = input;
          var file = fileInput.files[0];
          var reader = new FileReader();
          var previewImage = document.getElementById(previewId);

          reader.onload = function (e) {
              previewImage.src = e.target.result;
          };

          if (file) {
              reader.readAsDataURL(file);
          }
      }

      // Event listeners for each file input
      document.getElementById('image_upload1').addEventListener('change', function () {
          previewImage(this, 'chosen-image1');
      });

      document.getElementById('image_upload2').addEventListener('change', function () {
          previewImage(this, 'chosen-image2');
      });

      document.getElementById('image_upload3').addEventListener('change', function () {
          previewImage(this, 'chosen-image3');
      });

      document.getElementById('image_upload4').addEventListener('change', function () {
          previewImage(this, 'chosen-image4');
      });
  </script>
     <!-- add code starts -->
    <script type="text/javascript">
     $(function () {
    function validateFields() {
        var categoryId = $("#category_id").val();
        var productName = $("#product_name").val();
        console.log(productName);
        var username = $("#username").val();
        var sellerId = $("#sellerId").val();



        var file1 = $("#image_upload1")[0].files[0];
        var file2 = $("#image_upload2")[0].files[0];
        var file3 = $("#image_upload3")[0].files[0];
        var file4 = $("#image_upload4")[0].files[0];

        var originalPrice = $("#original_price").val();
        var discountPrice = $("#discount_price").val();
        
        // Get content from CKEditors
         var productDetailsContent = globalEditorDetails ? globalEditorDetails.getData() : '';
        var productDescriptionContent = globalEditorDescription ? globalEditorDescription.getData() : '';

        var errorMessage = false;

        if (originalPrice === "" || isNaN(originalPrice)) {
            $("#originalPriceErrorMessage").html("Original Price must be a numeric value.");
            errorMessage = true;
        } else {
            $("#originalPriceErrorMessage").html("");
        }

        if (discountPrice === "" || isNaN(discountPrice)) {
            $("#discountPriceErrorMessage").html("Discount Price must be a numeric value.");
            errorMessage = true;
        } else {
            $("#discountPriceErrorMessage").html("");
        }

        if (!categoryId || !productName || !file1 || !file2 || !file3 || !file4 || !originalPrice || !discountPrice || !productDetailsContent || !productDescriptionContent || !username|| !sellerId) {
            $("#formErrorMessage").html("Fill all the details to continue...");
            errorMessage = true;
        } else {
            $("#formErrorMessage").html(""); 
        }

        if (errorMessage) {
            return false;
        }

        return true; 
    }

   
    $("#product_name, #username, #sellerId, #image_upload1, #image_upload2, #image_upload3, #image_upload4, #original_price, #discount_price, #product_details, #product_description").on("input change", function () {
        validateFields();
    });


    $("#add-product").on("click", function (e) {
        e.preventDefault(); 

        if (!validateFields()) {
            return false; 
        }

    
        var productDetailsContent = globalEditorDetails ? globalEditorDetails.getData() : '';
        console.log("Product Details Content: ", productDetailsContent);

        var productDescriptionContent = globalEditorDescription ? globalEditorDescription.getData() : '';
        console.log("Product Description Content: ", productDescriptionContent);

     
        var formData = new FormData();
        formData.append("product_name", $("#product_name").val());
        formData.append("username", $("#username").val());
        formData.append("sellerId", $("#sellerId").val());
        formData.append("category_id", $("#category_id").val());
        formData.append("original_price", $("#original_price").val());
        formData.append("discount_price", $("#discount_price").val());
        formData.append("product_details", productDetailsContent); 
        formData.append("product_description", productDescriptionContent); 
        formData.append("img1", $("#image_upload1")[0].files[0]);
        formData.append("img2", $("#image_upload2")[0].files[0]);
        formData.append("img3", $("#image_upload3")[0].files[0]);
        formData.append("img4", $("#image_upload4")[0].files[0]);

       
        $.ajax({
            type: "POST",
            url: "xhr/add-products", 
            data: formData,
            processData: false, 
            contentType: false,
            cache: false,
            dataType: "json", 
            success: function (response) {
                if (response.successMessage) {
                    swal("Success!", response.successMessage + " Reloading...", "success");
                    setTimeout(function () {
                        window.location.reload(); 
                    }, 3000);
                } else if (response.errorMessage) {
                    swal("Error!", response.errorMessage, "error");
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", status, error);
                swal("Error!", "Something went wrong. Please try again.", "error");
            }
        });
    });
});

      // add code ends

   // edit code starts
    $(function () {
  $(document).on('click', '.edit-product', function () {
    var productId = $(this).data('id');

    $('#editModal').modal('show');

    $.ajax({
      type: "POST",
      dataType: "json",
      url: "xhr/edit-products",
      data: { productId: productId },
      success: function (response) {
        if (response.errorMessage) {
          swal("Error!", response.errorMessage, "error");
        } else {
          // Populate form fields
          $("#edit_productId").val(response.productId);
          $("#edit_productName").val(response.productName);
          $("#edit_originalPrice").val(response.originalPrice);
          $("#edit_discountPrice").val(response.discountPrice);

          if (response.productDetails) {
            globalEditorEditDetails.setData(response.productDetails);
          } 
            else {
                console.log("Product details are empty or not available.");
            }

            if (response.productDescription) {
                globalEditorEditDescriptions.setData(response.productDescription);
            } 
              else {
                console.log("Product descriptions are empty or not available.");
              }

          $("#edit_status").val(response.status);

         
          $('#responseImage1').attr("src", response.image1 || '').toggle(!!response.image1);
          $('#responseImage2').attr("src", response.image2 || '').toggle(!!response.image2);
          $('#responseImage3').attr("src", response.image3 || '').toggle(!!response.image3);
          $('#responseImage4').attr("src", response.image4 || '').toggle(!!response.image4);
        }
      },
      error: function () {
        swal("Error!", "Something went wrong", "error");
      }
    });
  });

  // Function to display image previews
  function readURL(input, targetId) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $(targetId).attr('src', e.target.result).show();
      }
      reader.readAsDataURL(input.files[0]);
    } else {
      $(targetId).attr('src', '').hide();
    }
  }

  // Handle image changes for preview
  $("#image1").change(function () { readURL(this, '#responseImage1'); });
  $("#image2").change(function () { readURL(this, '#responseImage2'); });
  $("#image3").change(function () { readURL(this, '#responseImage3'); });
  $("#image4").change(function () { readURL(this, '#responseImage4'); });
});



// update code starts
    $(document).ready(function () {

    function validatePrices() {
        var originalPrice = $("#edit_originalPrice").val();
        var discountPrice = $("#edit_discountPrice").val();

        var isValid = true;

        if (isNaN(originalPrice) || originalPrice === "") {
            $("#update_originalPriceErrorMessage").html("Original Price must be numeric.");
            isValid = false;
        } else {
            $("#update_originalPriceErrorMessage").html("");
        }

        if (isNaN(discountPrice) || discountPrice === "") {
            $("#update_discountPriceErrorMessage").html("Discount Price must be numeric.");
            isValid = false;
        } else {
            $("#update_discountPriceErrorMessage").html("");
        }

        return isValid;
    }

    $("#edit_originalPrice").on("input", function () {
        validatePrices();
    });

    $("#edit_discountPrice").on("input", function () {
        validatePrices();
    });

    function validateFields() {
        var productName = $("#edit_productName").val();
        var originalPrice = $("#edit_originalPrice").val();
        var discountPrice = $("#edit_discountPrice").val();
        var status = $("#edit_status").val();
        
     
        var productDetails = globalEditorEditDetails ? globalEditorEditDetails.getData() : '';
        var productDescription = globalEditorEditDescriptions ? globalEditorEditDescriptions.getData() : '';
        
        var errorMessage = false;

        if (productName === "" || originalPrice === "" || discountPrice === "" || productDetails === "" || productDescription === "" || status === "") {
            $("#updateErrorMessage").html("Please fill all the details.");
            errorMessage = true;
        } else {
            $("#updateErrorMessage").html("");
        }

        if (!validatePrices()) {
            errorMessage = true;
        }

        return !errorMessage; 
    }

    $('#update-product').on('click', function (e) {
        e.preventDefault(); 

        if (!validateFields()) {
            return false; 
        }

        var productDetails = globalEditorEditDetails ? globalEditorEditDetails.getData() : '';
        console.log("Product Details Content: ", productDetails);

        var productDescription = globalEditorEditDescriptions ? globalEditorEditDescriptions.getData() : '';
        console.log("Product Description Content: ", productDescription);

        var formData = new FormData();
        formData.append('productId', $("#edit_productId").val());
        formData.append('productName', $("#edit_productName").val());
        formData.append('originalPrice', $("#edit_originalPrice").val());
        formData.append('discountPrice', $("#edit_discountPrice").val());
        formData.append('productDetails', productDetails); 
        formData.append('productDescription', productDescription); 
        formData.append('status', $("#edit_status").val());

      
        if ($("#image1")[0].files[0]) formData.append('image1', $("#image1")[0].files[0]);
        if ($("#image2")[0].files[0]) formData.append('image2', $("#image2")[0].files[0]);
        if ($("#image3")[0].files[0]) formData.append('image3', $("#image3")[0].files[0]);
        if ($("#image4")[0].files[0]) formData.append('image4', $("#image4")[0].files[0]);


        $.ajax({
            type: "POST",
            url: "xhr/update-products", 
            data: formData,
            processData: false, 
            contentType: false, 
            dataType: "json", 
            success: function (response) {
                if (response.successMessage) {
                    swal("Success!", response.successMessage, "success");
                    setTimeout(function () {
                        window.location.reload(); 
                    }, 2000);
                } else if (response.errorMessage) {
                    swal("Error!", response.errorMessage, "error");
                }
            },
            error: function (xhr, status, error) {
                swal("Error!", "Something went wrong. Please try again.", "error");
            }
        });
    });
});

// update code ends



// delete code start

    $(function () {
        $('#delete-product').on('click', function () {
            
            var productId = $("#edit_productId").val();
            var formData = new FormData();
            formData.append('productId', productId);
            if (confirm('Are you sure you want to delete this user?')) {
                $.ajax({
                    type: "POST", 
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json", 
                    url: "xhr/delete-product",
                    data: formData,
                    success: function(response){
                    if(response.successMessage){
                        // showSuccessMessage ();
                        swal("Success!",response.successMessage+" Reloading", "success");
                        
                        setTimeout(function () {
                        window.location.reload();
                        }, 3000);   
                        
                    } else if (response.errorMessage) {
                        swal("Error!", response.errorMessage, "error");
                    }
                    
                    },
                    error: function(error){
                    swal("Error!", "Something went wrong", "error");
                    
                    }
                });
            } else {
                alert('User deletion aborted.');
            }
            
                
            
        });
    });
    // delete code ends
    </script>
  </body>
</html>
