<?php include("include/head.php");?>

  <body>
    <!--start header-->
    <?php include ("include/header.php")?>
    <!--end top header-->

    <!--start sidebar-->
    <?php include("include/sidebar.php");?>
    <!--end sidebar-->

    <!--start main wrapper-->
    <main class="main-wrapper">
      <div class="main-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">My profile</div>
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
          <?php 
            $readUser = $crud->Read('admin', "`id`='$userID'");
            if ($readUser) {
                $userName = $readUser[0]['username'];
                $email = $readUser[0]['email'];
                $phone = $readUser[0]['phone'];
                $company = $readUser[0]['company'];
                $userImage = $readUser[0]['user_image']; 
            ?>
              <div class="card rounded-4">
                  <div class="card-body p-4">
                      <div class="position-relative mb-5">
                          <img
                              src="assets/images/gallery/profile-cover.html"
                              class="img-fluid rounded-4 shadow"
                              alt=""
                          />
                          <div
                              class="profile-avatar position-absolute top-100 start-50 translate-middle"
                          >
                              <?php if (empty($userImage)) { ?>
                                 
                                <div class="container text-center">
                                    <!-- Profile Image Section -->
                                    <div class="profile-image-container mb-4">
                                        
                                        <img
                                            id="userImage"
                                            src="assets/images/avatars/user.png" 
                                            class="img-fluid rounded-circle p-1 bg-grd-danger shadow"
                                            width="170"
                                            height="170"
                                            alt="User Image"
                                        />

                                        <div class="overlay">
                                          
                                            <button class="badge bg-grd-info" id="uploadBtn" onclick="document.getElementById('uploadImage').click();">
                                                Change DP
                                            </button>
                                        </div>

                                        <input type="file" id="uploadImage" style="display: none;" accept="image/*" />
                                    </div>

                                    <div class="mt-4" style="margin-top: -1.5rem !important;">
                                    
                                        <input type="text" id="userID" value="<?php echo $userID; ?>" style="display: none;" />
                                        
                                        
                                        <button class="badge bg-grd-info" id="saveImage" style="display: none;">
                                            Save Changes
                                        </button>
                                    </div>
                                </div>


                              <?php } else { ?>
                               
                                  <!-- <img
                                      src="<?php echo htmlspecialchars($userImage); ?>"
                                      class="img-fluid rounded-circle p-1 bg-grd-danger shadow"
                                      width="170"
                                      height="170"
                                      alt=""
                                  /> -->
                                  <div class="container text-center">
                                      <!-- Profile Image Section -->
                                      <div class="profile-image-container mb-4">
                                          <!-- Image that can be clicked to change the profile picture -->
                                          <img
                                              id="userImage"
                                              src="<?php echo htmlspecialchars($userImage); ?>" 
                                              class="img-fluid rounded-circle p-1 bg-grd-danger shadow"
                                              width="170"
                                              height="170"
                                              alt="User Image"
                                          />

                                          <div class="overlay">

                                              <button class="badge bg-grd-info" id="uploadBtn" onclick="document.getElementById('uploadImage').click();">
                                                  Change DP
                                              </button>
                                          </div>
                                   
                                          <input type="file" id="uploadImage" style="display: none;" accept="image/*" />
                                      </div>

                                      <div class="mt-4" style="margin-top: -1.5rem !important;">
                                          
                                          <input type="text" id="userID" value="<?php echo $userID; ?>" style="display: none;" />
                                    
                                          <button class="badge bg-grd-info" id="saveImage" style="display: none;">
                                              Save Changes
                                          </button>
                                      </div>
                                  </div>
                              <?php } ?>
                          </div>
                      </div>
                      <div
                          class="profile-info pt-5 d-flex align-items-center justify-content-between"
                      >
                          <div class="">
                              <h3><?php echo htmlspecialchars($userName); ?></h3>

                              <p class="mb-0">
                              Email: <?php echo $email;?><br />
                              Phone: <?php echo $phone;?><br/>
                              Company: <?php echo $company;?><br/>
                              Role: <?php echo $userType;?>
                              </p>
                          </div>
                            <div class="">
                                <a href="javascript:;" class="btn btn-grd-primary rounded-5 px-4 edit-profile" data-bs-toggle="modal"  data-bs-target="#editModal" onclick="openEditForm(this)" data-id="<?php echo $userID; ?>">
                                    <i class="bi bi-chat me-2"></i>Edit Profile
                                </a>
                            </div>
                      </div>
                      <!-- <div
                          class="kewords d-flex align-items-center gap-3 mt-4 overflow-x-auto"
                      >
                          <button type="button" class="btn btn-sm btn-light rounded-5 px-4">
                              UX Research
                          </button>
                          <button type="button" class="btn btn-sm btn-light rounded-5 px-4">
                              CX Strategy
                          </button>
                          <button type="button" class="btn btn-sm btn-light rounded-5 px-4">
                              Management
                          </button>
                      </div> -->
                  </div>
              </div>
          <?php } ?>


  

