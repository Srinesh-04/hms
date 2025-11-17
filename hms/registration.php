<?php
include_once('include/config.php');
if(isset($_POST['submit']))
{
  $fname=$_POST['full_name'];
  $address=$_POST['address'];
  $city=$_POST['city'];
  $gender=$_POST['gender'];
  $email=$_POST['email'];
  $password=md5($_POST['password']);
  $query=mysqli_query($con,"insert into users(fullname,address,city,gender,email,password) values('$fname','$address','$city','$gender','$email','$password')");
  if($query){
    echo "<script>alert('Successfully Registered. You can login now');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Registration | HMS</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #4e73df, #224abe);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #333;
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
    }
    .btn-primary:hover {
      background-color: #1e3f91;
    }
    .form-control {
      border-radius: 10px;
    }
    .gender-options label {
      margin-right: 15px;
      font-weight: 500;
    }
    .footer-text {
      text-align: center;
      font-size: 13px;
      color: #777;
      margin-top: 15px;
    }
  </style>

  <script>
    function valid() {
      if(document.registration.password.value != document.registration.password_again.value){
        alert("Password and Confirm Password Field do not match!");
        document.registration.password_again.focus();
        return false;
      }
      return true;
    }
  </script>
</head>

<body>
  <div class="container">
    <div class="col-md-6 col-lg-5 mx-auto">
      <div class="card p-4">
        <div class="card-header">
          <h3><i class="fa-solid fa-user-plus me-2"></i>Patient Registration</h3>
          <p class="text-muted mb-0">Create your HMS account below</p>
        </div>
        <div class="card-body">
          <form name="registration" method="post" onSubmit="return valid();">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" name="full_name" placeholder="Enter your name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Address</label>
              <input type="text" class="form-control" name="address" placeholder="Enter your address" required>
            </div>
            <div class="mb-3">
              <label class="form-label">City</label>
              <input type="text" class="form-control" name="city" placeholder="Enter your city" required>
            </div>
            <div class="mb-3 gender-options">
              <label class="form-label d-block">Gender</label>
              <input type="radio" id="female" name="gender" value="female"> <label for="female">Female</label>
              <input type="radio" id="male" name="gender" value="male"> <label for="male">Male</label>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" id="email" onBlur="userAvailability()" placeholder="Enter your email" required>
              <span id="user-availability-status1" class="small text-danger"></span>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm Password</label>
              <input type="password" class="form-control" name="password_again" id="password_again" placeholder="Re-enter password" required>
            </div>
            <div class="mb-3 form-check">
              <input type="checkbox" class="form-check-input" id="agree" checked disabled>
              <label for="agree" class="form-check-label">I agree to the terms and conditions</label>
            </div>
            <div class="d-grid">
              <button type="submit" name="submit" class="btn btn-primary">
                Register <i class="fa-solid fa-arrow-right ms-2"></i>
              </button>
            </div>
            <div class="text-center mt-3">
              <p>Already have an account? <a href="user-login.php" class="text-primary fw-semibold">Login here</a></p>
            </div>
          </form>
        </div>
      </div>
      <div class="footer-text">
        &copy; <script>document.write(new Date().getFullYear());</script> HMS | All Rights Reserved
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function userAvailability() {
      jQuery.ajax({
        url: "check_availability.php",
        data: 'email=' + $("#email").val(),
        type: "POST",
        success: function (data) {
          $("#user-availability-status1").html(data);
        },
        error: function () {}
      });
    }
  </script>
</body>
</html>
