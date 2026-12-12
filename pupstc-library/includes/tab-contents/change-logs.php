        <div class="content-panel change-log-section">

            <h2 class="panel-title">Change Log</h2>
            <!-- Change Log Filters -->
            <div class="row g-2 filter-row">

              <div class="col-12 col-sm-4 col-md-3">
                <input
                  type="search"
                  class="form-control filter-control"
                  placeholder="Search Activity"
                />
              </div>

              <div class="col-12 col-sm-4 col-md-2">
                <input type="date" class="form-control filter-control" />
              </div>

              <div class="col-12 col-sm-4 col-md-3">
                <select class="form-select filter-control">
                  <option selected disabled>Activity Type</option>
                  <option>Created</option>
                  <option>Updated</option>
                  <option>Deleted</option>
                </select>
              </div>

            </div>

            <!-- Change Log Table -->
            <div class="table-responsive">
              <table class="table table-bordered visitor-table mb-0">

                <thead>
                  <tr>
                    <th>Date & Time</th>
                    <th>User</th>
                    <th>Activity</th>
                    <th>Description</th>
                  </tr>
                </thead>

                <tbody>
                  <tr>
                    <td>December 12, 2026 - 10:30 AM</td>
                    <td>Admin</td>
                    <td>Updated</td>
                    <td>Student information updated.</td>
                  </tr>

                  <tr>
                    <td>December 12, 2026 - 9:45 AM</td>
                    <td>Librarian</td>
                    <td>Deleted</td>
                    <td>Visitor record deleted.</td>
                  </tr>

                  <tr>
                    <td>December 11, 2026 - 3:20 PM</td>
                    <td>Admin</td>
                    <td>Created</td>
                    <td>New student record added.</td>
                  </tr>

                  <tr>
                    <td>December 10, 2026 - 1:15 PM</td>
                    <td>Librarian</td>
                    <td>Updated</td>
                    <td>Visitor attendance record modified.</td>
                  </tr>
                </tbody>

              </table>
            </div>

            <!-- Pagination Placeholder -->
            <div class="table-footer">
              <span>Showing change log records</span>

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