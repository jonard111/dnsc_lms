<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../Css/design.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
    
  <input type="checkbox" id="sidebar-toggle">

<div class="sidebar">
   <div class="text-center mb-4 profile-info">
    <i class="fas fa-user-circle fa-3x mb-2"></i> 
   <h2 class="mt-2">Jonard Basillote</h2>
 </div>
    <nav class="nav flex-column text-start">
      <a href="dashboard_head.php" class="nav-link ">
        <i class="fas fa-chart-bar me-2 "></i> <span>Dashboard</span>
      </a>
      <a href="student_record.php" class="nav-link">
        <i class="fas fa-users me-2"></i> <span>Student Record</span>
      </a>
      <a href="anouncement.php" class="nav-link">
        <i class="fas fa-bullhorn me-2"></i> <span>Announcements</span>
      </a>
      <a href="reports.php" class="nav-link active">
        <i class="fas fa-file-alt me-2 "></i> <span>Reports</span>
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


      <div class="d-flex align-items-center gap-2">
        <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>
        <h3 class="mb-0">Report</h3>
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

    <div class="card border-0 shadow-sm mb-4 ">
      <div class="card-header bg-transparent border-0">
        <h5 class="mb-3 fw-bold"><i class="fas fa-chart-line me-2 text-success"></i> Generate Reports</h5>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label small">Report Type</label>
            <select class="form-select">
              <option value="borrow">Borrow Transactions</option>
              <option value="return">Return Reports</option>
              <option value="penalty">Penalty Summary</option>
              <option value="user">User Activity</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label small">Start Date</label>
            <input type="date" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label small">End Date</label>
            <input type="date" class="form-control">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-success w-100">
              <i class="fas fa-download me-2"></i> Generate
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-4">
      
      <div class=" col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm dashboard-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Books Borrowed</p>
                <h3 class="mb-0">5</h3>
              </div>
              <i class="fas fa-book text-success fs-3"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm dashboard-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Books Returned</p>
                <h3 class="mb-0">2</h3>
              </div>
              <i class="fas fa-book-reader text-primary fs-3"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm dashboard-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Penalties Issued</p>
                <h3 class="mb-0">2</h3>
              </div>
              <i class="fas fa-exclamation-triangle text-warning fs-3"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm dashboard-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Active Borrowers</p>
                <h3 class="mb-0">10</h3>
              </div>
              <i class="fas fa-user-graduate text-info fs-3"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

   <div class="card border-0 shadow-sm mb-4">
  <div class="card-body">
    <h5 class="fw-bold mb-3">
      <i class="fas fa-table me-2 text-success"></i> Report Results
    </h5>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th >Date</th>
            <th >Report Type</th>
            <th >Details</th>
            <th >Generated By</th>
            <th >Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>2025-10-04</td>
            <td>Borrow Transactions</td>
            <td>24 books borrowed this week</td>
            <td>Admin</td>
            <td>
              <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-sm btn-outline-primary" title="View">
                  <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" title="Download">
                  <i class="fas fa-download"></i>
                </button>
              </div>
            </td>
          </tr>
          <tr>
            <td>2025-09-28</td>
            <td>Penalty Summary</td>
            <td>2 penalties issued</td>
            <td>Librarian</td>
            <td>
              <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-sm btn-outline-primary" title="View">
                  <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" title="Download">
                  <i class="fas fa-download"></i>
                </button>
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
