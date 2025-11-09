<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../Css/book.css">
  <link rel="stylesheet" href="../Css/design.css">

</head>

<body >
  <div class="container-fluid">

    <input type="checkbox" id="sidebar-toggle">

    
  <!-- Sidebar -->
  <div class="sidebar">

    <div class="profile-info">
      <i class="fas fa-user-circle"></i>
      <div class="profile-text">
        <h2>Jonard Basillote</h2>
      </div>
    </div>
    <nav class="nav flex-column text-start">
      <a href="dashboard_head.php" class="nav-link ">
        <i class="fas fa-chart-bar me-2"></i> <span>Dashboard</span>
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
      <a href="books.php" class="nav-link active">
        <i class="fas fa-book-open me-2 "></i> <span>Books</span>
      </a>
      <a href="borrow_return.php" class="nav-link">
        <i class="fas fa-file-import me-2"></i> <span>Borrow/Return</span>
      </a>
      <a href="reservation.php" class="nav-link">
        <i class="fas fa-bookmark me-2"></i> <span>Reservation</span>
      </a>
      <a href="../index.php" class="nav-link text-danger fw-bold">
        <i class="fas fa-sign-out-alt me-2"></i> <span>Logout</span>
      </a>
    </nav>
  </div>

  <div class="sidebar-overlay"></div>
  
      <div class="content flex-grow-1">
        <div class="top-header d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">

          <div class="d-flex align-items-center gap-2 flex-grow-1 me-3"> 
              
              <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>

              <div class="input-group">
                  <input type="text" class="form-control" placeholder="Search book">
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

    
      <section>
        <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
          <h5 class="mb-2 mb-md-0">Most Popular Books</h5>
          <a href="all_book.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>

    <div class="row row-cols-2 row-cols-md-6 g-3">
         
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card card-wrapper position-relative dashboard-card shadow">
              <span class="badge-status badge-completed">NEW</span>
              <img src="../images/bookcover3.jpg" class="card-img-top" alt="Atomic Habits" />
              <div class="card-body p-2">
                <h5 class="card-title mb-1">Atomic Habits</h5>
                <small class="card-subtitle text-muted">James Clear</small>
              </div>
            </div>
        </div>

    </div>
</section>

<section>
    <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
          <h5 class="mb-2 mb-md-0">Most Popular E-Books</h5>
          <a href="all_ebooks.php" class="btn btn-sm btn-outline-primary">View All</a>
    </div>

   <div class="row row-cols-2 row-cols-md-6 g-3">

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card card-wrapper position-relative dashboard-card shadow">
              <span class="badge-status badge-completed">NEW</span>
              <img src="../images/bookcover3.jpg" class="card-img-top" alt="Atomic Habits" />
              <div class="card-body p-2">
                <h5 class="card-title mb-1">Atomic Habits</h5>
                <small class="card-subtitle text-muted">James Clear</small>
              </div>
            </div>
        </div>
        
    </div>
  </section>

    </div> 

  </div> 
</body>
</html>
