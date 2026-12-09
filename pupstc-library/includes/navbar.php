<?php $pageTitle = $pageTitle ?? ""; ?>

<div class="navbar navbar-expand">
  <div class="container-fluid px-4">
    <a
      class="navbar-brand m-0"
      href="<?= BASE_URL ?>/index.php"
      aria-label="PUPSTC Library Home"
    >
      <img
        class="school-logo"
        src="<?= ASSETS_DIR ?>/img/pup-logo.svg"
        alt="PUP"
        width="65"
        height="65"
      />
    </a>

    <?php if ($pageTitle === "VisiDoor | Home Page"): ?>
    <button
      class="btn admin-btn rounded"
      type="button"
      data-bs-toggle="modal"
      data-bs-target="#adminLoginModal"
      aria-label="Admin Login"
    >
      <i class="fa-solid fa-user-shield"></i>
    </button>

    <!-- Admin / Librarian Login Modal -->
    <div
      class="modal fade"
      id="adminLoginModal"
      tabindex="-1"
      aria-labelledby="adminLoginLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="adminLoginLabel">
              Admin / Librarian Login
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>

          <div class="modal-body">
            <form id="loginForm">
              <div class="mb-3">
                <label for="adminUsername" class="form-label"
                  >Username / Email</label
                >
                <input
                  type="text"
                  class="form-control"
                  id="adminUsername"
                  placeholder="Enter username"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="adminPassword" class="form-label">Password</label>
                <input
                  type="password"
                  class="form-control"
                  id="adminPassword"
                  placeholder="Enter password"
                  required
                />
              </div>

              <button type="submit" class="btn login-btn w-100">LOGIN</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
