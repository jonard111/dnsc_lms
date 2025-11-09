<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Announcements</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <link rel="stylesheet" href="../css/design.css">
</head>
<body class="bg-light">

<input type="checkbox" id="sidebar-toggle">

<div class="sidebar">
  
    <div class="profile-info">
      <i class="fas fa-user-circle"></i>
      <div class="profile-text">
        <h2>Jonard Basillote</h2>
      </div>
    </div>

    <nav class="nav flex-column text-start">
      <a href="dashboard_student.php" class="nav-link ">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span> 
      </a>
       <a href="myborrowedbook.php" class="nav-link ">
         <i class="fas fa-file-alt me-2"></i><span> My Borrowed Books</span>
     </a>
      <a href="requestbook.php" class="nav-link ">
        <i class="fas fa-file-alt me-2"></i><span>Request Books</span> 
      </a>
      <a href="announcement.php" class="nav-link active">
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
     <div class="top-header d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">

      <div class="d-flex align-items-center gap-2 flex-grow-1 me-3"> 
        <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>
         <div class="input-group">
            <input type="text" class="form-control" placeholder="Search announcement">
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



    <div class="recent-announcements mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Recent Announcements</h3>
        </div>

    <div class="card shadow border-0">
        <div class="list-group list-group-flush" id="announcementList">

            <div class="list-group-item list-group-item-action py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center me-3" style="flex-grow: 1; min-width: 0;">
                    <div class="me-3">
                        <h6 class="mb-0 text-truncate fw-bold" style="max-width: 250px;">
                            Library Closed on Holiday
                        </h6>
                        <span class="text-muted small text-truncate d-none d-lg-inline-block">
                            Posted by Admin • Sep 28, 2025 • The library will be closed on Oct 1...
                        </span>
                        <span class="text-muted small d-lg-none">
                            Sep 28, 2025
                        </span>
                    </div>
                    <span class="badge bg-success flex-shrink-0 d-none d-md-inline">Active</span>
                </div>
                
                <a href="announcement-detail-1.html" class="btn btn-sm btn-outline-secondary flex-shrink-0 ms-2">
                    Details →
                </a>
            </div>

            <div class="list-group-item list-group-item-action py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center me-3" style="flex-grow: 1; min-width: 0;">
                    <div class="me-3">
                        <h6 class="mb-0 text-truncate fw-bold" style="max-width: 250px;">
                            Extended Hours for Finals Week
                        </h6>
                        <span class="text-muted small text-truncate d-none d-lg-inline-block">
                            Posted by Admin • Sep 20, 2025 • Extended hours until 10 PM...
                        </span>
                        <span class="text-muted small d-lg-none">
                            Sep 20, 2025
                        </span>
                    </div>
                    <span class="badge bg-success flex-shrink-0 d-none d-md-inline">Active</span>
                </div>
                
                <a href="announcement-detail-2.html" class="btn btn-sm btn-outline-secondary flex-shrink-0 ms-2">
                    Details →
                </a>
            </div>

            <div class="list-group-item list-group-item-action py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center me-3" style="flex-grow: 1; min-width: 0;">
                    <div class="me-3">
                        <h6 class="mb-0 text-truncate fw-bold" style="max-width: 250px;">
                            Library Closed on Holiday
                        </h6>
                        <span class="text-muted small text-truncate d-none d-lg-inline-block">
                            Posted by Admin • Sep 28, 2025 • The library will be closed on Oct 1...
                        </span>
                        <span class="text-muted small d-lg-none">
                            Sep 28, 2025
                        </span>
                    </div>
                    <span class="badge bg-success flex-shrink-0 d-none d-md-inline">Active</span>
                </div>
                
                <a href="announcement-detail-1.html" class="btn btn-sm btn-outline-secondary flex-shrink-0 ms-2">
                    Details →
                </a>
            </div>
            
            <div class="list-group-item list-group-item-action py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center me-3" style="flex-grow: 1; min-width: 0;">
                    <div class="me-3">
                        <h6 class="mb-0 text-truncate fw-bold" style="max-width: 250px;">
                            New Book Donation Drive
                        </h6>
                        <span class="text-muted small text-truncate d-none d-lg-inline-block">
                            Posted by Admin • Sep 01, 2025 • Collected over 500 books...
                        </span>
                        <span class="text-muted small d-lg-none">
                            Sep 01, 2025
                        </span>
                    </div>
                    <span class="badge bg-secondary flex-shrink-0 d-none d-md-inline">Expired</span>
                </div>
                
                <a href="announcement-detail-3.html" class="btn btn-sm btn-outline-secondary flex-shrink-0 ms-2">
                    Details →
                </a>
            </div>

            <div class="list-group-item list-group-item-action py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center me-3" style="flex-grow: 1; min-width: 0;">
                    <div class="me-3">
                        <h6 class="mb-0 text-truncate fw-bold" style="max-width: 250px;">
                            Library Closed on Holiday
                        </h6>
                        <span class="text-muted small text-truncate d-none d-lg-inline-block">
                            Posted by Admin • Sep 28, 2025 • The library will be closed on Oct 1...
                        </span>
                        <span class="text-muted small d-lg-none">
                            Sep 28, 2025
                        </span>
                    </div>
                    <span class="badge bg-success flex-shrink-0 d-none d-md-inline">Active</span>
                </div>
                
                <a href="announcement-detail-1.html" class="btn btn-sm btn-outline-secondary flex-shrink-0 ms-2">
                    Details →
                </a>
            </div>

        </div>
    </div>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
