<?php
include("include/head.php");
?>

  <body>
    <!--start header-->
    <?php
    include("include/header.php");
    ?>
    <!--end top header-->

    <!--start sidebar-->
    <?php
    include("include/sidebar.php");
    ?>
    <!--end sidebar-->

    <!--start main wrapper-->
    <main class="main-wrapper">
      <div class="main-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">eCommerce</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                  <a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                  Products
                </li>
              </ol>
            </nav>
          </div>
          <div class="ms-auto">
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
          </div>
        </div>
        <!--end breadcrumb-->

        <div
          class="product-count d-flex align-items-center gap-3 gap-lg-4 mb-4 fw-medium flex-wrap font-text1"
        >
          <a href="javascript:;"
            ><span class="me-1">All</span
            ><span class="text-secondary">(88754)</span></a
          >
          <a href="javascript:;"
            ><span class="me-1">Published</span
            ><span class="text-secondary">(56242)</span></a
          >
          <a href="javascript:;"
            ><span class="me-1">Drafts</span
            ><span class="text-secondary">(17)</span></a
          >
          <a href="javascript:;"
            ><span class="me-1">On Discount</span
            ><span class="text-secondary">(88754)</span></a
          >
        </div>

        <div class="row g-3">
          <div class="col-auto">
            <div class="position-relative">
              <input
                class="form-control px-5"
                type="search"
                placeholder="Search Products"
              />
              <span
                class="material-icons-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5"
                >search</span
              >
            </div>
          </div>
          <div class="col-auto flex-grow-1 overflow-auto">
            <div class="btn-group position-static">
              <div class="btn-group position-static">
                <button
                  type="button"
                  class="btn btn-filter dropdown-toggle px-4"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  Category
                </button>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="javascript:;">Action</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="javascript:;"
                      >Another action</a
                    >
                  </li>
                  <li>
                    <hr class="dropdown-divider" />
                  </li>
                  <li>
                    <a class="dropdown-item" href="javascript:;"
                      >Something else here</a
                    >
                  </li>
                </ul>
              </div>
              <div class="btn-group position-static">
                <button
                  type="button"
                  class="btn btn-filter dropdown-toggle px-4"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  Vendor
                </button>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="javascript:;">Action</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="javascript:;"
                      >Another action</a
                    >
                  </li>
                  <li>
                    <hr class="dropdown-divider" />
                  </li>
                  <li>
                    <a class="dropdown-item" href="javascript:;"
                      >Something else here</a
                    >
                  </li>
                </ul>
              </div>
              <div class="btn-group position-static">
                <button
                  type="button"
                  class="btn btn-filter dropdown-toggle px-4"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  Collection
                </button>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="javascript:;">Action</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="javascript:;"
                      >Another action</a
                    >
                  </li>
                  <li>
                    <hr class="dropdown-divider" />
                  </li>
                  <li>
                    <a class="dropdown-item" href="javascript:;"
                      >Something else here</a
                    >
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-auto">
    <div class="d-flex align-items-center gap-2 justify-content-lg-end">

        <!-- Your Export Button -->
        <button class="btn btn-filter px-4" id="exportButton">
            <i class="bi bi-box-arrow-right me-2"></i>Export
        </button>

        <!-- Add Product Button -->
        <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg me-2"></i>Add Product
        </button>

    </div>
</div>

