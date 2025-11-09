<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow & Return</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../Css/design.css">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>
<body >
    
    <input type="checkbox" id="sidebar-toggle">

<div class="sidebar">
   <div class="text-center mb-4 profile-info">
    <i class="fas fa-user-circle fa-3x mb-2"></i> 
   <h2 class="mt-2">Jonard Basillote</h2>
 </div>
    <nav class="nav flex-column text-start">
      <a href="dashboard_head.php" class="nav-link">
        <i class="fas fa-chart-bar me-2 "></i> <span>Dashboard</span>
      </a>
      <a href="student_record.php" class="nav-link">
        <i class="fas fa-users me-2"></i> <span>Student Record</span>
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
      <a href="borrow_return.php" class="nav-link active">
        <i class="fas fa-file-import me-2 "></i> <span>Borrow/Return</span>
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
      <h3 class="mb-0">Manage Borrow and Return</h3>
      <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm dashboard-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted small mb-1">Books Borrowed</p>
                <h3 class="mb-0">50</h3>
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
                <h3 class="mb-0">20</h3>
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
                <h3 class="mb-0">7</h3>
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
                <h3 class="mb-0">5</h3>
              </div>
              <i class="fas fa-user-graduate text-info fs-3"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

 <div class="card shadow-sm card-body  ">
  <h5 class="card-title p-3">Current Active Borrowers</h5>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Student Name</th>
          <th>Book Title</th>
          <th>Date Borrowed</th>
          <th>Due Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        
        <tr>
          <td>Jonard Basillote</td>
          <td>Ice age</td>
          <td>Oct 1, 2025</td>
          <td>Oct 7, 2025</td>
          <td>
            <span class="badge bg-warning text-dark p-2">
             Due Soon
            </span>
          </td>
          <td>
            <div class="btn-group btn-group-sm" role="group">
              <button class="btn btn-success"><i class="fas fa-undo-alt me-1"></i> Return</button>
            </div>
          </td>
        </tr>

        <tr>
          <td>Jane Doe</td>
          <td>The Power of Habit</td>
          <td>Sept 20, 2025</td>
          <td>Sept 27, 2025</td>
          <td>
            <span class="badge bg-danger p-2">
             Overdue
            </span>
          </td>
          <td>
            <div class="btn-group btn-group-sm" role="group">
              <button class="btn btn-success"><i class="fas fa-undo-alt me-1"></i> Return</button>
            </div>
          </td>
        </tr>

      </tbody>
    </table>
  </div>
</div>
    </div>
        
    </body>
    <html></html>