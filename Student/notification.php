<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notification</title>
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
      <a href="announcement.php" class="nav-link ">
        <i class="fas fa-bullhorn me-2"></i><span>Announcements</span> 
      </a>
       <a href="notification.php" class="nav-link active">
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


      <div class="d-flex align-items-center gap-2">
        <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>
        <h3 class="mb-0 fw-semibold text-success">Notifications</h3>
      </div>

 <div class="d-flex align-items-center gap-2">
        <div class="text-end">
          <span class="fw-bold text-success d-block">Library MS</span>
          <small class="text-muted">Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;">
      </div>
    </div>



   <div class="card shadow border-0">
    <div class="list-group list-group-flush" id="notificationList">

        <div class="list-group-item list-group-item-action py-3 d-flex align-items-center">
            
            <div class="d-flex align-items-center me-3 flex-grow-1 overflow-hidden">
                <div class="me-3 overflow-hidden">
                    <h6 class="mb-0 text-truncate fw-bold">
                        Book Ready for Pickup!
                    </h6>
                    <span class="text-muted small text-truncate d-none d-lg-inline-block">
                        Your reservation for **Memory by Angel** is ready at the desk. Please pick up within 2 days.
                    </span>
                    <span class="text-muted small d-lg-none">
                        1 hour ago
                    </span>
                </div>
                <span class="badge bg-primary flex-shrink-0 d-none d-md-inline ms-auto">Pickup</span>
            </div>
            
            </div>

        <div class="list-group-item list-group-item-action py-3 d-flex align-items-center">
            <div class="d-flex align-items-center me-3 flex-grow-1 overflow-hidden">
                <div class="me-3 overflow-hidden">
                    <h6 class="mb-0 text-truncate fw-bold text-danger">
                        Overdue Return
                    </h6>
                    <span class="text-muted small text-truncate d-none d-lg-inline-block">
                        A late Returned of *Prayer Journal* Payment must be made in person at the library.
                    </span>
                    <span class="text-muted small d-lg-none">
                        5 hours ago
                    </span>
                </div>
                <span class="badge bg-danger flex-shrink-0 d-none d-md-inline ms-auto">Penalty</span>
            </div>
        </div>
        
        <div class="list-group-item list-group-item-action py-3 d-flex align-items-center">
            <div class="d-flex align-items-center me-3 flex-grow-1 overflow-hidden">
                <div class="me-3 overflow-hidden">
                    <h6 class="mb-0 text-truncate fw-bold">
                        Library Closed for Maintenance
                    </h6>
                    <span class="text-muted small text-truncate d-none d-lg-inline-block">
                        The library will be closed from 12 PM - 2 PM on Monday for scheduled system maintenance.
                    </span>
                    <span class="text-muted small d-lg-none">
                        2 hours ago
                    </span>
                </div>
                <span class="badge bg-secondary flex-shrink-0 d-none d-md-inline ms-auto">Announcement</span>
            </div>
        </div>

        <div class="list-group-item list-group-item-action py-3 d-flex align-items-center">
            <div class="d-flex align-items-center me-3 flex-grow-1 overflow-hidden">
                <div class="me-3 overflow-hidden">
                    <h6 class="mb-0 text-truncate fw-bold">
                        Book Ready for Pickup!
                    </h6>
                    <span class="text-muted small text-truncate d-none d-lg-inline-block">
                        Your reservation for **Memory by Angel** is ready at the desk. Please pick up within 2 days.
                    </span>
                    <span class="text-muted small d-lg-none">
                        1 hour ago
                    </span>
                </div>
                <span class="badge bg-primary flex-shrink-0 d-none d-md-inline ms-auto">Pickup</span>
            </div>
        </div>

        <div class="list-group-item list-group-item-action py-3 d-flex align-items-center">
            <div class="d-flex align-items-center me-3 flex-grow-1 overflow-hidden">
                <div class="me-3 overflow-hidden">
                    <h6 class="mb-0 text-truncate fw-bold">
                        Book Ready for Pickup!
                    </h6>
                    <span class="text-muted small text-truncate d-none d-lg-inline-block">
                        Your reservation for **Memory by Angel** is ready at the desk. Please pick up within 2 days.
                    </span>
                    <span class="text-muted small d-lg-none">
                        1 hour ago
                    </span>
                </div>
                <span class="badge bg-primary flex-shrink-0 d-none d-md-inline ms-auto">Pickup</span>
            </div>
        </div>
        <div class="list-group-item list-group-item-action py-3 d-flex align-items-center">
            <div class="d-flex align-items-center me-3 flex-grow-1 overflow-hidden">
                <div class="me-3 overflow-hidden">
                    <h6 class="mb-0 text-truncate fw-bold">
                        Book Ready for Pickup!
                    </h6>
                    <span class="text-muted small text-truncate d-none d-lg-inline-block">
                        Your reservation for **Memory by Angel** is ready at the desk. Please pick up within 2 days.
                    </span>
                    <span class="text-muted small d-lg-none">
                        1 hour ago
                    </span>
                </div>
                <span class="badge bg-primary flex-shrink-0 d-none d-md-inline ms-auto">Pickup</span>
            </div>
        </div>
        <div class="list-group-item list-group-item-action py-3 d-flex align-items-center">
            <div class="d-flex align-items-center me-3 flex-grow-1 overflow-hidden">
                <div class="me-3 overflow-hidden">
                    <h6 class="mb-0 text-truncate fw-bold">
                        Book Ready for Pickup!
                    </h6>
                    <span class="text-muted small text-truncate d-none d-lg-inline-block">
                        Your reservation for **Memory by Angel** is ready at the desk. Please pick up within 2 days.
                    </span>
                    <span class="text-muted small d-lg-none">
                        1 hour ago
                    </span>
                </div>
                <span class="badge bg-primary flex-shrink-0 d-none d-md-inline ms-auto">Pickup</span>
            </div>
        </div>
    </div>
</div>
</div>
  </body>
  </html>