<style type="text/css">
  /* Container */
.container {
    max-width: 400px;
    margin: 0 auto;
    padding-top: 50px;
}

/* Profile Image Container */
.profile-image-container {
    position: relative;
    display: inline-block;
    border-radius: 50%;
    overflow: hidden;
    cursor: pointer;
}

/* Profile Image */
.profile-image-container img {
    /*border-radius: 50%;*/
    /*border: 4px solid #fff;*/
    transition: transform 0.2s ease;
}

.profile-image-container img:hover {
    transform: scale(1.05); 
}

.profile-image-container .overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    /*background-color: rgba(0, 0, 0, 0.5);*/
    border-radius: 10px;
    padding: 10px;
    display: none; /* Hidden by default */
}

.profile-image-container:hover .overlay {
    display: block;
}

#uploadBtn {
    font-size: 14px;
    font-weight: 600;
    color: white;
    border: none;
}

button {
    cursor: pointer;
}

@media (max-width: 576px) {
    .container {
        width: 90%;
    }

    .profile-image-container img {
        width: 100px;
        height: 90px;
    }
}

</style>


        <!-- Modal for Edit Profile -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Edit Profile Form -->
                    <form class="row g-4">
                        <div class="col-md-6">
                            <label for="input1" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="edit_fname" placeholder="Full Name" />
                            <input type="hidden"id="edit_userId" value="<?php echo $userID;?>" name="" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="input4" class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Email" id="edit_email" />
                        </div>
                        <div class="col-md-6">
                            <label for="input3" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit_phone" placeholder="Phone" />
                        </div>
                        <div class="col-md-6">
                            <label for="input3" class="form-label">Company</label>
                            <input type="text" class="form-control" id="edit_company" placeholder="Company" />
                        </div>
                        <div class="col-md-6">
                          <label for="status" class="form-label">Role</label>
                          <select class="form-control" name="status" id="edit_userType" aria-label="Default select example">
                            <option selected>select</option>
                            <option value="Farmer">Farmer</option>
                            <option value="Seller">Seller</option>
                          </select>
                        </div>

                        <div class="col-md-6">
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

                        <div class="col-md-12">
                          <p id="updateErrorMessage" style="color: red"></p>
                            <div class="d-md-flex d-grid align-items-center gap-3">
                              
                                <button type="button" class="btn btn-grd-primary px-4" id="update-profile">Update Profile</button>
                                <!-- <button type="button" class="btn btn-light px-4">Reset</button> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
        <!--end row-->
      </div>
    </main>
    <!--end main wrapper-->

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
    
    function previewImage(input, previewId) {
        var fileInput = input;
        var file = fileInput.files[0];
        var reader = new FileReader();
        var previewImage = document.getElementById(previewId); 

        reader.onload = function (e) {
            
            var img = new Image();
            img.src = e.target.result;

            img.onload = function () {
                if (img.width !== 200 || img.height !== 200) {
                    alert('Please select an image with a resolution of 200x200 pixels.');
                    fileInput.value = '';  
                    previewImage.src = 'assets/images/avatars/user.png';
                    document.getElementById('saveImage').style.display = 'none';  
                } else {
                   
                    previewImage.src = e.target.result;
                }
            };
        };

        if (file) {
            reader.readAsDataURL(file);
        }
    }

    document.getElementById('uploadImage').addEventListener('change', function () {
        previewImage(this, 'userImage'); 
        document.getElementById('saveImage').style.display = 'inline-block'; 
    });

    // document.getElementById('saveImage').addEventListener('click', function () {
       
    //     alert('Profile image updated successfully!');
     
    //     document.getElementById('saveImage').style.display = 'none';
    // });
  </script>


  <script type="text/javascript">
    $(function () {
        // When the save button is clicked
        $('#saveImage').on('click', function () {
            var userID = $("#userID").val(); 
            var file = $("#uploadImage")[0].files[0];  
            
            var formData = new FormData();
            formData.append('image', file);  
            formData.append('userId', userID);  
            $.ajax({
                type: "POST", 
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json", 
                url: "xhr/update-profile-img", 
                mimeType: 'multipart/form-data',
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
        });

        $('#uploadImage').on('change', function () {
            var file = this.files[0];
            if (file) {

                $('#saveImage').css('display', 'inline-block');

                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#userImage').attr('src', e.target.result); 
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
<script type="text/javascript">
  $(function () {
 
    $('.edit-profile').on('click', function () {
      var userID = $(this).data('id');
      $.ajax({
        type: "POST",
        dataType: "json",
        url: "xhr/edit-profile",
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
        $('#update-profile').on('click', function () {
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
                    url: "xhr/update-profile",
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
</script>

  </script>
  </body>
</html>
