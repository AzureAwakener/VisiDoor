<!doctype html>
<html lang="en" data-bs-theme="light">
  <head>
    <title>VisiDoor | Home Page</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>

  <body>
    <div class="navbar navbar-expand">
      <div class="container-fluid px-4">
        <a
          class="navbar-brand m-0"
          href="index.html"
          aria-label="PUPSTC Library Home"
        >
          <img
            class="school-logo"
            src="assets/img/pup-logo.svg"
            alt="PUP"
            width="65"
            height="65"
          />
        </a>

        <button
          class="btn admin-btn rounded"
          type="button"
          data-bs-toggle="modal"
          data-bs-target="#adminLoginModal"
          aria-label="Admin Login"
        >
          <i class="fa-solid fa-user-shield"></i>
        </button>
      </div>
    </div>

    <div class="container-fluid px-4 px-md-5">
      <h1 class="page-title">Welcome to PUPSTC Library</h1>
      <div class="row justify-content-center g-4">
        <!-- Visitor registration -->
        <div
          class="col-12 col-md-6 col-lg-5"
          aria-labelledby="visitor-form-title"
        >
          <div class="content-panel">
            <h2 class="panel-title" id="visitor-form-title">
              Library Visitor Log
            </h2>

            <form id="visitorForm">
              <div class="mb-3">
                <label for="studentNumber" class="form-label">
                  Student Number <span class="text-danger">*</span>
                </label>
                <input
                  type="text"
                  class="form-control"
                  id="studentNumber"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="visitorName" class="form-label">
                  Name <span class="text-danger">*</span>
                </label>
                <input
                  type="text"
                  class="form-control"
                  id="visitorName"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="purpose" class="form-label">
                  Purpose <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="purpose" required>
                  <option value="" selected disabled>Select Purpose</option>
                  <option value="Research">Research</option>
                  <option value="Reading">Study</option>
                  <option value="Borrowing">Clearance</option>
                  <option value="Computer Usage">Computer Usage</option>
                  <option value="Computer Usage">Photoshoot</option>
                  <option value="Computer Usage">Videoshoot</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <div class="row g-2">
                <div class="col-6 mb-3">
                  <label for="program" class="form-label">
                    Program <span class="text-danger">*</span>
                  </label>
                  <select class="form-select" id="program" required>
                    <option value="" selected disabled>Select</option>
                    <option value="BSIT">BSIT</option>
                    <option value="BSIE">BSIE</option>
                    <option value="BSEE">BSEE</option>
                    <option value="BSECE">BSECE</option>
                    <option value="BSP">BSP</option>
                    <option value="BSENTREP">BSENTREP</option>
                    <option value="BPA">BPA</option>
                    <option value="BTLEd">BTLEd</option>
                    <option value="BSEd">BSEd</option>
                    <option value="DOMT">DOMT</option>
                    <option value="DIT">DIT</option>
                  </select>
                </div>

                <div class="col-6 mb-3">
                  <label for="section" class="form-label">
                    Section <span class="text-danger">*</span>
                  </label>
                  <select class="form-select" id="section" required>
                    <option value="" selected disabled>Select</option>
                    <option value="1-1">1-1</option>
                    <option value="1-2">1-2</option>
                    <option value="2-1">2-1</option>
                    <option value="2-2">2-2</option>
                    <option value="3-1">3-1</option>
                    <option value="3-2">3-2</option>
                    <option value="4-1">4-1</option>
                    <option value="4-2">4-2</option>
                  </select>
                </div>
              </div>

              <div class="mb-4">
                <label for="email" class="form-label">Email (optional)</label>
                <input type="email" class="form-control" id="email" />
              </div>

              <div class="text-center">
                <button type="submit" class="btn submit-btn">SUBMIT</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Recent visitors -->
        <div
          class="col-12 col-md-6 col-lg-5"
          aria-labelledby="recent-visitors-title"
        >
          <div class="content-panel">
            <h2 class="panel-title text-start" id="recent-visitors-title">
              Recent Visitors
            </h2>

            <div class="table-responsive">
              <table class="table table-bordered visitor-table mb-0">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Program</th>
                    <th>Section</th>
                    <th>Time In</th>
                  </tr>
                </thead>
                <tbody id="visitorTableBody">
                  <!-- insert recent visitors taken from DB thingie here -->
                </tbody>
              </table>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-1">
              <button
                class="pagination-btn"
                type="button"
                aria-label="Previous page"
                disabled
              >
                &#9664;
              </button>
              <button
                class="pagination-btn"
                type="button"
                aria-label="Next page"
                disabled
              >
                &#9654;
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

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

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
