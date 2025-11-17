<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();

if (isset($_POST['submit'])) {
    $specilization = $_POST['Doctorspecialization'];
    $doctorid = $_POST['doctor'];
    $userid = $_SESSION['id'];
    $fees = $_POST['fees'];
    $appdate = $_POST['appdate'];
    $time = $_POST['apptime'];
    $userstatus = 1;
    $docstatus = 1;

    $query = mysqli_query($con, "INSERT INTO appointment(doctorSpecialization, doctorId, userId, consultancyFees, appointmentDate, appointmentTime, userStatus, doctorStatus)
        VALUES('$specilization','$doctorid','$userid','$fees','$appdate','$time','$userstatus','$docstatus')");
    if ($query) {
        echo "<script>alert('Your appointment has been successfully booked!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User | Book Appointment</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6fc;
      display: flex;
      min-height: 100vh;
      margin: 0;
    }

    /* Sidebar same as dashboard */
    .sidebar {
      width: 240px;
      background: #1f2a36;
      color: #fff;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 10;
    }

    .navbar-title {
      text-transform: uppercase;
      font-size: 12px;
      color: #9faecb;
      padding: 15px 20px;
      letter-spacing: 1px;
    }

    .main-navigation-menu {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .main-navigation-menu li a {
      display: block;
      color: #cfd8dc;
      padding: 12px 20px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .main-navigation-menu li a:hover,
    .main-navigation-menu li.active > a {
      background: #304156;
      color: #fff;
    }

    .item-media {
      display: inline-block;
      width: 25px;
    }

    .item-inner {
      display: inline-block;
      vertical-align: middle;
    }

    /* Content */
    .app-content {
      margin-left: 240px;
      width: calc(100% - 240px);
      padding: 30px;
    }

    .page-header {
      background: linear-gradient(135deg, #224abe, #4e73df);
      color: #fff;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      margin-bottom: 30px;
    }

    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background: #fff;
      padding: 25px;
    }

    .card-title {
      font-size: 1.3rem;
      font-weight: 600;
      color: #224abe;
      margin-bottom: 20px;
    }

    .btn-primary {
      background: #4e73df;
      border: none;
    }

    .btn-primary:hover {
      background: #224abe;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 200px;
      }
      .app-content {
        margin-left: 200px;
        width: calc(100% - 200px);
      }
    }

    @media (max-width: 576px) {
      .sidebar {
        display: none;
      }
      .app-content {
        margin: 0;
        width: 100%;
      }
    }
  </style>

  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script>
    function getdoctor(val) {
      $.ajax({
        type: "POST",
        url: "get_doctor.php",
        data: 'specilizationid=' + val,
        success: function(data) {
          $("#doctor").html(data);
        }
      });
    }

    function getfee(val) {
      $.ajax({
        type: "POST",
        url: "get_doctor.php",
        data: 'doctor=' + val,
        success: function(data) {
          $("#fees").html(data);
        }
      });
    }
  </script>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
      <nav>
        <div class="navbar-title">
          <span>Main Navigation</span>
        </div>
        <ul class="main-navigation-menu">
          <li>
            <a href="dashboard.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-house"></i></div>
                <div class="item-inner"><span class="title">Dashboard</span></div>
              </div>
            </a>
          </li>
          <li class="active">
            <a href="book-appointment.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-notes-medical"></i></div>
                <div class="item-inner"><span class="title">Book Appointment</span></div>
              </div>
            </a>
          </li>
          <li>
            <a href="appointment-history.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="item-inner"><span class="title">Appointment History</span></div>
              </div>
            </a>
          </li>
          <li>
            <a href="edit-profile.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-user-circle"></i></div>
                <div class="item-inner"><span class="title">My Profile</span></div>
              </div>
            </a>
          </li>
          <li>
            <a href="search-doctor.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-search"></i></div>
                <div class="item-inner"><span class="title">Search Doctors</span></div>
              </div>
            </a>
          </li>
          <li>
            <a href="logout.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-sign-out-alt"></i></div>
                <div class="item-inner"><span class="title">Logout</span></div>
              </div>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </div>

  <!-- Content -->
  <div class="app-content">
    <div class="container">
      <div class="page-header">
        <h1>Book Appointment</h1>
        <p>Book your consultation with ease</p>
      </div>

      <div class="card">
        <form method="post" name="book">
          <div class="mb-3">
            <label class="form-label">Doctor Specialization</label>
            <select name="Doctorspecialization" class="form-select" onChange="getdoctor(this.value);" required>
              <option value="">Select Specialization</option>
              <?php
              $ret = mysqli_query($con, "SELECT * FROM doctorspecilization");
              while ($row = mysqli_fetch_array($ret)) {
                echo '<option value="' . htmlentities($row['specilization']) . '">' . htmlentities($row['specilization']) . '</option>';
              }
              ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor" class="form-select" id="doctor" onChange="getfee(this.value);" required>
              <option value="">Select Doctor</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Consultancy Fees</label>
            <select name="fees" class="form-select" id="fees" readonly></select>
          </div>

          <div class="mb-3">
            <label class="form-label">Appointment Date</label>
            <input type="date" class="form-control" name="appdate" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Appointment Time</label>
            <input type="time" class="form-control" name="apptime" required>
          </div>

          <button type="submit" name="submit" class="btn btn-primary w-100">Book Appointment</button>
        </form>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
