register.html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DNSC LMS - Register</title>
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
            Create your account to manage library resources, access books, 
            and track your activity efficiently.
          </p>
        </div>
      </div>

  
      <div class="col-md-5">
        <div class="auth-card card p-5 shadow-lg">
          <h2 class="text-gradient text-center mb-4">Register Account</h2>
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

            <div class="row mb-3">
              <div class="col">
                <input type="text" class="form-control" id="firstName" name="firstName" placeholder="First name" required>
              </div>
              <div class="col">
                <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Last name" required>
              </div>
            </div>

           
            <div class="mb-3">
              <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
            </div>

            
            <div class="mb-3">
              <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            </div>
            <div class="mb-3">
              <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
            </div>

            <button type="submit" class="btn btn-gradient-green w-100">Register</button>
          </form>

          <p class="mt-3 text-center">Already have an account? <a href="login.html">Login</a></p>
        </div>
      </div>

    </div>
  </div>

</body>
</html>