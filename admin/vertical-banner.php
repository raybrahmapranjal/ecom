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
          <div class="breadcrumb-title pe-3">Add Vertical Banners</div>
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
                    <h5 class="mb-3">Banner Name</h5>
                    <input
                      type="text"
                      class="form-control"
                      name="banner_name"
                      id="banner_name"
                      placeholder="Write category name"
                    />
                  </div>

                  <div class="mb-4">
                    <h5 class="mb-3">Banner Image</h5>
                    <!-- <input type="file" name="cat_image" id="cat_image" class="form-control"/> -->
                    <input type="file" class="form-control" name="image" accept="image/*" id="image_upload" required>
                    <figure class="image-container">
                        <img id="chosen-image" class="image-style" style="max-width: 200px;margin-top: 10px">
                    </figure>
                    <!-- <input
                      type="file"
                      name="cat_image"
                       id="fancy-file-upload"
                      accept=".jpg, .png, image/jpeg, image/png" -->
                    
                  </div>
                  <div class="mb-4">
                      <h5 class="mb-3">Select Category</h5>
                      <select class="form-control" name="category" id="category" onchange="fetchSellerId(this.value)">
                          <option value="" selected>Select Name</option>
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

                  <div class="col">
                    <p id="formErrorMessage" style="color: red;"></p>
                    <button type="button" id="add-vertical-banner" class="btn btn-outline-warning px-4 d-flex gap-2">
                      <i class="material-icons-outlined">cloud_upload</i> Upload
                    </button>
                    <!-- <input type="button" id="add-cat-dummy" name="" value="Loading..." class="btn btn-success"> -->
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-12">
              <h4>Banners</h4>
              <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="example2" class="table table-striped table-bordered">
                    <thead>
                      
                      <tr>
                        <th>Sl. no.</th>
                        <th>Banner Name</th>
                        <th>Image</th>
                        <th>Category ID</th>  
                        <th>Date Uploaded</th>
                        <!-- <th>Date Edited</th> -->
                        <th>Status</th>
                        
                        <th>Action</th>
                      </tr>
                      </thead>
                      <tbody>
                      <?php 

                      $categories = [];
                      $categoryResults = $crud->Read('categories', "1");
                      if ($categoryResults) {
                          foreach ($categoryResults as $category) {
                              $categories[$category['cat_id']] = $category['cat_name'];
                      }

                      $readSliders = $crud->Read('vertical_banner', "1 ORDER BY date_uploaded DESC");
                      if ($readSliders) {
                          $n = 0;
                          foreach ($readSliders as $readKey) {
                              $id = $readKey['id'];
                              $name = $readKey['name'];
                              $image = $readKey['image'];
                              $cat_ID = $readKey['cat_ID'];
                              $date_uploaded = $readKey['date_uploaded'];
                              $formatted_date = date("d-M-Y", strtotime($date_uploaded));

                              $cat_name = isset($categories[$cat_ID]) ? $categories[$cat_ID] : 'Unknown Category';
                      ?>
                      <tr>
                          <td><?php echo ++$n; ?></td>
                          <td><?php echo htmlspecialchars($name); ?></td>
                          
                          <td><img src="<?php echo htmlspecialchars($image); ?>" alt="Image" class="img-fluid" width="50"></td>
                          <td><?php echo htmlspecialchars($cat_name); ?></td>
                          
                          <td><?php echo htmlspecialchars($formatted_date); ?></td>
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
                              <a href="<?php echo $id; ?>" class="badge bg-grd-danger edit-vertical-banner" type="button" data-bs-toggle="modal" data-bs-target="#editModal" onclick="openEditForm(this)" data-id="<?php echo $id; ?>" >
                                  Edit
                              </a>
                          </td>
                      </tr>
                      <?php 
                          }
                      }
                      }
                      ?>

                      <!-- Repeat for more products -->
                    </tbody>
                  </table>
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
          <button type="button" class="btn btn-grd btn-grd-danger px-5" id="delete-vertical-banner">Delete</button>
          <button type="button" class="btn btn-grd btn-grd-info px-5" id="update-vertical-banner">Save changes</button>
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
    function previewImage(input, previewId) {
        var fileInput = input;
        var file = fileInput.files[0];
        var reader = new FileReader();
        var previewImage = document.getElementById(previewId);

        reader.onload = function (e) {
            previewImage.src = e.target.result;
        };

        reader.readAsDataURL(file);
    }

    document.getElementById('image_upload').addEventListener('change', function () {
        previewImage(this, 'chosen-image');
    });

    // document.getElementById('upload-button2').addEventListener('change', function () {
    //     previewImage(this, 'chosen-image2');
    // });