<!-- Modal for Adding Product -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Product Form -->
        <form id="addProductForm">
          <div class="mb-3">
            <label for="productName" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="productName" placeholder="Enter product name" required>
          </div>

          <!-- Add Image Inputs (2 images per line) -->
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="productImage1" class="form-label">Image 1</label>
              <input type="file" class="form-control" id="productImage1" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="productImage2" class="form-label">Image 2</label>
              <input type="file" class="form-control" id="productImage2">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="productImage3" class="form-label">Image 3</label>
              <input type="file" class="form-control" id="productImage3">
            </div>
            <div class="col-md-6 mb-3">
              <label for="productImage4" class="form-label">Image 4</label>
              <input type="file" class="form-control" id="productImage4">
            </div>
          </div>
          
          <!-- Price Fields (one line) -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="productPrice" class="form-label">Original Price</label>
              <input type="number" class="form-control" id="productPrice" placeholder="Enter original price" required>
            </div>
            <div class="col-md-6">
              <label for="productDiscountPrice" class="form-label">Discount Price</label>
              <input type="number" class="form-control" id="productDiscountPrice" placeholder="Enter discount price" required>
            </div>
          </div>

          <!-- Product Description -->
          <div class="mb-3">
            <label for="productDescription" class="form-label">Description</label>
            <textarea class="form-control" id="productDescription" rows="3" placeholder="Enter product description" required></textarea>
          </div>

          <!-- Product Details Section -->
          <div class="mb-3">
            <label for="productDetails" class="form-label">Product Details</label>
            <textarea class="form-control" id="productDetails" rows="4" placeholder="Enter product details such as features, specifications, etc." required></textarea>
          </div>
          
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="addProductForm">Save Product</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS (with Popper.js for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

<!-- jsPDF Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<!-- JavaScript for Export Button -->
<script>
    // When the Export button is clicked
    document.getElementById("exportButton").addEventListener("click", function() {
        const { jsPDF } = window.jspdf; // Get the jsPDF instance

        // Create a new PDF document
        const doc = new jsPDF();

        // Add some content to the PDF (you can customize this as needed)
        doc.text("Hello, this is your exported PDF!", 20, 30);

        // Save the PDF with a filename
        doc.save("exported-file.pdf");
    });
</script>

<!-- JavaScript for handling form submission -->
<script>
    document.getElementById('addProductForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent form from submitting normally
        // Capture form data and log it to console (you can handle this with AJAX to save data)
        const formData = new FormData(this);
        console.log('Product Data:', Object.fromEntries(formData));
        // Close the modal after submission
        var modal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
        modal.hide();
    });
