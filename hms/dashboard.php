<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User | Dashboard</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

  <style>
    /* ---------- GLOBAL ---------- */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6fc;
      display: flex;
      min-height: 100vh;
      margin: 0;
    }

    /* ---------- SIDEBAR ---------- */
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

    .sub-menu {
      display: none;
      background: #273445;
      padding-left: 20px;
    }

    .has-submenu:hover .sub-menu {
      display: block;
    }

    .sub-menu li a {
      font-size: 14px;
      padding: 8px 20px;
      color: #b0bec5;
    }

    .sub-menu li a:hover {
      background: #34495e;
      color: #fff;
    }

    .submenu-icon {
      float: right;
      margin-top: 4px;
    }

    /* ---------- MAIN CONTENT ---------- */
    .app-content {
      margin-left: 240px;
      width: calc(100% - 240px);
      padding: 20px 30px;
    }

    .page-header {
      background: linear-gradient(135deg, #224abe, #4e73df);
      color: #fff;
      padding: 25px 20px;
      border-radius: 10px;
      text-align: center;
      margin-bottom: 30px;
    }

    .page-header h1 {
      font-weight: 600;
      font-size: 1.8rem;
      margin: 0;
    }

    .page-header p {
      font-size: 0.95rem;
      margin-top: 5px;
      opacity: 0.9;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      background: #fff;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .card i {
      font-size: 2.5rem;
      color: #4e73df;
      margin-bottom: 10px;
    }

    .card-title {
      font-size: 1.25rem;
      font-weight: 600;
      color: #224abe;
      margin-bottom: 10px;
    }

    .card a {
      text-decoration: none;
      color: #4e73df;
      font-weight: 500;
    }

    .card a:hover {
      color: #224abe;
    }

    .footer {
      text-align: center;
      color: #777;
      font-size: 13px;
      margin-top: 40px;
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
          <li class="active">
            <a href="dashboard.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-house"></i></div>
                <div class="item-inner"><span class="title">Dashboard</span></div>
              </div>
            </a>
          </li>
          <li>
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

  <!-- Main Content -->
  <div class="app-content">
    <div class="container my-4">
      <div class="page-header">
        <h1>User Dashboard</h1>
        <p class="mb-0">Welcome to your account panel</p>
      </div>

      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-user-circle"></i>
            <h5 class="card-title">My Profile</h5>
            <p><a href="edit-profile.php">Update Profile</a></p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-calendar-check"></i>
            <h5 class="card-title">My Appointments</h5>
            <p><a href="appointment-history.php">View Appointment History</a></p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-notes-medical"></i>
            <h5 class="card-title">Book My Appointment</h5>
            <p><a href="book-appointment.php">Book Appointment</a></p>
          </div>
        </div>
      </div>

      <div class="footer">
        &copy; <script>document.write(new Date().getFullYear());</script> HMS | All Rights Reserved
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