</script>
    <script type="text/javascript">
      $(function () {
    
    function validateFields() {
        var banner_name = $("#banner_name").val();
        var category = $("#category").val();
        var file = $("#image_upload")[0].files[0];

        if (!banner_name || !file || !category) {
            $("#formErrorMessage").html("Please fill in all the details to continue.");
            return false;
        }

        $("#formErrorMessage").html("");
        return true;
    }

    $("#banner_name, #image_upload, #category").on("input change", function () {
        validateFields();
    });

    
          $("#add-vertical-banner").on("click", function (e) {
              e.preventDefault(); 

            
              if (!validateFields()) {
                  return false;
              }

              var formData = new FormData();
              formData.append("banner_name", $("#banner_name").val());
              formData.append("category", $("#category").val());
              formData.append("image", $("#image_upload")[0].files[0]);

              $.ajax({
                  type: "POST",
                  url: "xhr/add-vertical-banner", 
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








    $(function () {
        $('.edit-vertical-banner').on('click', function () {
        var bannerID = $(this).data('id');
        $.ajax({
            type: "POST", 
            dataType: "json",
            url: "xhr/edit-vertical-banner",
            data: {bannerID : bannerID},
            success: function(response){
                
                $("#edit_bannerId").val(response.id);
                $("#edit_banner_name").val(response.name);
                $("#edit_category").val(response.category);
                $("#edit_status").val(response.status);
                // $("#edit_email").val(response.email);
                // $("#edit_phone").val(response.phone);
                // $("#edit_user_id").val(response.user_id);
                // $("div.selectUser select").val(response.userType).change();
                // $("div.selectStatus select").val(response.status).change();
                $('#responseImage').attr("src",response.image);

                console.log(response.status);
            },
            error: function(error){
            swal("Error!", "Something went wrong", "error");
            
            }
        });
        });
    });
    function readURL(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      $('#responseImage').attr('src', e.target.result);
    }
    reader.readAsDataURL(input.files[0]);
  } else {
    $('#responseImage').attr('src', '');
  }
}

$("#aboutImage").change(function() {
  readURL(this);
});


    $(function () {
        $('#update-vertical-banner').on('click', function () {
            var bannerId = $("#edit_bannerId").val();
            var banner_name = $("#edit_banner_name").val();
            var status = $("#edit_status").val();
            var cat_id = $("#edit_category").val();
            // var email = $("#edit_email").val();
            // var phone = $("#edit_phone").val();
            // var userId = $("#edit_user_id").val();
            var file = $("#aboutImage")[0].files[0];
            // var userType = $("#edit_userType").find(":selected").val();
            // var status = $("#status").find(":selected").val();
            var formData = new FormData();
            formData.append('bannerId', bannerId);
            formData.append('cat_id', cat_id);

            formData.append('banner_name', banner_name);
            
             formData.append('image', file);
            formData.append('status', status);

            if (bannerId ===""||bannerId ===null ||banner_name===""||banner_name===null ||status===""||status===null ) {
                $("#updateErrorMessage").html("Fill all the details to continue...");
                $('#update-cat').preventDefault();
            } else  {
                    $("#updateErrorMessage").html("");
                    
                    $.ajax({
                        type: "POST", 
                        processData: false,
                        contentType: false,
                        cache: false,
                        dataType: "json", 
                        url: "xhr/update-vertical-banner",
                        data: formData,
                        success: function(response){
                        if(response.successMessage){
                            // showSuccessMessage ();
                            swal("Success!",response.successMessage+" Reloading", "success");
                            
                            setTimeout(function () {
                            window.location.reload();
                            }, 1000);   
                            
                        } else if (response.errorMessage) {
                            swal("Error!", response.errorMessage, "error");
                        }
                        
                        },
                        error: function(error){
                        swal("Error!", "Something went wrong", "error");
                        
                        }
                    });
                }
                
            
            
        });
    });

    $(function () {
        $('#delete-vertical-banner').on('click', function () {
            
            var bannerId = $("#edit_bannerId").val();
            var formData = new FormData();
            formData.append('bannerId', bannerId);
            if (confirm('Are you sure you want to delete this user?')) {
                $.ajax({
                    type: "POST", 
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json", 
                    url: "xhr/delete-vertical-banner",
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
    </script>
  </body>
</html>
