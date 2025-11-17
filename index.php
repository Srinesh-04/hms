<?php
include_once('hms/include/config.php');
if(isset($_POST['submit'])) {
    $name=$_POST['fullname'];
    $email=$_POST['emailid'];
    $mobileno=$_POST['mobileno'];
    $dscrption=$_POST['description'];
    mysqli_query($con,"insert into tblcontactus(fullname,email,contactno,message) value('$name','$email','$mobileno','$dscrption')");
    echo "<script>alert('Your information has been successfully submitted');</script>";
    echo "<script>window.location.href ='index.php'</script>";
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hospital Management System</title>

<!-- ✅ Modern Google Font + Bootstrap 5 -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f9fafb;
  color: #333;
}
.navbar {
  background: linear-gradient(90deg, #007BFF, #00C6FF);
}
.navbar-brand {
  font-weight: 700;
  font-size: 1.8rem;
  color: #fff !important;
}
.nav-link {
  color: #fff !important;
  font-weight: 500;
  margin-right: 15px;
}
.hero {
  background: url('assets/images/slider/slider_3.jpg') center/cover no-repeat;
  height: 80vh;
  display: flex;
  align-items: center;
  color: white;
  text-align: center;
  position: relative;
}
.hero::before {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
}
.hero h1 {
  position: relative;
  z-index: 2;
  font-size: 3rem;
}
.section-title {
  text-align: center;
  margin: 60px 0 30px;
}
.card-feature {
  border: none;
  border-radius: 15px;
  transition: all 0.3s;
  background: white;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.card-feature:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.card-feature i {
  font-size: 2.5rem;
  color: #007BFF;
}
.contact-form {
  background: white;
  border-radius: 10px;
  padding: 30px;
  box-shadow: 0 2px 15px rgba(0,0,0,0.05);
}
footer {
  background: #0b2239;
  color: white;
  padding: 40px 0;
}
footer a {
  color: #00C6FF;
  text-decoration: none;
}
.copy {
  background: #08172b;
  text-align: center;
  color: #aaa;
  padding: 10px;
  font-size: 0.9rem;
}
.hero {
  background: url('assets/images/slider/slider_3.jpg') center/cover no-repeat;
  height: 80vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color: white;
  text-align: center;
  position: relative;
}

.hero::before {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  z-index: 1;
}

/* 🔹 Bring text and button above the overlay */
.hero h1,
.hero p,
.hero a {
  position: relative;
  z-index: 2;
}
.about-card {
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
  line-height: 1.8;
  color: #333;
  font-size: 1.05rem;
  max-width: 900px;
}

.about-text p {
  margin-bottom: 1rem;
}

.section-title h2 {
  font-family: 'Poppins', sans-serif;
  letter-spacing: 1px;
}

.section-title p {
  font-size: 1rem;
  color: #6c757d;
}

</style>
</head>

<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">HMS</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#about_us">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact_us">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="#logins">Logins</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Hero Section -->
<section class="hero" id="home">
  <div class="container">
    <h1>Hospital Management System</h1>
    <p class="lead">Quality care for everyone, anytime.</p>
    <a href="hms/user-login.php" class="btn btn-primary btn-lg mt-3">Book an Appointment</a>
  </div>
</section>

<!-- ✅ Logins Section -->
<section id="logins" class="container text-center py-5">
  <div class="section-title"><h2>Logins</h2></div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card-feature p-4">
        <i class="fas fa-user-injured mb-3"></i>
        <h5>Patient Login</h5>
        <a href="hms/user-login.php" target="_blank" class="btn btn-outline-primary mt-2">Click Here</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-feature p-4">
        <i class="fas fa-user-md mb-3"></i>
        <h5>Doctor Login</h5>
        <a href="hms/doctor" target="_blank" class="btn btn-outline-primary mt-2">Click Here</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-feature p-4">
        <i class="fas fa-user-shield mb-3"></i>
        <h5>Admin Login</h5>
        <a href="hms/admin" target="_blank" class="btn btn-outline-primary mt-2">Click Here</a>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Key Features -->
<section id="services" class="container py-5">
  <div class="section-title">
    <h2>Our Key Features</h2>
    <p>We provide world-class healthcare with modern technology.</p>
  </div>
  <div class="row g-4 text-center">
    <div class="col-md-4"><div class="card-feature p-4"><i class="fas fa-heartbeat"></i><h5 class="mt-3">Cardiology</h5></div></div>
    <div class="col-md-4"><div class="card-feature p-4"><i class="fas fa-bone"></i><h5 class="mt-3">Orthopaedics</h5></div></div>
    <div class="col-md-4"><div class="card-feature p-4"><i class="fas fa-brain"></i><h5 class="mt-3">Neurology</h5></div></div>
  </div>
</section>

<!-- ✅ About Us -->
<section id="about_us" class="py-5 bg-light">
  <div class="container">
    <div class="section-title mb-5">
      <h2 class="fw-bold text-primary text-uppercase">About Us</h2>
      <p class="text-muted">Get to know who we are and what we do</p>
    </div>

    <div class="about-card p-4 p-md-5 mx-auto">
      <?php
        $ret = mysqli_query($con,"SELECT * FROM tblpage WHERE PageType='aboutus'");
        while ($row = mysqli_fetch_array($ret)) {
          echo '<div class="about-text">'.$row['PageDescription'].'</div>';
        }
      ?>
    </div>
  </div>
</section>

<!-- ✅ Gallery -->
<section id="gallery" class="py-5">
  <div class="container">
    <div class="section-title"><h2>Gallery</h2></div>
    <div class="row g-3">
      <div class="col-md-4"><img src="assets/images/gallery/gallery_01.jpg" class="img-fluid rounded shadow-sm"></div>
      <div class="col-md-4"><img src="assets/images/gallery/gallery_02.jpg" class="img-fluid rounded shadow-sm"></div>
      <div class="col-md-4"><img src="assets/images/gallery/gallery_03.jpg" class="img-fluid rounded shadow-sm"></div>
    </div>
  </div>
</section>

<!-- ✅ Contact Us -->
<section id="contact_us" class="py-5 bg-light">
  <div class="container">
    <div class="section-title"><h2>Contact Us</h2></div>
    <div class="contact-form mx-auto" style="max-width:700px;">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="emailid" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Mobile Number</label>
          <input type="text" name="mobileno" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea name="description" rows="4" class="form-control" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">Send Message</button>
      </form>
    </div>
  </div>
</section>

<!-- ✅ Footer -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h5>Useful Links</h5>
        <ul class="list-unstyled">
          <li><a href="#about_us">About Us</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#logins">Logins</a></li>
          <li><a href="#gallery">Gallery</a></li>
          <li><a href="#contact_us">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-6">
        <h5>Contact Info</h5>
        <?php
        $ret=mysqli_query($con,"select * from tblpage where PageType='contactus'");
        while ($row=mysqli_fetch_array($ret)) {
            echo "<p>{$row['PageDescription']}<br>
                  Phone: {$row['MobileNumber']}<br>
                  Email: <a href='mailto:{$row['Email']}'>{$row['Email']}</a><br>
                  Timing: {$row['OpenningTime']}</p>";
        }
        ?>
      </div>
    </div>
  </div>
</footer>
<div class="copy">© 2025 Hospital Management System</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
