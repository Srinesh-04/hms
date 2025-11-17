<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();

if (isset($_GET['cancel'])) {
  mysqli_query($con, "UPDATE appointment SET userStatus='0' WHERE id = '" . $_GET['id'] . "'");
  $_SESSION['msg'] = "Your appointment canceled!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User | Appointment History</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6fc;
      display: flex;
      min-height: 100vh;
      margin: 0;
    }

    /* Sidebar */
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

    .footer {
      text-align: center;
      color: #777;
      font-size: 13px;
      margin-top: 40px;
    }

    table {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    thead {
      background: #224abe;
      color: white;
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
  <div class="sidebar">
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
          <li>
            <a href="book-appointment.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-notes-medical"></i></div>
                <div class="item-inner"><span class="title">Book Appointment</span></div>
              </div>
            </a>
          </li>
          <li class="active">
            <a href="appointment-history.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="item-inner"><span class="title">Appointment History</span></div>
              </div>
            </a>
          </li>
          <li>
            <a href="medical-history.php">
              <div class="item-content">
                <div class="item-media"><i class="fa-solid fa-file-medical"></i></div>
                <div class="item-inner"><span class="title">Medical History</span></div>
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
        <h1>Appointment History</h1>
        <p class="mb-0">Review all your past and current appointments</p>
      </div>

      <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); $_SESSION['msg']=""; ?></p>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Doctor Name</th>
              <th>Specialization</th>
              <th>Consultancy Fee</th>
              <th>Appointment Date/Time</th>
              <th>Booking Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = mysqli_query($con, "SELECT doctors.doctorName AS docname, appointment.*  
              FROM appointment 
              JOIN doctors ON doctors.id = appointment.doctorId 
              WHERE appointment.userId='" . $_SESSION['id'] . "'");
            $cnt = 1;
            while ($row = mysqli_fetch_array($sql)) {
            ?>
              <tr>
                <td><?php echo $cnt; ?>.</td>
                <td><?php echo htmlentities($row['docname']); ?></td>
                <td><?php echo htmlentities($row['doctorSpecialization']); ?></td>
                <td><?php echo htmlentities($row['consultancyFees']); ?></td>
                <td><?php echo htmlentities($row['appointmentDate']); ?> / <?php echo htmlentities($row['appointmentTime']); ?></td>
                <td><?php echo htmlentities($row['postingDate']); ?></td>
                <td>
                  <?php
                    if(($row['userStatus']==1) && ($row['doctorStatus']==1)) echo "<span class='badge bg-success'>Active</span>";
                    else if(($row['userStatus']==0) && ($row['doctorStatus']==1)) echo "<span class='badge bg-warning text-dark'>Canceled by You</span>";
                    else if(($row['userStatus']==1) && ($row['doctorStatus']==0)) echo "<span class='badge bg-danger'>Canceled by Doctor</span>";
                  ?>
                </td>
                <td>
                  <?php if(($row['userStatus']==1) && ($row['doctorStatus']==1)) { ?>
                    <a href="appointment-history.php?id=<?php echo $row['id'] ?>&cancel=update"
                       onClick="return confirm('Are you sure you want to cancel this appointment?')" 
                       class="btn btn-sm btn-primary">
                       Cancel
                    </a>
                  <?php } else { echo "<span class='text-muted'>Canceled</span>"; } ?>
                </td>
              </tr>
            <?php $cnt++; } ?>
          </tbody>
        </table>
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
