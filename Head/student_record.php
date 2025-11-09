<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Record</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../Css/design.css"> 
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>

  <input type="checkbox" id="sidebar-toggle" />

  <!-- Sidebar -->
  <div class="sidebar">
   <div class="text-center mb-4 profile-info">
    <i class="fas fa-user-circle fa-3x mb-2"></i> 
   <h2 class="mt-2">Jonard Basillote</h2>
 </div>
    <nav class="nav flex-column text-start">
      <a href="dashboard_head.php" class="nav-link ">
        <i class="fas fa-chart-bar me-2 "></i> <span>Dashboard</span>
      </a>
      <a href="student_record.php" class="nav-link active">
        <i class="fas fa-users me-2 "></i> <span>Student Record</span>
      </a>
      <a href="anouncement.php" class="nav-link">
        <i class="fas fa-bullhorn me-2"></i> <span>Announcements</span>
      </a>
      <a href="reports.php" class="nav-link">
        <i class="fas fa-file-alt me-2"></i> <span>Reports</span>
      </a>
      <a href="books.php" class="nav-link">
        <i class="fas fa-book-open me-2"></i> <span>Books</span>
      </a>
      <a href="borrow_return.php" class="nav-link">
        <i class="fas fa-file-import me-2"></i> <span>Borrow/Return</span>
      </a>
      <a href="reservation.php" class="nav-link">
        <i class="fas fa-bookmark me-2"></i> <span>Reservation</span>
      </a>
      <a href="../index.php" class="nav-link  fw-bold">
        <i class="fas fa-sign-out-alt me-2"></i> <span>Logout</span>
      </a>
    </nav>
  </div>

  <div class="content flex-grow-1">
 <div class="top-header d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">

    <div class="d-flex align-items-center gap-2 flex-grow-1 me-3"> 
        
        <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>

        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search by name or ID">
            <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <div class="d-flex flex-column text-end">
            <span class="fw-bold text-success d-block">Library MS</span> 
            <small class="text-muted" style="font-size:0.85rem;">Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;">
    </div>
</div>

<div class="sidebar-overlay"></div>

   <div class="row g-4 mb-4">
    <h3 class="mb-0 fw-semibold text-success">Manage Student Record</h3>
      <div class="col-md-6 col-lg-3">
        <div class="card border-0  shadow-sm stats-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Total Student</p>
                <h3 class="mb-2">10</h3>
                <div class="d-flex align-items-center">
                  <span class="text-success small">+12%</span>
                  <span class="text-muted small ms-1">vs last month</span>
                </div>
              </div>
              <div class="stats-icon">
                <i class="fas fa-users"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm stats-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Active Student</p>
                <h3 class="mb-2">8</h3>
                <div class="d-flex align-items-center">
                  <span class="text-success small">+8%</span>
                  <span class="text-muted small ms-1">vs last month</span>
                </div>
              </div>
              <div class="stats-icon">
                <i class="fas fa-user-check"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm stats-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Inactive Students</p>
                <h3 class="mb-2">2</h3>
                <div class="d-flex align-items-center">
                  <span class="text-danger small">-3%</span>
                  <span class="text-muted small ms-1">vs last month</span>
                </div>
              </div>
              <div class="stats-icon">
                <i class="fas fa-user-times"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
   
      <div class="col-md-6 col-lg-3">
        <div class="card border-0  shadow-sm stats-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">New Students</p>
                <h3 class="mb-2">5</h3>
                <div class="d-flex align-items-center">
                  <span class="text-success small">+24%</span>
                  <span class="text-muted small ms-1">vs last month</span>
                </div>
              </div>
              <div class="stats-icon">
                <i class="fas fa-calendar-plus"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

<div class="card card-body">
    <h5 class="card-title mb-3 ">Borrow Record</h5>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Course</th>
          <th>Borrowed</th>
          <th>Overdue</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>2023-0556</td>
          <td>Jonard Basillote</td>
          <td>BSIT</td>
          <td>3</td>
          <td>1</td>
          <td>
            <span class="badge bg-danger">Unpaid</span>
          </td>
          <td>
            <div class="btn-group" role="group">
              <button class="btn btn-sm btn-outline-success" title="Mark as Paid">
                <i class="fas fa-check-circle me-1"></i> Mark as Paid
              </button>
            </div>
          </td>
        </tr>

        <tr>
          <td>2023-0454</td>
          <td>Ruel Cliant Parsan</td>
          <td>BSIT</td>
          <td>3</td>
          <td>1</td>
          <td>
            <span class="badge bg-success">Paid</span>
          </td>
          <td>
            <div class="btn-group" role="group">
              <button class="btn btn-sm btn-outline-primary" title="View Receipt">
                <i class="fas fa-receipt me-1"></i> Receipt
              </button>
            </div>
          </td>
        </tr>

        <tr>
          <td>2023-0451</td>
          <td>John Paul Mendoza</td>
          <td>BSIT</td>
          <td>3</td>
          <td>1</td>
          <td>
            <span class="badge bg-danger">Unpaid</span>
          </td>
          <td>
            <div class="btn-group" role="group">
              <button class="btn btn-sm btn-outline-success" title="Mark as Paid">
                <i class="fas fa-check-circle me-1"></i> Mark as Paid
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

</div>

</body>
</html>