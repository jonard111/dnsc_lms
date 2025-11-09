<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Announcements</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../Css/design.css">
</head>
<body>

  <input type="checkbox" id="sidebar-toggle">

    <!-- SIDEBAR -->
  <div class="sidebar">

      <div class="text-center mb-4 profile-info">
          <i class="fas fa-user-circle fa-3x mb-2"></i> 
        <h2 class="mt-2">Jonard Basillote</h2>
      </div>

    <nav class="nav flex-column text-start">
      <a href="dashboard_head.php" class="nav-link  ">
        <i class="fas fa-chart-bar me-2  "></i> <span>Dashboard</span>
      </a>
      <a href="student_record.php" class="nav-link">
        <i class="fas fa-users me-2"></i> <span>Student Record</span>
      </a>
      <a href="anouncement.php" class="nav-link active">
        <i class="fas fa-bullhorn me-2 active"></i> <span>Announcements</span>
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

  <!-- OVERLAY (mobile background) -->
  <div class="sidebar-overlay"></div>

  <!-- CONTENT -->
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
        <div class="d-flex flex-column text-end">
            <span class="fw-bold text-success d-block">Library MS</span> 
            <small class="text-muted" style="font-size:0.85rem;">Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;">
    </div>
</div>

<div class="sidebar-overlay"></div>


    <div class="container">
      <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h5 class="mb-2 mb-md-0">Announcements</h5>
        <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
          <i class="fas fa-plus-circle"></i> Create Announcement
        </button>
      </div>

      <div class="card shadow border-0  p-3 mb-4">
        <div class="card-body">
          <h6 class="mb-3">Announcements Overview</h6>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <div class="text-muted small ">Active</div>
              <div style="font-weight:600;">1</div>
            </div>
            <span class="status-pill status-active text-success fw-bold">Active</span>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted small">Expired</div>
              <div style="font-weight:600;">1</div>
            </div>
            <span class="status-pill status-expired text-danger fw-bold">Expired</span>
          </div>
        </div>
      </div>

  
      <h5 class="mb-3">Recent Announcements</h5>
      <div class="row g-3" id="announcementCards">
        <div class="col-md-6">
          <div class="card shadow border-0  p-3 h-100">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-1">Library Closed on Holiday</h6>
                  <div class="text-muted small">Posted by Admin • Sep 28, 2025 • <span class="text-muted">All Users</span></div>
                </div>
                <span class="status-pill status-active text-success fw-bold">Active</span>
              </div>
              <p class="mt-3 mb-3 text-truncate">
                The library will be closed on Oct 1 due to a local holiday. Please return borrowed items in advance...
              </p>
              <div class="mt-auto d-flex justify-content-between align-items-center">
                <div class="small text-muted">Views: 34</div>
                <div class="btn-group">
                  <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                  <button class="btn btn-sm btn-outline-success"><i class="fas fa-pen"></i></button>
                  <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow border-0  p-3 h-100">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-1">New E-Book Collection</h6>
                  <div class="text-muted small">Posted by Head Librarian • Oct 1, 2025 • <span class="text-muted">Students</span></div>
                </div>
                <span class="status-pill status-expired text-danger fw-bold">Expired</span>
              </div>
              <p class="mt-3 mb-3">We added 10 new e-books to our digital collection. Access them via the E-Books section.</p>
              <div class="mt-auto d-flex justify-content-between align-items-center">
                <div class="small text-muted">Views: 28</div>
                <div class="btn-group">
                  <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                  <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Announcement Modal -->
      <div class="modal fade" id="createAnnouncementModal" tabindex="-1" aria-labelledby="createAnnouncementModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="createAnnouncementModalLabel">
              <i class="fas fa-bullhorn me-2"></i> Create Announcement
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <form id="announcementForm">
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" id="modalAnnTitle" placeholder="Enter announcement title" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea class="form-control" id="modalAnnMessage" rows="4" placeholder="Write your message..." required></textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Audience</label>
                  <div class="border rounded p-3 bg-light">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="students" id="audStudents">
                      <label class="form-check-label" for="audStudents">Students</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="faculty" id="audFaculty">
                      <label class="form-check-label" for="audFaculty">Faculty</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="librarians" id="audLibrarians">
                      <label class="form-check-label" for="audLibrarians">Librarians</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="library_assistant" id="audAssistants">
                      <label class="form-check-label" for="audAssistants">Library Assistant</label>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Schedule (optional)</label>
                  <input type="datetime-local" class="form-control" id="modalAnnSchedule">
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-success">
                <i class="fas fa-paper-plane me-2"></i>Post Announcement
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
