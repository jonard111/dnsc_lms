<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Head Librarian</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

  <!-- Your CSS -->
  <link rel="stylesheet" href="../Css/design.css" >

</head>
<body>

  <!-- Sidebar Toggle Checkbox -->
  <input type="checkbox" id="sidebar-toggle" />

  <!-- Sidebar -->
  <div class="sidebar">
    
    <div class="profile-info">
      <i class="fas fa-user-circle"></i>
      <div class="profile-text">
        <h2>Jonard Basillote</h2>
      </div>
    </div>

    <nav class="nav flex-column text-start">
      <a href="dashboard_head.php" class="nav-link active ">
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

  <!-- Overlay for mobile -->
  <div class="sidebar-overlay"></div>

  <!-- Main Content -->
  <div class="content flex-grow-1">
    <!-- Top Header -->
    <div class="top-header d-flex justify-content-between align-items-center mb-4 bg-white border-bottom">
      <div class="d-flex align-items-center">
        <label for="sidebar-toggle" class="toggle-btn d-lg-none me-2">
          <i class="fas fa-bars"></i>
        </label>
        <h4 class="mb-0 fw-semibold text-success">Welcome Head Librarian</h4>
      </div>
      <div class="d-flex align-items-center gap-2">
        <div class="text-end">
          <span class="fw-bold text-success d-block">Library MS</span>
          <small class="text-muted">Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;" />
      </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-green text-center">
          <div class="dashboard-icon dashboard-icon-green mx-auto mb-3">
            <i class="fas fa-book"></i>
          </div>
          <h5>Total Books</h5>
          <p class="fw-bold fs-4 text-success">50</p>
          <small class="text-muted">Available in library</small>
        </div>
      </div>

      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-blue text-center">
          <div class="dashboard-icon dashboard-icon-blue mx-auto mb-3">
            <i class="fas fa-users"></i>
          </div>
          <h5>Student Records</h5>
          <p class="text-muted">Manage and update students</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-orange text-center">
          <div class="dashboard-icon dashboard-icon-orange mx-auto mb-3">
            <i class="fas fa-file-import"></i>
          </div>
          <h5>Borrow/Return</h5>
          <p class="text-muted">Track borrowing history</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="dashboard-card dashboard-card-purple text-center">
          <div class="dashboard-icon dashboard-icon-purple mx-auto mb-3">
            <i class="fas fa-laptop"></i>
          </div>
          <h5>E-Books</h5>
          <p class="text-muted">Access library e-books</p>
        </div>
      </div>
    </div>

    <!-- Chart Section -->
    <div class="card shadow-sm p-4 mt-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h5>Borrow Overview</h5>
        <div class="btn-group">
          <button type="button" class="btn btn-outline-success btn-sm active" onclick="updateChart('week', event)">This Week</button>
          <button type="button" class="btn btn-outline-success btn-sm" onclick="updateChart('month', event)">Last Month</button>
          <button type="button" class="btn btn-outline-success btn-sm" onclick="updateChart('year', event)">Last Year</button>
        </div>
      </div>
      <canvas id="systemUsageChart" height="200"></canvas>
    </div>
  </div>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('systemUsageChart').getContext('2d');
    const chartData = {
      week: { labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], data: [15,22,30,25,35,40,38] },
      month: { labels: ['Week 1','Week 2','Week 3','Week 4'], data: [32,45,38,41] },
      year: { labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct'], data: [25,28,30,35,40,42,38,45,48,50] }
    };

    let chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: chartData.week.labels,
        datasets: [{
          label: 'Active Borrowers',
          data: chartData.week.data,
          borderColor: '#10B981',
          backgroundColor: 'rgba(16,185,129,0.2)',
          fill: true,
          tension: 0.4,
          pointRadius: 4,
          pointBackgroundColor: '#059669'
        }]
      },
      options: { responsive: true, plugins: { legend: { display: false } } }
    });

    function updateChart(period, event) {
      chart.data.labels = chartData[period].labels;
      chart.data.datasets[0].data = chartData[period].data;
      chart.update();
      document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
      event.target.classList.add('active');
    }
  </script>
<footer class="footer mt-auto">
  <div class="container text-center py-4">
    <img src="../images/dnsc_logo.png" alt="DNSC Logo" class="footer-logo mb-2">
    
    <h6 class="fw-semibold text-success mb-1">
      Davao del Norte State College —Library Management System
    </h6>
    
    <p class="footer-copy small text-secondary mb-0">
      &copy; 2025 Davao del Norte State College. All Rights Reserved.
    </p>
  </div>
</footer>

</body>
</html>