</script>








            </div>
          </div>
        </div>
        <!--end row-->        
  <!-- Table with Edit button -->
  <div class="card mt-4">
  <div class="card-body">
    <div class="product-table">
      <div class="table-responsive white-space-nowrap">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th><input class="form-check-input" type="checkbox" /></th>
              <th>Product Name</th>
              <th>Image 1</th>
              <th>Image 2</th>
              <th>Image 3</th>
              <th>Image 4</th>
              <th>Original Price</th>
              <th>Discount Price</th>
              <th>Product Details</th>
              <th>Product Description</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><input class="form-check-input" type="checkbox" /></td>
              <td>Women Pink Floral Printed</td>
              <td><img src="assets/images/orders/image2.png" width="70" class="rounded-3" alt="Image 1" /></td>
              <td><img src="assets/images/orders/image2.png" width="70" class="rounded-3" alt="Image 2" /></td>
              <td><img src="assets/images/orders/image3.png" width="70" class="rounded-3" alt="Image 3" /></td>
              <td><img src="assets/images/orders/image4.png" width="70" class="rounded-3" alt="Image 4" /></td>
              <td>$49</td>
              <td>$35</td>
              <td>Jeans, iPhone, Laptops, Mobiles, Wallets</td>
              <td>Michle Shoes England</td>
              <td>
                <button class="btn btn-sm btn-primary edit-btn" type="button" data-id="1">
                  Edit
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editForm">
          <div class="mb-3">
            <label for="productName" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="productName" required />
          </div>

          <!-- Images (Two lines) -->
          <div class="mb-3 row">
            <div class="col-md-6">
              <label for="image1" class="form-label">Image 1</label>
              <input type="file" class="form-control" id="image1" accept="image/*" />
            </div>
            <div class="col-md-6">
              <label for="image2" class="form-label">Image 2</label>
              <input type="file" class="form-control" id="image2" accept="image/*" />
            </div>
          </div>
          <div class="mb-3 row">
            <div class="col-md-6">
              <label for="image3" class="form-label">Image 3</label>
              <input type="file" class="form-control" id="image3" accept="image/*" />
            </div>
            <div class="col-md-6">
              <label for="image4" class="form-label">Image 4</label>
              <input type="file" class="form-control" id="image4" accept="image/*" />
            </div>
          </div>

          <!-- Prices -->
          <div class="mb-3 row">
            <div class="col-md-6">
              <label for="originalPrice" class="form-label">Original Price</label>
              <input type="number" class="form-control" id="originalPrice" required />
            </div>
            <div class="col-md-6">
              <label for="discountPrice" class="form-label">Discount Price</label>
              <input type="number" class="form-control" id="discountPrice" required />
            </div>
          </div>

          <!-- Product Details -->
          <div class="mb-3">
            <label for="productDetails" class="form-label">Product Details</label>
            <input type="text" class="form-control" id="productDetails" required />
          </div>

          <!-- Product Description -->
          <div class="mb-3">
            <label for="productDescription" class="form-label">Product Description</label>
            <textarea class="form-control" id="productDescription" rows="3" required></textarea>
          </div>

          <!-- Buttons (Save and Delete) -->
          <div class="mb-3 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <button type="button" class="btn btn-danger ms-3" id="deleteButton">Delete Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    // Select all Edit buttons
    const editButtons = document.querySelectorAll(".edit-btn");

    // Add event listener to each Edit button
    editButtons.forEach(button => {
      button.addEventListener("click", function () {
        const productId = button.getAttribute("data-id"); // Get the data-id (product ID)

        // Example: Fetch product data (you can replace this with an actual API call)
        const productData = {
          id: productId,
          name: "Women Pink Floral Printed",
          price: 49,
          discountPrice: 35,
          description: "Michle Shoes England",
          productDetails: "Jeans, iPhone, Laptops, Mobiles, Wallets"
        };

        // Pre-fill the edit form with product data
        document.getElementById("productName").value = productData.name;
        document.getElementById("originalPrice").value = productData.price;
        document.getElementById("discountPrice").value = productData.discountPrice;
        document.getElementById("productDetails").value = productData.productDetails;
        document.getElementById("productDescription").value = productData.description;

        // Store productId for deletion
        const deleteButton = document.getElementById("deleteButton");
        deleteButton.setAttribute("data-id", productId);

        // Show the modal
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
      });
    });

    // Handle form submission (Save)
    document.getElementById("editForm").addEventListener("submit", function (e) {
      e.preventDefault();

      // Capture updated values from the form
      const updatedProduct = {
        name: document.getElementById("productName").value,
        price: document.getElementById("originalPrice").value,
        discountPrice: document.getElementById("discountPrice").value,
        productDetails: document.getElementById("productDetails").value,
        description: document.getElementById("productDescription").value
      };

      // Capture uploaded images (you can upload them via FormData or other methods)
      const images = {
        image1: document.getElementById("image1").files[0],
        image2: document.getElementById("image2").files[0],
        image3: document.getElementById("image3").files[0],
        image4: document.getElementById("image4").files[0],
      };

      // Log the updated product data and images (for testing)
      console.log("Updated Product Data:", updatedProduct);
      console.log("Uploaded Images:", images);

      // Optional: Handle image upload here, like using FormData for sending files to the server

      // Close the modal after saving
      const editModal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
      editModal.hide();

      // Optionally, show a success message or refresh the page
      alert("Product updated successfully!");
    });

    // Handle delete button click
    document.getElementById("deleteButton").addEventListener("click", function () {
      const productId = this.getAttribute("data-id");

      if (confirm("Are you sure you want to delete this product?")) {
        console.log(`Product with ID ${productId} deleted`);

        // Close the modal after deleting
        const editModal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
        editModal.hide();

        alert("Product deleted successfully!");
      }
    });

    // Reset form and modal when it's closed
    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
      document.getElementById('editForm').reset();
    });
  });
</script>




    <!--end main wrapper-->

    <!--start overlay-->
    <div class="overlay btn-toggle"></div>
    <!--end overlay-->

    <!--start footer-->
    <?php
    include("include/footer.php");
    ?>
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
    <!-- <button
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
        </div>
      </div>
    </div> -->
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
  </body>
</html>
