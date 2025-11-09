<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../Css/book.css">
 <link rel="stylesheet" href="../css/design.css">
</head>
<body>

<input type="checkbox" id="sidebar-toggle">

<div class="sidebar">
  
    <div class="profile-info">
      <i class="fas fa-user-circle"></i>
      <div class="profile-text">
        <h2>Jonard Basillote</h2>
      </div>
    </div>

    <nav class="nav flex-column text-start">
      <a href="dashboard_faculty.php" class="nav-link active">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span> 
      </a>
       <a href="myborrowedbook.php" class="nav-link ">
         <i class="fas fa-file-alt me-2"></i><span> My Borrowed Books</span>
     </a>
      <a href="requestbook.php" class="nav-link ">
        <i class="fas fa-file-alt me-2"></i><span>Request Books</span> 
      </a>
      <a href="announcement.php" class="nav-link ">
        <i class="fas fa-bullhorn me-2"></i><span>Announcements</span> 
      </a>
       <a href="notification.php" class="nav-link">
        <i class="fas fa-solid fa-bell me-2"></i><span>Notification</span> 
      </a>
       <a href="books.php" class="nav-link">
        <i class="fas fa-book-open me-2"></i><span>Books</span> 
      </a>
      <a href="../index.php" class="nav-link  fw-bold">
        <i class="fas fa-sign-out-alt me-2"></i><span>Logout</span> 
      </a>
  </nav>
</div>

 <div class="sidebar-overlay"></div>

<div class="content flex-grow-1">

    <div class="top-header d-flex justify-content-between align-items-center mb-4 bg-white border-bottom">
      <div class="d-flex align-items-center">
        <label for="sidebar-toggle" class="toggle-btn d-lg-none me-2">
          <i class="fas fa-bars"></i>
        </label>
        <h3 class="mb-0 fw-semibold text-success">Welcome Faculty</h3>
      </div>

      <div class="d-flex align-items-center gap-2">
        <div class="text-end">
          <span class="fw-bold text-success d-block">Library MS</span>
          <small class="text-muted">Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;" />
      </div>
    </div>

  <div class="row g-4 ">

      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-purple text-center">
          <h5 class="card-title">Borrowed Books</h5>
          <p class="stat text-primary fw-bold fs-3">4</p>
          <small class="text-muted">Currently borrowed</small>
        </div>
      </div>
    
    
      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-orange text-center">
          <h5 class="card-title">Requests</h5>
          <p class="stat text-warning fw-bold fs-3">1</p>
          <p class="fs-6 text-muted">Pending approvals</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-blue text-center">
          <h5 class="card-title">Announcements</h5>
          <p class="stat text-primary fw-bold fs-3">8</p>
          <p class="fs-6 text-muted">Unread updates</p>
        </div>
      </div>
    

      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-green text-center">
          <h5 class="card-title">E-Books</h5>
          <p class="stat text-warning fw-bold fs-3">25</p>
          <p class="fs-6 text-muted">Access available e-books</p>
        </div>
      </div>

  </div>
<br>

   <section >
            <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3 ">
                <h3 class="mb-2 mb-md-0">My Reading List</h3>
            </div>
             <div class="row row-cols-2 row-cols-md-6 g-3">
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <img src="../images/bookcover1.jpg" class="card-img-top" alt="How to Study Smart" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">How to Study Smart</h5>
                            <small class="card-subtitle text-muted">Adam Robinson</small>
                        </div>
                         <button class="btn btn-outline-success btn-sm m-2">Continue Reading</button>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="Mindset" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">Mindset</h5>
                            <small class="card-subtitle text-muted">Carol S. Dweck</small>
                        </div>
                          <button class="btn btn-outline-success btn-sm m-2">Continue Reading</button>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <img src="../images/bookcover3.jpg" class="card-img-top" alt="Make It Stick" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">Make It Stick</h5>
                            <small class="card-subtitle text-muted">Peter C. Brown</small>
                        </div>
                          <button class="btn btn-outline-success btn-sm m-2">Continue Reading</button>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="The Learning Habit" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Learning Habit</h5>
                            <small class="card-subtitle text-muted">Stephanie Donaldson-Pressman</small>
                        </div>
                         <button class="btn btn-outline-success btn-sm m-2">Continue Reading</button>
                    </div>
                </div>
            </div>
        </section>

</div>

</body>
</html>
