<?php


// Check if userType is set in session
if (isset($_SESSION['userType'])) {
    $userType = $_SESSION['userType'];
} else {
    $userType = '';
}
?>
<?php
$notifyCount = $crud->Count("admin_notifications", "is_read = 0");

// Fetch last 10 notifications
$notifications = $crud->Read("admin_notifications", "1 ORDER BY created_at DESC LIMIT 10");
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<header class="top-header">
      <nav class="navbar navbar-expand align-items-center gap-4">
        <div class="btn-toggle">
          <a href="javascript:;"><i class="material-icons-outlined">menu</i></a>
        </div>
        <div class="search-bar flex-grow-1">
          <div class="position-relative">
            <input
              class="form-control rounded-5 px-5 search-control d-lg-block d-none"
              type="text"
              placeholder="Search"
            />
            <span
              class="material-icons-outlined position-absolute d-lg-block d-none ms-3 translate-middle-y start-0 top-50"
              >search</span
            >
            <span
              class="material-icons-outlined position-absolute me-3 translate-middle-y end-0 top-50 search-close"
              >close</span
            >
            <div class="search-popup p-3">
              <div class="card rounded-4 overflow-hidden">
                <div class="card-header d-lg-none">
                  <div class="position-relative">
                    <input
                      class="form-control rounded-5 px-5 mobile-search-control"
                      type="text"
                      placeholder="Search"
                    />
                    <span
                      class="material-icons-outlined position-absolute ms-3 translate-middle-y start-0 top-50"
                      >search</span
                    >
                    <span
                      class="material-icons-outlined position-absolute me-3 translate-middle-y end-0 top-50 mobile-search-close"
                      >close</span
                    >
                  </div>
                </div>
                <div class="card-body search-content">
                  <p class="search-title">Recent Searches</p>
                  <div
                    class="d-flex align-items-start flex-wrap gap-2 kewords-wrapper"
                  >
                    <a href="javascript:;" class="kewords"
                      ><span>Angular Template</span
                      ><i class="material-icons-outlined fs-6">search</i></a
                    >
                    <a href="javascript:;" class="kewords"
                      ><span>Dashboard</span
                      ><i class="material-icons-outlined fs-6">search</i></a
                    >
                    <a href="javascript:;" class="kewords"
                      ><span>Admin Template</span
                      ><i class="material-icons-outlined fs-6">search</i></a
                    >
                    <a href="javascript:;" class="kewords"
                      ><span>Bootstrap 5 Admin</span
                      ><i class="material-icons-outlined fs-6">search</i></a
                    >
                    <a href="javascript:;" class="kewords"
                      ><span>Html eCommerce</span
                      ><i class="material-icons-outlined fs-6">search</i></a
                    >
                    <a href="javascript:;" class="kewords"
                      ><span>Sass</span
                      ><i class="material-icons-outlined fs-6">search</i></a
                    >
                    <a href="javascript:;" class="kewords"
                      ><span>laravel 9</span
                      ><i class="material-icons-outlined fs-6">search</i></a
                    >
                  </div>
                  <hr />
                  <p class="search-title">Tutorials</p>
                  <div class="search-list d-flex flex-column gap-2">
                    <div
                      class="search-list-item d-flex align-items-center gap-3"
                    >
                      <div class="list-icon">
                        <i class="material-icons-outlined fs-5">play_circle</i>
                      </div>
                      <div class="">
                        <h5 class="mb-0 search-list-title">
                          Wordpress Tutorials
                        </h5>
                      </div>
                    </div>
                    <div
                      class="search-list-item d-flex align-items-center gap-3"
                    >
                      <div class="list-icon">
                        <i class="material-icons-outlined fs-5"
                          >shopping_basket</i
                        >
                      </div>
                      <div class="">
                        <h5 class="mb-0 search-list-title">
                          eCommerce Website Tutorials
                        </h5>
                      </div>
                    </div>

                    <div
                      class="search-list-item d-flex align-items-center gap-3"
                    >
                      <div class="list-icon">
                        <i class="material-icons-outlined fs-5">laptop</i>
                      </div>
                      <div class="">
                        <h5 class="mb-0 search-list-title">
                          Responsive Design
                        </h5>
                      </div>
                    </div>
                  </div>

                  <hr />
                  <p class="search-title">Members</p>

                  <div class="search-list d-flex flex-column gap-2">
                    <div
                      class="search-list-item d-flex align-items-center gap-3"
                    >
                      <div class="memmber-img">
                        <img
                          src="assets/images/avatars/01.png"
                          width="32"
                          height="32"
                          class="rounded-circle"
                          alt=""
                        />
                      </div>
                      <div class="">
                        <h5 class="mb-0 search-list-title">Andrew Stark</h5>
                      </div>
                    </div>

                    <div
                      class="search-list-item d-flex align-items-center gap-3"
                    >
                      <div class="memmber-img">
                        <img
                          src="assets/images/avatars/02.png"
                          width="32"
                          height="32"
                          class="rounded-circle"
                          alt=""
                        />
                      </div>
                      <div class="">
                        <h5 class="mb-0 search-list-title">Snetro Jhonia</h5>
                      </div>
                    </div>

                    <div
                      class="search-list-item d-flex align-items-center gap-3"
                    >
                      <div class="memmber-img">
                        <img
                          src="assets/images/avatars/03.png"
                          width="32"
                          height="32"
                          class="rounded-circle"
                          alt=""
                        />
                      </div>
                      <div class="">
                        <h5 class="mb-0 search-list-title">Michle Clark</h5>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer text-center bg-transparent">
                  <a href="javascript:;" class="btn w-100"
                    >See All Search Results</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <ul class="navbar-nav gap-1 nav-right-links align-items-center">
          <li class="nav-item d-lg-none mobile-search-btn">
            <a class="nav-link" href="javascript:;"
              ><i class="material-icons-outlined">search</i></a
            >
          </li>
          

          
          
          <li class="nav-item dropdown">
            <a
              class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative"
              data-bs-auto-close="outside"
              data-bs-toggle="dropdown"
              href="javascript:;"
              ><i class="material-icons-outlined">notifications</i>
              <?php if ($notifyCount > 0): ?>
                  <span class="badge-notify"><?php echo $notifyCount; ?></span>
              <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-notify dropdown-menu-end shadow">
              <div
                class="px-3 py-1 d-flex align-items-center justify-content-between border-bottom"
              >
                <h5 class="notiy-title mb-0">Notifications</h5>
                <div class="dropdown">
                  <button
                    class="btn btn-secondary dropdown-toggle dropdown-toggle-nocaret option"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                  >
                    <span class="material-icons-outlined"> more_vert </span>
                  </button>
                  <div
                    class="dropdown-menu dropdown-option dropdown-menu-end shadow"
                  >
                    <div>
                      <a
                        class="dropdown-item d-flex align-items-center gap-2 py-2"
                        href="all-notifications"
                        ><i class="material-icons-outlined fs-6">inventory_2</i
                        >View All</a
                      >
                    </div>
                    <div>
                      <a href="javascript:;" class="dropdown-item d-flex align-items-center gap-2 py-2 markAllReadBtn">
                        <i class="material-icons-outlined fs-6">done_all</i> Mark all as read
                      </a>

                    </div>
                    <!-- <div>
                      <a
                        class="dropdown-item d-flex align-items-center gap-2 py-2"
                        href="javascript:;"
                        ><i class="material-icons-outlined fs-6">mic_off</i
                        >Disable Notifications</a
                      >
                    </div> -->
                    <!-- <div>
                      <a
                        class="dropdown-item d-flex align-items-center gap-2 py-2"
                        href="javascript:;"
                        ><i class="material-icons-outlined fs-6">grade</i>What's
                        new ?</a
                      >
                    </div> -->
                    <!-- <div>
                      <hr class="dropdown-divider" />
                    </div> -->
                    <!-- <div>
                      <a
                        class="dropdown-item d-flex align-items-center gap-2 py-2"
                        href="javascript:;"
                        ><i class="material-icons-outlined fs-6">leaderboard</i
                        >Reports</a
                      >
                    </div> -->
                  </div>
                </div>
              </div>
              <?php
                $notifyCount = $crud->Count("admin_notifications", "is_read = 0");

                // Fetch last 10 notifications
                $notifications = $crud->Read("admin_notifications", "1 ORDER BY created_at DESC LIMIT 10");

                if ($notifications) {
                    foreach ($notifications as $note) {

                        $id = $note['id'];              
                        $title = $note['title'];
                        $message = $note['message'];
                        $date = $note['created_at'];

                        // Encode ID
                        $encodedId = base64_encode($id);
                ?>
                <!-- Notification Item (Clickable) -->
                <a href="product-ordered?note=<?php echo $encodedId; ?>" 
                   class="dropdown-item d-flex align-items-start gap-3 py-3 px-3 position-relative border-bottom">

                    <!-- Gradient Icon Background -->
                    <div class="rounded-circle d-flex justify-content-center align-items-center"
                         ><div class="">
                        <img
                          src="assets/images/apps/14.png"
                          class="rounded-circle"
                          width="45"
                          height="45"
                          alt=""
                        />
                      </div>
                    </div>

                    <!-- Notification Content -->
                    <div class="flex-grow-1">
                        <h6 class="notify-title mb-1 fw-semibold"><?php echo $title; ?></h6>
                        <p class="notify-desc mb-2" style="line-height:1.4;"><?php echo $message; ?></p>
                        <small class="notify-time text-muted">
                            <?php echo date("d M, Y h:i A", strtotime($date)); ?>
                        </small>
                    </div>

                </a>
                <?php
                    }
                }
                ?>




            </div>
          </li>
          
          <li class="nav-item d-md-flex d-none">
            <!-- <a
              class="nav-link position-relative"
              data-bs-toggle="offcanvas"
              href="#offcanvasCart"
              ><i class="material-icons-outlined">shopping_cart</i>
              <span class="badge-notify">8</span>
            </a> -->
          </li>
          <li class="nav-item dropdown">
            <a
              href="javascrpt:;"
              class="dropdown-toggle dropdown-toggle-nocaret"
              data-bs-toggle="dropdown"
            >
              <img
                src="assets/images/avatars/user.png"
                class="rounded-circle p-1 border"
                width="45"
                height="45"
                alt=""
              />
            </a>
            <div class="dropdown-menu dropdown-user dropdown-menu-end shadow">
              <a class="dropdown-item gap-2 py-2" href="javascript:;">
                <div class="text-center">
                  <img
                    src="assets/images/avatars/user.png"
                    class="rounded-circle p-1 shadow mb-3"
                    width="90"
                    height="90"
                    alt=""
                  />
                  <h5 class="user-name mb-0 fw-bold">Hello, <?php echo $sessionName;?></h5>
                </div>
              </a>
              <hr class="dropdown-divider" />
              <a
                class="dropdown-item d-flex align-items-center gap-2 py-2"
                href="javascript:;"
                ><i class="material-icons-outlined">person_outline</i>Profile</a
              >
              <a
                class="dropdown-item d-flex align-items-center gap-2 py-2"
                href="javascript:;"
                ><i class="material-icons-outlined">local_bar</i>Setting</a
              >
              <a
                class="dropdown-item d-flex align-items-center gap-2 py-2"
                href="javascript:;"
                ><i class="material-icons-outlined">dashboard</i>Dashboard</a
              >
              <a
                class="dropdown-item d-flex align-items-center gap-2 py-2"
                href="javascript:;"
                ><i class="material-icons-outlined">account_balance</i
                >Earning</a
              >
              <a
                class="dropdown-item d-flex align-items-center gap-2 py-2"
                href="javascript:;"
                ><i class="material-icons-outlined">cloud_download</i
                >Downloads</a
              >
              <hr class="dropdown-divider" />
              <a class="dropdown-item d-flex align-items-center gap-2 py-2" 
                 href="<?php echo ($userType == 'Farmer' || $userType == 'Seller') ? 'session/seller-session-destroy' : 'session/session_destroy'; ?>">
                  <i class="material-icons-outlined">power_settings_new</i>Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>
    </header>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

$(function () {
    $('.markAllReadBtn').on('click', function () {

        $.ajax({
            type: "POST",
            dataType: "json",
            url: "xhr/admin_mark_all_read",

            success: function (response) {

                if (response.status === "success") {

                    // Remove badge count
                    $(".badge-notify").remove();

                    // Optional: Show success message
                    // swal("Success!", "All notifications marked as read!", "success");

                    // Optional: Reload notification list
                    // location.reload();
                } 
                else {
                    swal("Error!", "Failed to update notifications.", "error");
                }

                console.log(response.status);
            },

            error: function () {
                swal("Error!", "Something went wrong", "error");
            }

        });

    });
});

</script>
