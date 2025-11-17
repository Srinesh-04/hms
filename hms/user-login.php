<?php
session_start();
error_reporting(0);
include("include/config.php");

if(isset($_POST['submit'])) {
  $puname = $_POST['username'];	
  $ppwd = md5($_POST['password']);
  $ret = mysqli_query($con, "SELECT * FROM users WHERE email='$puname' and password='$ppwd'");
  $num = mysqli_fetch_array($ret);

  if($num > 0) {
    $_SESSION['login'] = $_POST['username'];
    $_SESSION['id'] = $num['id'];
    $pid = $num['id'];
    $uip = $_SERVER['REMOTE_ADDR'];
    $status = 1;
    mysqli_query($con, "INSERT INTO userlog(uid,username,userip,status) VALUES('$pid','$puname','$uip','$status')");
    header("location:dashboard.php");
  } else {
    $_SESSION['login'] = $_POST['username'];	
    $uip = $_SERVER['REMOTE_ADDR'];
    $status = 0;
    mysqli_query($con, "INSERT INTO userlog(username,userip,status) VALUES('$puname','$uip','$status')");
    echo "<script>alert('Invalid username or password');</script>";
    echo "<script>window.location.href='user-login.php'</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Login | HMS</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #224abe, #4e73df);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .card-header {
      background: transparent;
      border-bottom: none;
      text-align: center;
    }
    .card-header h3 {
      font-weight: 600;
      color: #224abe;
    }
    .btn-primary {
      background-color: #224abe;
      border: none;
      transition: all 0.3s;
    }
    .btn-primary:hover {
      background-color: #1e3f91;
    }
    .form-control {
      border-radius: 10px;
    }
    .forgot-link {
      text-decoration: none;
      font-size: 0.9rem;
    }
    .forgot-link:hover {
      text-decoration: underline;
    }
    .footer-text {
      text-align: center;
      font-size: 13px;
      color: #777;
      margin-top: 15px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="col-md-6 col-lg-4 mx-auto">
      <div class="card p-4">
        <div class="card-header">
          <h3><i class="fa-solid fa-user-lock me-2"></i>Patient Login</h3>
          <p class="text-muted mb-0">Access your HMS account</p>
        </div>
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="username" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <a href="forgot-password.php" class="forgot-link text-primary">Forgot Password?</a>
            </div>
            <div class="d-grid">
              <button type="submit" name="submit" class="btn btn-primary">
                Login <i class="fa-solid fa-arrow-right ms-2"></i>
              </button>
            </div>
          </form>

          <div class="text-center mt-3">
            <p>Don't have an account? <a href="registration.php" class="text-primary fw-semibold">Create one</a></p>
          </div>
        </div>
      </div>

      <div class="footer-text">
        &copy; <script>document.write(new Date().getFullYear());</script> HMS | All Rights Reserved
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
