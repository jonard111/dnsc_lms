<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assistant Dashboard </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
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
    <a href="dashboard_assistant.php" class="nav-link active">
      <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span> 
    </a>
     <a href="manage_books.php" class="nav-link ">
      <i class="fas fa-book-open me-2"></i><span> Manage Books</span>
    </a>
    <a href="student.php" class="nav-link">
      <i class="fas fa-users me-2"></i><span>Student Records</span> 
    </a> 
     <a href="borrow_return.php" class="nav-link">
      <i class="fas fa-file-alt me-2"></i><span>Borrow & Return</span> 
    </a>
    <a href="reservation.php" class="nav-link">
      <i class="fas fa-bookmark me-2"></i><span>Reservation</span> 
    </a>
     <a href="notification.php" class="nav-link ">
        <i class="fas fa-solid fa-bell me-2"></i><span>Notification</span> 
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
        <h3 class="mb-0 fw-semibold text-success">Welcome Assistant</h3>
      </div>

    <div class="d-flex align-items-center gap-2">
        <div class="text-end">
          <span class="fw-bold text-success d-block">Library MS</span>
          <small class="text-muted">Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;">
      </div>
    </div>

   <div class="row g-4">
      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-blue text-center">
          <div class="dashboard-icon dashboard-icon-blue mx-auto mb-3">
            <i class="fas fa-book"></i>
          </div>
          <h5 class="card-title">Total Books</h5>
          <p class="stat text-success fw-bold fs-3">50</p>
          <small class="text-muted">Available in library</small>
        </div>
      </div>

      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-green text-center">
          <div class="dashboard-icon dashboard-icon-green mx-auto mb-3">
            <i class="fas fa-users"></i>
          </div>
          <h5 class="card-title">Student Records</h5>
          <p class="fs-6 text-muted">Manage and update students</p>
        </div>
      </div>
    
      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-purple text-center">
          <div class="dashboard-icon dashboard-icon-purple mx-auto mb-3">
            <i class="fas fa-file-alt"></i>
          </div>
          <h5 class="card-title">📑 Borrow/Return</h5>
          <p class="fs-6 text-muted">Track borrowing history</p>
        </div>
      </div>
    
      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-orange text-center">
          <div class="dashboard-icon dashboard-icon-orange mx-auto mb-3">
            <i class="fas fa-laptop"></i>
          </div>
          <h5 class="card-title">E-Books</h5>
          <p class="fs-6 text-muted">Access library e-books</p>
        </div>
      </div>
      
   
  

<div class="card shadow-sm card-body ">
    <div class="card-body">
        <h5 class="fw-bold mb-3">
        Recent Library Transactions
        </h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date & Time</th>
                        <th>Activity</th>
                        <th>Details</th>
                        </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Oct 4, 10:15 AM</td>
                        <td><i class="fas fa-book-reader text-primary"></i> Borrowed</td>
                        <td>John Paul Mendoza borrowed <strong>“I Keep Waking Up At 2 AM”</strong></td>
                        </tr>
                    <tr>
                        <td>Oct 4, 9:30 AM</td>
                        <td><i class="fas fa-undo-alt text-success"></i> Returned</td>
                        <td>Jonard Basillote returned <strong>“Atomic Habits”</strong> <span class="text-danger">(2 days overdue)</span></td>
                        </tr>
                    <tr>
                        <td>Oct 4, 9:35 AM</td>
                        <td><i class="fas fa-wallet text-warning"></i> Fine Paid</td>
                        <td>**₱100.00** fine paid by Jonard Basillote.</td>
                        </tr>
                    <tr>
                        <td>Oct 3, 4:45 PM</td>
                        <td><i class="fas fa-book-medical text-info"></i> New Inventory</td>
                        <td>**10 copies** of **“The Silent Patient”** added.</td>
                        </tr>
                    <tr>
                        <td>Oct 3, 2:10 PM</td>
                        <td><i class="fas fa-user-edit text-secondary"></i> Admin Update</td>
                        <td>Record updated for **Ruel Cliant Parsan**.</td>
                        </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
    

</body>
</html>
