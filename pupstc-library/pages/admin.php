<?php include "../../config.php"; ?>

<!doctype html>
<html lang="en">
  <head>
    <title>Admin Dashboard | PUPSTC Library</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="<?= ASSETS_DIR ?>/img/pup-logo.svg">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="<?= ASSETS_DIR ?>/css/admin.css" />
  </head>
  <body>
    <?php include INCLUDES_DIR . "/navbar.php"; ?>

    <div class="container-fluid dashboard-container">
      <div class="welcome-section">
        <h1>Welcome [NAME]</h1>
      </div>

      <!-- Statistics Cards -->
      <div class="row g-3 summary-section">
        <div class="col-6 col-lg-3">
          <div class="summary-card">
            <h2>Total Visitors</h2>
            <p>0</p>
          </div>
        </div>

        <div class="col-6 col-lg-3">
          <div class="summary-card">
            <h2>Total Unique Visitors</h2>
            <p>0</p>
          </div>
        </div>

        <div class="col-6 col-lg-3">
          <div class="summary-card">
            <h2>Monthly Visits</h2>
            <p>0</p>
          </div>
        </div>

        <div class="col-6 col-lg-3">
          <div class="summary-card">
            <h2>Satisfaction Rate</h2>
            <p>0%</p>
          </div>
        </div>
      </div>

      <!-- Visitor Logs -->
      <div class="content-panel visitor-logs-section">
        <h2 class="panel-title">Visitor Logs</h2>

        <!-- Search Filters -->
        <div class="row g-2 filter-row">
          <div class="col-12 col-sm-4 col-md-3">
            <input
              type="search"
              class="form-control filter-control"
              placeholder="Search Name"
            />
          </div>

          <div class="col-12 col-sm-4 col-md-2">
            <input type="date" class="form-control filter-control" />
          </div>

          <div class="col-12 col-sm-4 col-md-2">
            <select class="form-select filter-control">
              <option selected disabled>Date & Time</option>
              <option>Newest First</option>
              <option>Oldest First</option>
            </select>
          </div>
        </div>

        <!-- Visitor Table -->
        <div class="table-responsive">
          <table class="table table-bordered visitor-table mb-0">
            <thead>
              <tr>
                <th>Name</th>
                <th>Program</th>
                <th>Section</th>
                <th>Reason for Visit</th>
                <th>Time In</th>
              </tr>
            </thead>

            <tbody>
              <tr>
                <td colspan="5"></td>
              </tr>
              <tr>
                <td colspan="5"></td>
              </tr>
              <tr>
                <td colspan="5"></td>
              </tr>
              <tr>
                <td colspan="5"></td>
              </tr>
              <tr>
                <td colspan="5"></td>
              </tr>
              <tr>
                <td colspan="5"></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination Placeholder -->
        <div class="table-footer">
          <span>Showing visitor records</span>

          <div class="pagination-controls">
            <button class="pagination-btn" type="button" disabled>
              &#9664;
            </button>

            <button class="pagination-btn" type="button" disabled>
              &#9654;
            </button>
          </div>
        </div>
      </div>

      <!-- Dashboard Charts Static Codes for Placeholder Display -->
      <div class="row g-4 chart-section">
        <!-- Monthly Visits -->
        <div class="col-12 col-md-6">
          <div class="content-panel chart-panel">
            <h2 class="panel-title">Monthly Visits</h2>

            <div class="chart-container">
              <!-- Static SVG Line Chart -->
              <svg
                viewBox="0 0 400 220"
                class="line-chart"
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <polyline
                  points="0,190 70,115 155,165 250,55 315,105 400,75"
                  fill="none"
                  stroke="#555555"
                  stroke-width="1.5"
                />
              </svg>
            </div>
          </div>
        </div>

        <!-- Monthly Satisfaction -->
        <div class="col-12 col-md-6">
          <div class="content-panel chart-panel">
            <h2 class="panel-title">Monthly Satisfaction</h2>

            <div class="chart-container satisfaction-chart">
              <!-- Static Chart Placeholder -->
              <div class="satisfaction-placeholder"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
