<?php include("include/head.php");?>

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
          <div class="breadcrumb-title pe-3">Notifications</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                  <a href="index"><i class="bx bx-home-alt"></i></a>
                </li>
                
                <li class="breadcrumb-item active" aria-current="page"><a href="index">
                  Home</a>
                </li>
              </ol>
            </nav>
          </div>
          <div class="ms-auto">
            <div class="btn-group">
              <!-- <button type="button" class="btn btn-primary">Settings</button>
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
              </div> -->
            </div>
          </div>
        </div>
        <!--end breadcrumb-->
          <div class="row">
            <div class="col-12 col-lg-12">
              <div class="card">
                  <div class="card-body">

                      <div class="mb-4">
                          <h5 class="mb-3 fw-bold">Notifications</h5>

                          <?php
                          $notifications = $crud->Read('admin_notifications', "1 ORDER BY created_at DESC");

                          if ($notifications) {
                              foreach ($notifications as $note) {
                                  $id = $note['id'];
                                  $title = $note['title'];
                                  $message = $note['message'];
                                  $date = date("d M, Y h:i A", strtotime($note['created_at']));
                                  $encodedId = base64_encode($id);
                          ?>  
                            <a href="product-ordered?note=<?php echo $encodedId ; ?>">
                              <div class="notification-item d-flex align-items-start p-3 mb-3 rounded shadow-sm border">

                                  <!-- Icon -->
                                  <div class="me-3">
                                      <div class="rounded-circle d-flex justify-content-center align-items-center"
                                           style="width:50px; height:50px;
                                           background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);">
                                          <i class="fa-solid fa-bell text-white fs-5"></i>
                                      </div>
                                  </div>

                                  <!-- Content -->
                                  <div style="flex-grow:1;">
                                      <h6 class="fw-semibold mb-1 text-dark"><?php echo $title; ?></h6>
                                      <p class="mb-2 text-muted" style="font-size: 0.9rem; line-height:1.5;">
                                          <?php echo $message; ?>
                                      </p>
                                      <small class="text-secondary">
                                          <i class="fa-regular fa-clock me-1"></i> <?php echo $date; ?>
                                      </small>
                                  </div>

                              </div>
                            </a>
                          <?php
                              }
                          } else {
                              echo '<div class="alert alert-info">No notifications found.</div>';
                          }
                          ?>

                      </div>

                  </div>
              </div>

            </div>
          </div>

        <!--end row-->
      </div>
    </main>
    <!--end main wrapper-->
<style type="text/css">
  .ff_fileupload_start_upload{
    display: none;
  }
  
</style>
    <!--start overlay-->
    <div class="overlay btn-toggle"></div>
    <!--end overlay-->

    <!--start footer-->
    <?php include("include/footer.php");?>
    <!--top footer-->
    

    <!-- edit modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editProductForm" enctype="multipart/form-data">
            <!-- Product Name Input -->
            <div class="mb-3">
              <label for="productName" class="form-label">Category Name</label>
              <input type="text" class="form-control" id="edit_banner_name" name="productName" required>
              <input type="hidden" class="form-control" id="edit_bannerId" name="productId" required>
            </div>

            <!-- Image Uploads -->
            <div class="row mb-3">
              <div class="col-6">
                <label for="image1" class="form-label">Category Image</label>
                <input type="file" class="form-control" id="aboutImage" name="image" accept="image/*">
                <img id="responseImage" width="100px" height="100px" alt="Preview Image 1">
              </div>
              
            </div>
            <div class="mb-3">
              <label for="status" class="form-label">Category</label>
              <select class="form-control" name="edit_category" id="edit_category" aria-label="Default select example">
                <option value="" selected>Select Category</option>
                  <?php
                  $readUser = $crud->Read('categories', "1");
                  if (!empty($readUser)) {
                      foreach ($readUser as $row) {
                          echo '<option value="' . htmlspecialchars($row['cat_id']) . '">' . htmlspecialchars($row['cat_name']) . '</option>';
                      }
                  } else {
                      echo '<option value="" disabled>No categories available</option>';
                  }
                  ?>
              </select>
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
          <button type="button" class="btn btn-grd btn-grd-danger px-5" id="delete-banner2">Delete</button>
          <button type="button" class="btn btn-grd btn-grd-info px-5" id="update-banner2">Save changes</button>
        </div>
      </div>
    </div>
  </div>
    <!-- modal ends -->
    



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

    <script>
      $("#fancy-file-upload").FancyFileUpload({
        params: {
          action: "fileuploader",
        },
        maxfilesize: 1000000,
      });
    </script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="plugins/sweetalert/sweetalert.min.js"></script>
    
  </body>
</html>
