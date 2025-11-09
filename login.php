<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DNSC LMS - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="Css/style.css">
</head>
<body class="auth-hero-bg d-flex justify-content-center align-items-center vh-100">

  <div class="container">
    <div class="row justify-content-center align-items-center">

     
      <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
        <div class="d-flex flex-column align-items-center align-items-md-start">
          <img src="images/dnsc_logo.png" alt="DNSC Logo" class="img-fluid mb-3" style="max-height: 160px;">
          <h1 class="text-gradient">Davao del Norte State College</h1>
          <h2 class="text-gradient">Library Management System</h2>
          <p class="mt-3 text-muted">
            Login to access your personalized dashboard, manage books, and 
            track your library activity.
          </p>
        </div>
      </div>

     
      <div class="col-md-5">
        <div class="auth-card card p-5 shadow-lg">
          <h2 class="text-gradient text-center mb-4">Login</h2>
          <form action="dashboard.html" method="POST">

           
            <div class="mb-3">
              <select class="form-select" id="role" name="role" required>
                <option selected disabled>Select Role</option>
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
                <option value="head librarian">Head Librarian</option>
                <option value="library assistant">Library Assistant</option>
                <option value="admin">Admin</option>
              </select>
            </div>

            <div class="mb-3">
              <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>

            
            <div class="mb-3">
              <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            </div>

          
            <button type="submit" class="btn btn-gradient-green w-100">Login</button>
          </form>

          <p class="mt-3 text-center">Don't have an account? <a href="register.html">Register</a></p>
        </div>
      </div>

    </div>
  </div>

</body>
</html>
