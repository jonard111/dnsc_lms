<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/design.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>

  <!-- Sidebar -->
  <input type="checkbox" id="sidebar-toggle">

<div class="sidebar">
  
    <div class="profile-info">
      <i class="fas fa-user-circle"></i>
      <div class="profile-text">
        <h2>Jonard Basillote</h2>
      </div>
    </div>

  <nav class="nav flex-column text-start">
    <a href="dashboard_admin.php" class="nav-link ">
      <i class="fas fa-chart-bar me-2"></i> <span>Dashboard</span>
    </a>
    <a href="users.php" class="nav-link active">
      <i class="fas fa-users me-2"></i> <span>Manage Users</span>
    </a>
    <a href="anouncement.php" class="nav-link ">
      <i class="fas fa-bullhorn me-2"></i><span>Announcements</span> 
    </a>
    <a href="reports.php" class="nav-link">
      <i class="fas fa-file-alt me-2"></i> <span>Reports</span>
    </a>
    <a href="books.php" class="nav-link ">
      <i class="fas fa-book-open me-2"></i><span>Books</span> 
    </a>
    <a href="../index.php" class="nav-link  fw-bold">
      <i class="fas fa-sign-out-alt me-2"></i><span>Logout</span> 
    </a>
  </nav>
</div>

<!-- Overlay for mobile -->
<div class="sidebar-overlay"></div>

  <div class="content flex-grow-1">

      <div class="top-header d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">

        <div class="d-flex align-items-center gap-2 flex-grow-1 me-3"> 
            
            <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>

            <div class="input-group">
                <input type="text" class="form-control" placeholder="Search Announcement">
                <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="text-end">
                <span class="fw-bold text-success d-block">Library MS</span> 
                <small class="text-muted">Management System</small>
            </div>
            <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;">
        </div>
    </div>

    <!--Cards -->
    <div class="row g-4 mb-4">
      <h5>Manage Users</h5>
      <div class="col-md-6 col-lg-3">
        <div class="card border-0 dashboard-card shadow-sm stats-card">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">Total Users</p>
              <h3 class="mb-2">50</h3>
              <span class="text-success small">+12%</span>
              <span class="text-muted small ms-1">vs last month</span>
            </div>
            <div class="stats-icon">
              <i class="fas fa-users fa-lg"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card border-0 dashboard-card shadow-sm stats-card">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">Active Users</p>
              <h3 class="mb-2">40</h3>
              <span class="text-success small">+8%</span>
              <span class="text-muted small ms-1">vs last month</span>
            </div>
            <div class="stats-icon">
              <i class="fas fa-user-check fa-lg"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card border-0 dashboard-card shadow-sm stats-card">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">Inactive Users</p>
              <h3 class="mb-2">10</h3>
              <span class="text-danger small">-3%</span>
              <span class="text-muted small ms-1">vs last month</span>
            </div>
            <div class="stats-icon">
              <i class="fas fa-user-times fa-lg"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card border-0 dashboard-card shadow-sm stats-card">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">New Registrations</p>
              <h3 class="mb-2">5</h3>
              <span class="text-success small">+24%</span>
              <span class="text-muted small ms-1">vs last month</span>
            </div>
            <div class="stats-icon">
              <i class="fas fa-calendar-plus fa-lg"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
     
      <!-- User List -->
      <div class="card-body">
        <h5>Users List</h5><br>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Registration Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="userTableBody">
              <tr>
                <td><code>N/A</code></td>
                <td>N/A</td>
                <td class="text-muted">N/A</td>
                <td><span class="badge bg-success bg-opacity-10 text-success">Faculty</span></td>
                <td><span class="badge bg-success bg-opacity-10 text-success">Active</span></td>
                <td class="text-muted">N/A</td>
                <td>
                  <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                    <button class="btn btn-sm btn-outline-success"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                  </div>
                </td>
              </tr>
             
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Account Requests-->
    <div class="card border-0 shadow-sm mb-5">
      <div class="card-header bg-transparent border-0 pt-4">
        <h5 class="fw-bold">Account Requests</h5>
        <p class="text-muted small mb-0">Pending user registrations awaiting admin approval.</p>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Role</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="requestTableBody">
              <tr>
                <td>N/A<span class="badge bg-primary bg-opacity-10 text-primary"></span></td>
                <td>N/A</td>
                <td>N/A</td>
                <td class="text-muted">N/A</td>
                <td>N/A</td>
                <td>
                  <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-success" title="Accept"><i class="fas fa-check"></i></button>
                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                  </div>
                </td>
              </tr>
             
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

</body>
</html>
