<?php include("include/head.php")?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">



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
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Manage Account</div>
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
                        Click here to Create Account<i class="material-icons-outlined">expand_circle_down</i>
          </button>
          <!-- <button class="btn btn-primary mb-3" id="toggle-form">click here to add products</button> -->
          <!-- toggle ends -->
        <div class="row"id="form-row" style="display: none;">
          <div class="col-12 col-xl-12">
            <div class="card">
              <div class="card-body p-4">
                <h5 class="mb-4">Create Account</h5>

                <form class="row g-3">
                  <div class="col-md-6">
                    <label for="input4" class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="full_name" placeholder="Full Name" id="fname" />
                   
                  </div>
                  <div class="col-md-6">
                    <label for="input4" class="form-label">Email</label>
                    <input type="text" class="form-control" name="email" id="email" placeholder="Enter Email" />
                    <p style="color: red;" id="email-error"></p>
                  </div>
                  <div class="col-md-6">
                    <label for="input4" class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter Phone Number" />
                    <p style="color: red;" id="phone-error"></p>

                  </div>
                  <div class="col-md-6">
                    <label for="input4" class="form-label">Company Name</label>
                    <input type="text" class="form-control" name="company" id="company" placeholder="Enter Company Name" />
                    
                  </div>
                  <div class="col-md-6">
                      <label for="image_category" class="form-label">Seller/Farmer</label>
                      <select class="form-control" name="userType" id="userType">
                          <option value="" selected>Select Category</option>
                          <option value="Farmer">Farmer</option>
                          <option value="Seller">Seller</option>
                          
                      </select>
                  </div>

                  <div class="col-md-6">
                      <label for="image_upload" class="form-label">Documents <span style="color: #156cf2">(must be less than 200kb)</span></label><br>
                          <small class="text-muted d-block mb-2">(File types allowed: jpg or pdf or png or jpeg)</small>
                      <input type="file" class="form-control" name="company" accept=".pdf, .jpg, .jpeg, .png" id="image_upload" placeholder="Upload PDF or Image" required>
                      <figure class="image-container">
                         <img id="chosen-image" width="100px" height="100px" style="display:none;" />
                          <iframe id="pdfViewer" style="display:none;" width="100%" height="300px"></iframe>
                      </figure>
                  </div>
                  <div class="col-md-6">
                    <label for="input4" class="form-label">Create Password</label>
                    <input type="text" class="form-control" name="product_name" placeholder="Enter Password" id="password" />
                   
                  </div>

                  
                  
                  

                  <div class="col-md-12"><p id="formErrorMessage" style="color: red"></p></div>
                  <div class="col-md-12">
                    <div class="d-md-flex d-grid align-items-center gap-3">

                      
                      <button type="button" class="btn btn-grd-primary px-4" id="add-seller">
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
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Seller/Farmer Details</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                  <a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                
              </ol>
            </nav>
          </div>
          <!-- <div class="ms-auto">
            <div class="btn-group">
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
            </div>
          </div> -->
        </div>
        <!--end breadcrumb-->
          
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table id="example2" class="table table-striped table-bordered">
                  <thead>
                    
                    <tr>
                      <th>Sl. no.</th>
                      <!-- <th>OrderId</th> -->
                      <th>Id</th>
                      <th>name</th>
                      <th>email</th>
                      <th>companyName</th>
                      <th>profileImg</th>
                      <th>companyDocs</th>
                      <th>User Type</th>
                      <th>registerDate</th>
                      <th>Date Updated</th>
                   
                   
                  
                      
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                      $readCart = $crud->Read('admin', "`userType`='Farmer' OR `userType`='Seller'");
                      if ($readCart) {
                          $n = 0;
                          foreach ($readCart as $readKey) {
                             
                              $Id = $readKey['id'];
                              $name = $readKey['username'];
                              $email = $readKey['email'];
                              $profileImg = $readKey['user_image'];
                              $companyName = $readKey['company'];
                              $companyDocs = $readKey['seller_docs'];
                              $registerDate = $readKey['register_date'];
                              $userType = $readKey['userType'];
                              $formatted_date = date("d-M-Y", strtotime($registerDate));
                              $updateDate=$readKey['date_updated'];
                              $formatted_updated_date = date("d-M-Y", strtotime($updateDate));

                          
                              
                              

                    ?>
                    <tr>
                      <td><?php echo ++$n; ?></td>
                    

                      <td><?php echo $Id; ?></td> 
                      <td><?php echo $name; ?></td> 
                      <td><?php echo $email; ?></td> 
                      <td><?php echo $companyName; ?></td> 
                     
                      <td>
                          <?php 
                              
                              $imagePath = !empty($profileImg) ? "../admin/$profileImg" : "assets/images/avatars/user.png";
                          ?>
                          <a href="<?php echo $imagePath; ?>" target="_blank">
                              <img src="<?php echo $imagePath; ?>" alt="profile image" class="img-fluid" width="30">
                          </a>
                      </td>
                      <td class="text-center">
                          <?php
                            
                              $docPath = "../admin/$companyDocs";
                              $fileExtension = pathinfo($companyDocs, PATHINFO_EXTENSION);
                          ?>
                          <?php if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                              
                              <a href="<?php echo $docPath; ?>" target="_blank">
                                  <img src="<?php echo $docPath; ?>" alt="Document Image" class="img-fluid" width="50">
                              </a>
                          <?php elseif (strtolower($fileExtension) === 'pdf'): ?>
                             
                              <a href="<?php echo $docPath; ?>" target="_blank" style="display: flex; justify-content: center; align-items: center; height: 100%;">
                                  <i class="fa fa-file-pdf-o" style="font-size: 30px; color: red;"></i>
                              </a>
                          <?php else: ?>
                              
                              <span class="text-muted">Unsupported file type</span>
                          <?php endif; ?>
                      </td>



                      <td><?php echo $userType; ?></td>
                     
                      <td><?php echo $formatted_date; ?></td>
                      <td><?php echo $formatted_updated_date; ?></td>
                     
                     
                      <td>
                         <a href="<?php echo $readKey['id']; ?>" class="badge bg-grd-danger edit-user" type="button" data-bs-toggle="modal"  data-bs-target="#editModal" onclick="openEditForm(this)" data-id="<?php echo $readKey['id']; ?>" >
                          Edit
                        </a>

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


    <!-- edit modal starts -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Payment Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editProductForm" enctype="multipart/form-data">
            <div class="row">
              <!-- Full Name Input -->
              <div class="col-md-6 mb-3">
                <label for="fname" class="form-label">Full Name</label>
                <input type="text" class="form-control" name="full_name" placeholder="Full Name" id="edit_fname" />
                <input type="hidden" class="form-control" name="full_name" placeholder="Full Name" id="edit_userId" />
              </div>

              <!-- Email Input -->
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control validate-email" name="email" id="edit_email" placeholder="Enter Email" />
                <p style="color: red;" id="edit-email-error"></p>
              </div>

              <!-- Phone Input -->
              <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control validate-phone" name="phone" id="edit_phone" placeholder="Enter Phone Number" />
                <p style="color: red;" id="edit-phone-error"></p>
              </div>

              <!-- Company Name Input -->
              <div class="col-md-6 mb-3">
                <label for="company" class="form-label">Company Name</label>
                <input type="text" class="form-control" name="company" id="edit_company" placeholder="Enter Company Name" />
              </div>

              <!-- User Type Select -->
              <div class="col-md-6 mb-3">
                <label for="userType" class="form-label">Seller/Farmer</label>
                <select class="form-control" name="userType" id="edit_userType">
                  <option value="" selected>Select Category</option>
                  <option value="Farmer">Farmer</option>
                  <option value="Seller">Seller</option>
                </select>
              </div>

              <!-- Documents Upload -->
              <div class="col-md-6 mb-3">
                          <label for="image_upload" class="form-label">Documents <span style="color: #156cf2">(must be less than 200kb)</span></label><br>
                          <small class="text-muted d-block mb-2">(File types allowed: jpg or pdf or png or jpeg)</small>
                          <input type="file" class="form-control" name="image" accept=".pdf, .jpg, .jpeg, .png" id="aboutImage" placeholder="Upload PDF or Image" required>
                          <figure class="image-container mt-2">

                            <img id="responseImage" width="100px" height="100px" style="display:none;" />

                            <iframe id="responsePDF" style="display:none;" width="100%" height="200px"></iframe>

                            <div id="pdfIcon" style="display:none;">
                              <img src="path-to-pdf-icon.png" width="100px" height="100px" />
                            </div>
                          </figure>
                        </div>
            </div> <!-- End row -->
          </form>
        </div>
        <div class="modal-footer">
          <p id="updateErrorMessage" class="text-danger"></p>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-grd btn-grd-danger px-5" id="delete-user">Delete</button>
          <button type="button" class="btn btn-grd btn-grd-info px-5" id="update-user">Save changes</button>
        </div>
      </div>
    </div>
  </div>

    <!-- edit modal ends -->

    <!--start overlay-->
    <div class="overlay btn-toggle"></div>
    <!--end overlay-->

    <!--start footer-->
    <?php include("include/footer.php");?>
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
    
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/super-build/ckeditor.js"></script>
    <!-- <script src="plugins/sweetalert/sweetalert.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
 
  let globalEditorEditDetails;

  let globalEditorEditDescriptions;
    
    function initializeCKEditor() {
    const editors = document.querySelectorAll("#edit_productDetails, #edit_productDescription");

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
                 if (element.id === 'edit_productDetails') {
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
<script type="text/javascript">
    $(document).ready(function () {
    $("#toggle-form").click(function () {
      $("#form-row").slideToggle(); // Toggle the form's visibility
    });
  });

  </script>
<!-- zoom effect starts -->


<script type="text/javascript">
    
    function previewFile(input, previewId) {
        var file = input.files[0];
        var reader = new FileReader();
        var previewImage = document.getElementById(previewId);

        var fileExtension = file.name.split('.').pop().toLowerCase();

        
        if (fileExtension === 'jpg' || fileExtension === 'jpeg' || fileExtension === 'png') {
            reader.onload = function (e) {
                previewImage.style.display = 'block'; 
                previewImage.src = e.target.result;   
                document.getElementById('pdfViewer').style.display = 'none'; 
            };
            reader.readAsDataURL(file); 
        }
        // If the file is a PDF
        else if (fileExtension === 'pdf') {
            var objectURL = URL.createObjectURL(file);
            document.getElementById('pdfViewer').style.display = 'block'; 
            document.getElementById('pdfViewer').src = objectURL;       
            previewImage.style.display = 'none'; 
        } else {
            alert('Please upload a valid image or PDF file.');
        }
    }

    document.getElementById('image_upload').addEventListener('change', function () {
        previewFile(this, 'chosen-image'); 
    });
</script>

<!-- zoom effect ends -->
     <script type="text/javascript">
    $(function () {
    
        $(document).on('click', '.verify, .notverify', function (e) {
            e.preventDefault();

            var element = $(this);
            var userId = element.data('id'); 
            var status = element.data('status'); 

            $.ajax({
                type: "POST",
                dataType: "json",
                url: "xhr/verify-seller-farmer", 
                data: { 
                    userId: userId,
                    status: status 
                },
                success: function (response) {
                    if (response.success) {
                        
                        swal("Success!", response.message, "success")
                            setTimeout(function () {
                            window.location.reload();
                        }, 30);
                    } else {
                        swal("Error!", response.message || "Unable to update status", "error");
                    }
                },
                error: function (error) {
                    swal("Error!", "Something went wrong", "error");
                }
            });
        });
    });
</script>
<script type="text/javascript">
  $(document).ready(function () {
    // Email Validation
    $('.validate-email').on('blur', function () {
        var email = $(this).val();
        var errorElementId = $(this).attr('id') === 'email' ? '#email-error' : '#edit-email-error';
        var buttonId = $(this).attr('id') === 'email' ? '#add-seller' : '#update-user' ;

        $.ajax({
            url: 'xhr/validate-email',
            type: 'POST',
            data: { email: email },
            success: function (response) {
                if (response === 'invalid') {
                    $(errorElementId).text('Invalid Email address').css('color', 'red');
                    $(buttonId).prop("disabled", true);
                } else if (response === 'exists') {
                    $(errorElementId).text('Email already exists').css('color', 'red');
                    $(buttonId).prop("disabled", true);
                } else {
                    $(errorElementId).text('').css('color', '');
                    $(buttonId).prop("disabled", false);
                }
            }
        });
    });

    // Phone Validation
    $('.validate-phone').on('blur', function () {
        var phone = $(this).val();
        var errorElementId = $(this).attr('id') === 'phone' ? '#phone-error' : '#edit-phone-error';
        var buttonId = $(this).attr('id') === 'phone' ? '#add-seller' : '#update-user';

        $.ajax({
            url: 'xhr/validate-phone',
            type: 'POST',
            data: { phone: phone },
            success: function (response) {
                if (response === 'invalid') {
                    $(errorElementId).text('Invalid Phone Number').css('color', 'red');
                    $(buttonId).prop("disabled", true);
                } else if (response === 'exists') {
                    $(errorElementId).text('Phone Number already exists').css('color', 'red');
                    $(buttonId).prop("disabled", true);
                } else {
                    $(errorElementId).text('').css('color', '');
                    $(buttonId).prop("disabled", false);
                }
            }
        });
    });
});

</script>

<!-- <script>
$(document).ready(function () {
    
    $('#email').on('blur', function () {
        var email = $(this).val();
        $.ajax({
            url: 'xhr/validate-email', 
            type: 'POST',
            data: { email: email },
            success: function (response) {
                if (response === 'invalid') {
                    $('#email-error').text('Invalid Email address').css('color', 'red');
                    $("#add-seller").prop("disabled", true);
                } else if (response === 'exists') {
                    $('#email-error').text('Email already exists').css('color', 'red');
                    $("#add-seller").prop("disabled", true);
                } else {
                    $('#email-error').text('').css('color', ''); 
                    $("#add-seller").prop("disabled", false);
                }
            }
        });
    });

    
    $('#phone').on('blur', function () {
    var phone = $(this).val();
        $.ajax({
            url: 'xhr/validate-phone', 
            type: 'POST',
            data: { phone: phone },
            success: function (response) {
                if (response === 'invalid') {
                    $('#phone-error').text('Invalid Phone Number').css('color', 'red');
                    $("#add-seller").prop("disabled", true);
                } else if (response === 'exists') {
                    $('#phone-error').text('Phone Number already exists').css('color', 'red');
                    $("#add-seller").prop("disabled", true);
                } else {
                    $('#phone-error').text('').css('color', ''); 
                    $("#add-seller").prop("disabled", false);
                }
            }
        });
    });
});
</script> -->
<script>
        $(function () {
            $('#add-seller').on('click', function (event) {
                event.preventDefault();
                // Retrieve form values
                var fname = $("#fname").val();
                console.log(fname);
                var phone = $("#phone").val();
                var userType=$("#userType").val();
                var email = $("#email").val();
                var password = $("#password").val();
                var cname = $("#company").val();
                
                var imageFile = $("#image_upload")[0].files[0];
                

                // Creating a FormData object for file upload
                var formData = new FormData();
                formData.append('fname', fname);
                formData.append('phone', phone);
                formData.append('userType', userType);
                
                formData.append('email', email);
                formData.append('password', password);
                formData.append('company', cname);
                
                formData.append('image', imageFile);
                

                // Validating form fields
                if (fname==null || fname=='' ||phone==null || phone=='' || email==null || email=='' || company==null || company==''|| password==null || password==''  || userType==null || userType=='' || imageFile==null || imageFile=='') {
                    $("#formErrorMessage").html("Fill all the details to continue ...");
                    $("#add-seller").preventDefault;                  
                }else{
                // Displaying a loading spinner or message while processing the form               
                $("#formErrorMessage").html("");
                // Making an AJAX request to the server
                $.ajax({
                    type: "POST",
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json",
                    url: "xhr/seller-registration",
                    mimeType: 'multipart/form-data',
                    data: formData,
                    beforeSend:function(){
                        $("#add-seller").hide();
                        $("#add-student-dummy").show();
                    },
                    success: function (response) {
                        // Handle the response from the server
                        $("#add-seller").show();
                        $("#add-student-dummy").hide();
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                head: 'Registration successful',
                                // title:'Check your email for application process',
                                showConfirmButton: true,
                                timer: 2000
                            }).then(function () {
                                 window.location.reload(); // Reload the page
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Registration failed',
                                html: `<span style="color: red;">${response.message}</span>`
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request failed',
                            text: 'Something went wrong'
                        });
                    },
                    complete: function () {
                        // Re-enable the button after request completion
                        $("#add-seller").prop("disabled", false);
                    }
                });
                }
                





            });
        });
        $(function () {
 
    $('.edit-user').on('click', function () {
      var userID = $(this).data('id');
      $.ajax({
        type: "POST",
        dataType: "json",
        url: "xhr/edit-user",
        data: { userID: userID },
        success: function(response) {
    
          $("#edit_userId").val(response.userId);
          $("#edit_fname").val(response.username);
          $("#edit_email").val(response.email);
          $("#edit_phone").val(response.phone);
          $("#edit_company").val(response.company);
          $("#edit_userType").val(response.userType);

          var filePath = response.image;

          if (filePath) {
          
            var fileExtension = filePath.split('.').pop().toLowerCase();

            if (['jpg', 'jpeg', 'png'].includes(fileExtension)) {
              $('#responseImage').attr('src', filePath).show(); 
              $('#responsePDF').hide(); 
              $('#pdfIcon').hide();
            } 
   
            else if (fileExtension === 'pdf') {
              $('#responsePDF').attr('src', filePath).show();
              $('#responseImage').hide(); 
              $('#pdfIcon').hide();
            } 
            else {
   
              $('#responseImage').hide();
              $('#responsePDF').hide();
              $('#pdfIcon').show();
            }
          }
        },
        error: function(error) {
          swal("Error!", "Something went wrong", "error");
        }
      });
    });
  });

  function readURL(input) {
    if (input.files && input.files[0]) {
      var file = input.files[0];
      var reader = new FileReader();

      if (file.type.startsWith('image/')) {
        reader.onload = function (e) {
          $('#responseImage').attr('src', e.target.result).show();
          $('#responsePDF').hide();
          $('#pdfIcon').hide(); 
        };
        reader.readAsDataURL(file);
      }

      else if (file.type === 'application/pdf') {
        var url = URL.createObjectURL(file);
        $('#responsePDF').attr('src', url).show();
        $('#responseImage').hide(); 
        $('#pdfIcon').hide(); 
      } else {

        $('#responseImage').hide();
        $('#responsePDF').hide();
        $('#pdfIcon').show(); 
      }
    } else {
      $('#responseImage').hide();
      $('#responsePDF').hide();
      $('#pdfIcon').hide();
    }
  }

  $("#aboutImage").change(function() {
    readURL(this);
  });

    $(function () {
        $('#update-user').on('click', function () {
            var userId = $("#edit_userId").val();
             // alert(userId);
            var fname = $("#edit_fname").val();
            var email = $("#edit_email").val();
            var phone = $("#edit_phone").val();
            var company = $("#edit_company").val();
            var userType = $("#edit_userType").val();
            var file = $("#aboutImage")[0].files[0];

            var formData = new FormData();
            formData.append('userId', userId);
            formData.append('fname', fname);
            formData.append('email', email);
            formData.append('phone', phone);
            formData.append('company', company);
            formData.append('userType', userType);
            if (file) {
                formData.append('image', file);
            }

            if (!userId || !fname || !email || !phone || !company || !userType) {
                $("#updateErrorMessage").html("Fill all the details to continue...");
            } else {
                $("#updateErrorMessage").html("");
                $.ajax({
                    type: "POST",
                    url: "xhr/update-user",
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    data: formData,
                    success: function (response) {
                        console.log("Response:", response);
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                // text: 'Check your email for the application process.',
                                showConfirmButton: true,
                                timer: 2000
                            }).then(function () {
                                window.location.reload(); 
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Update failed',
                                html: `<span style="color: red;">${response.message || 'Unknown error occurred.'}</span>`
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request failed',
                            text: 'Something went wrong. Please try again later.'
                        });
                    }

                });
            }
        });
    });


    $(function () {
        $('#delete-user').on('click', function () {
            
            var userId = $("#edit_userId").val();
            var formData = new FormData();
            formData.append('userId', userId);
            if (confirm('Are you sure you want to delete this user?')) {
                $.ajax({
                    type: "POST", 
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json", 
                    url: "xhr/delete-user",
                    data: formData,
                    success: function (response) {
                        console.log("Response:", response);
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                // text: 'Check your email for the application process.',
                                showConfirmButton: true,
                                timer: 2000
                            }).then(function () {
                                window.location.reload(); 
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Deletion failed',
                                html: `<span style="color: red;">${response.message || 'Unknown error occurred.'}</span>`
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request failed',
                            text: 'Something went wrong. Please try again later.'
                        });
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
