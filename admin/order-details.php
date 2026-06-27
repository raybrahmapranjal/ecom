<?php include("include/head.php")?>
<!--  -->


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
          <div class="breadcrumb-title pe-3">Customers Order Details</div>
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
                      <th>OrderId</th>
                      <th>Customer Id</th>
                      <th>Customer Name</th>
                      <th>Seller ID</th>
                      <th>Product Id</th>
                      <th>Product Name</th>
                      <th>Product Image</th>
                      <th>Product Price</th>
                      <th>Category Name</th>
                      <th>Quantity(in kg) </th>
                      <th>Total Price</th>
                      <th>Shipping Address</th>
                      <th>Order Date</th>
                      <th>Shipping Date</th>
                      <th>Delivery Date</th>
                      <th>Payment Status</th>
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                      $readProducts = $crud->Read('customers_order', "1");
                      if ($readProducts) {
                          $n = 0;
                          foreach ($readProducts as $readKey) {
                              $cat_Id = $readKey['category_id'];
                              $p_Id = $readKey['product_id'];
                              $c_Id = $readKey['customer_Id'];
                              $orderDate = $readKey['order_date'];
                              $formatted_date = date("d-M-Y", strtotime($orderDate));
                              // $product_name = $readKey['product_name'];
                              $readCustomerName = $crud->Read('customer_details', "`customer_Id`='$c_Id'");
                              $customer_name = $readCustomerName ? $readCustomerName[0]['customer_name'] : "Unknown";
                              // Fetch the category name using categoryId
                              $readProduct = $crud->Read('product_details', "`product_id`='$p_Id'");
                              $product_name = $readProduct ? $readProduct[0]['product_name'] : "Unknown";
                              $product_price = $readProduct ? $readProduct[0]['new_price'] : "Unknown";
                              $product_img = $readProduct ? $readProduct[0]['img1'] : "Unknown";
                              $readCategory = $crud->Read('categories', "`cat_id`='$cat_Id'");
                              $category_name = $readCategory ? $readCategory[0]['cat_name'] : "Unknown";

                    ?>
                    <tr>
                      <td><?php echo ++$n; ?></td>
                      <td><?php echo $readKey['orderId']; ?></td>

                      <td><?php echo $readKey['customer_Id']; ?></td> 
                      <td><?php echo $customer_name; ?></td> 
                      <td><?php echo $readKey['seller_id']; ?></td> 
                      <td><?php echo $readKey['product_id']; ?></td>
                      <td><?php echo $product_name; ?></td>
                      <td><img src="<?php echo $product_img; ?>" alt="Image 1" class="img-fluid" width="50"></td>
                      <td><?php echo $product_price; ?></td>
                      <td><?php echo $category_name; ?></td>
                      <td><?php echo $readKey['quantity']; ?></td>
                      <td><?php echo $readKey['total_price']; ?></td>
                      <td><?php echo $readKey['address']; ?></td>
                      <td><?php echo $formatted_date; ?></td>
                      <td><?php echo $readKey['shipping_date']; ?></td>
                      <td><?php echo $readKey['delivery_date']; ?></td>
                      <!-- <td><?php echo $readKey['date_uploaded']; ?></td> -->
                      <td>
                          <?php 
                          if ($readKey['payment_status'] == 0) {
                              echo '<span class="badge bg-grd-warning">pending</span>';
                          } elseif($readKey['payment_status'] == 1) {
                              echo '<span class="badge bg-grd-success">success</span>';
                          }elseif($readKey['payment_status'] == 2) {
                              echo '<span class="badge bg-grd-danger">not paid</span>';
                          }
                          ?>
                      </td>
                      <td>
                        <a href="<?php echo $readKey['orderId']; ?>" class="badge bg-grd-primary edit-payment" type="button" data-bs-toggle="modal"  data-bs-target="#editModal" onclick="openEditForm(this)" data-id="<?php echo $readKey['orderId']; ?>" >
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
          <h5 class="modal-title" id="editModalLabel">Edit Payment Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editProductForm" enctype="multipart/form-data">
            <!-- Product Name Input -->
            
            <!-- Status -->
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <!-- <input type="hidden" id="orderId" name=""> -->
              <select class="form-control" name="status" id="edit_status" aria-label="Default select example">
                <option selected>select</option>
                <option value="0">pending</option>
                <option value="1">success</option>
                <option value="2">not paid</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <p id="updateErrorMessage" class="text-danger"></p>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <!-- <button type="button" class="btn btn-grd btn-grd-danger px-5" id="delete-product">Delete</button> -->
          <button type="button" class="btn btn-grd btn-grd-info px-5" id="update-payment-status">Save changes</button>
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
    <script src="plugins/sweetalert/sweetalert.min.js"></script>
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/super-build/ckeditor.js"></script>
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
    </script>
    <script type="text/javascript">
        
        $(function () {
    // Delegate the event to the parent container, such as the table or the document
    $(document).on('click', '.edit-payment', function () {
        var orderId = $(this).data('id');
        $('#orderId').val(orderId);
        
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "xhr/edit-payment-status",
            data: { orderId: orderId },
            success: function (response) {
                $("#orderId").val(response.orderId);

                $("#edit_status").val(response.status);
               
            },
            error: function (error) {
                swal("Error!", "Something went wrong", "error");
            }
        });
    });
});




    $(function () {
    $('#update-payment-status').on('click', function () {
        // Retrieving form values

        var orderId = $("#orderId").val();
        
        var status = $("#edit_status").val();
       

        // Creating a FormData object for file upload
        var formData = new FormData();
       
         formData.append('orderId', orderId);
        
        formData.append('status', status);
        

        // Validating form fields
        if (status === "" || status === null) {
            $("#updateErrorMessage").html("Fill all the details to continue...");
            // Preventing the default form submission if validation fails
            return false;
        } else {
            // Clearing error messages
            $("#formErrorMessage").html("");
           

            // Displaying a loading spinner or message while processing the form
            // $("#update-course").css("display", "none");
            // $("#add-user-dummy").css("display", "inline-block");

            // Making an AJAX request to the server
            $.ajax({
                type: "post",
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                url: "xhr/update-payment-status",
                mimeType: 'multipart/form-data',
                data: formData,
                success: function (response) {
                    // Handling success response
                    if (response.successMessage) {
                        swal("Success!", response.successMessage  + " Reloading", "success");
                         $("#update-student").css("display", "none");
                        // Reloading the page after a delay
                        setTimeout(function () {
                            window.location.reload();
                        }, 1000);
                    } else if (response.errorMessage) {
                        // Handling error response
                        swal("Error!", response.errorMessage, "error");
                        // Restoring the form button after an error
                        $("#add-user-dummy").css("display", "none");
                        $("#update-student").css("display", "inline-block");
                    }
                },
                error: function (error) {
                    // Handling AJAX request error
                    swal("Error!", "Something went wrong", "error");
                }
            });
        }
    });
});

    
    
    </script>

  </body>
</html>
