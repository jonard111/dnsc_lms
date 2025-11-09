<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="../css/design.css">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body >
    
    <input type="checkbox" id="sidebar-toggle">

<div class="sidebar">
  
    <div class="profile-info">
      <i class="fas fa-user-circle"></i>
      <div class="profile-text">
        <h2>Jonard Basillote</h2>
      </div>
    </div>

  <nav class="nav flex-column text-start">
    <a href="dashboard_admin.php" class="nav-link active">
      <i class="fas fa-chart-bar me-2"></i> <span>Dashboard</span>
    </a>
    <a href="users.php" class="nav-link">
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

<div class="sidebar-overlay"></div>
<div class="content flex-grow-1">

    <div class="top-header d-flex justify-content-between align-items-center mb-4 bg-white  border-bottom ">


      <div class="d-flex align-items-center gap-2">
        <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>
        <h3 class="mb-0 fw-semibold text-success">Welcome Admin</h3>
      </div>

      <div class="d-flex align-items-center">
        <div class="text-end">
          <span class="fw-bold text-success d-block">Library MS</span>
          <small class="text-muted" >Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;">
      </div>
    </div>
  
  <!--card-->

     <div class="row g-4 ">

      <div class="col-md-3 ">
        <div class="dashboard-card dashboard-card-green text-center">
    <p class="fw-bold fs-4 text-success">50</p>
            <h5>Total Users</h5>
        
            <small class="text-muted">+5 new this week</small>
          </div>
        </div>

      <div class="col-md-3 ">
        <div class="dashboard-card dashboard-card-blue text-center">
 <p class="stat text-primary fw-bold fs-3">2</p>
            <h5 class="card-title">System Reports</h5>
           
            <small class="text-muted">Reports generated this month</small>
          </div>
        </div>

      <div class="col-md-3 ">
        <div class="dashboard-card dashboard-card-orange text-center">
           <p class="stat text-warning fw-bold fs-3">2 Active</p>
            <h5 class="card-title">Announcements</h5>
 
            <small class="text-muted">Last posted: Oct 5, 2025</small>
          </div>
        </div>
    

      <div class="col-md-3 ">
        <div class="dashboard-card dashboard-card-purple text-center">
            <p class="stat text-info fw-bold fs-3">25</p>
            <h5 class="card-title"> E-Books</h5>

            <small class="text-muted">Available e-books</small>
          </div>
        </div>
    
    
  </div>
  
    <div class="card shadow-sm p-4 mt-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
    <h5 class="mb-2 mb-md-0">System Usage</h5>

    <!-- Simple Time Range Buttons -->
    <div class="btn-group" role="group" aria-label="Time Range">
      <button type="button" class="btn btn-outline-success btn-sm active" onclick="updateChart('week', event)">This Week</button>
      <button type="button" class="btn btn-outline-success btn-sm" onclick="updateChart('month', event)">Last Month</button>
      <button type="button" class="btn btn-outline-success btn-sm" onclick="updateChart('year', event)">Last Year</button>
    </div>
  </div>

  <!-- Chart -->
  <canvas id="systemUsageChart" height="200"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('systemUsageChart').getContext('2d');

// Sample data 
const chartData = {
  week:  { labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], data: [15, 22, 30, 25, 35, 40, 38] },
  month: { labels: ['Week 1','Week 2','Week 3','Week 4'], data: [32, 45, 38, 41] },
  year:  { labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct'], data: [25, 28, 30, 35, 40, 42, 38, 45, 48, 50] }
};

// Initialize Chart
let chart = new Chart(ctx, {
  type: 'line',
  data: {
    labels: chartData.week.labels,
    datasets: [{
      label: 'Active Users',
      data: chartData.week.data,
      borderColor: '#10B981',
      backgroundColor: 'rgba(16, 185, 129, 0.2)',
      fill: true,
      tension: 0.4,
      pointRadius: 4,
      pointBackgroundColor: '#059669'
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: {
        beginAtZero: true,
        max: 50, // ✅ limit max users to 50
        ticks: { stepSize: 10 }
      }
    }
  }
});

// Function to update chart
function updateChart(period, event) {
  chart.data.labels = chartData[period].labels;
  chart.data.datasets[0].data = chartData[period].data;
  chart.update();

  // Toggle active button style
  document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
  event.target.classList.add('active');
}
</script>
</div>
</body>
</html>
