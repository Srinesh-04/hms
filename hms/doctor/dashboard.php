<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
} else{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor | Dashboard</title>

    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />

</head>
<body>
    <div id="app">
        <?php include('include/sidebar.php');?>
        <div class="app-content">

            <?php include('include/header.php');?>

            <div class="main-content">
                <div class="wrap-content container" id="container">

                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Doctor | Dashboard</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>User</span></li>
                                <li class="active"><span>Dashboard</span></li>
                            </ol>
                        </div>
                    </section>

                    <!-- Modern Dashboard Cards Start -->
                    <div class="container-fluid container-fullw bg-white">

                    <style>
                        .dash-card {
                            background: #fff;
                            border: 1px solid #e6e6e6;
                            border-radius: 20px;
                            padding: 45px 30px;
                            text-align: center;
                            transition: 0.25s ease-in-out;
                            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
                        }
                        .dash-card:hover {
                            transform: translateY(-6px);
                            box-shadow: 0 10px 22px rgba(0,0,0,0.15);
                        }
                        .dash-icon {
                            font-size: 40px;
                            background: #eef3ff;
                            color: #4c6fff;
                            width: 85px;
                            height: 85px;
                            border-radius: 18px;
                            margin: 0 auto 20px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        .dash-title {
                            font-size: 24px;
                            font-weight: bold;
                            color: #333;
                            margin-bottom: 7px;
                        }
                        .dash-link {
                            font-size: 16px;
                            font-weight: 600;
                            color: #4a63ff;
                        }
                    </style>

                    <div class="row justify-content-center" style="margin-top:25px;">

                        <div class="col-md-4 col-sm-6 mb-4">
                            <a href="edit-profile.php" style="text-decoration:none;">
                                <div class="dash-card">
                                    <div class="dash-icon">
                                        <i class="fa fa-user-md"></i>
                                    </div>
                                    <div class="dash-title">My Profile</div>
                                    <div><span class="dash-link">Update Profile</span></div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4 col-sm-6 mb-4">
                            <a href="appointment-history.php" style="text-decoration:none;">
                                <div class="dash-card">
                                    <div class="dash-icon">
                                        <i class="fa fa-calendar-check-o"></i>
                                    </div>
                                    <div class="dash-title">My Appointments</div>
                                    <div><span class="dash-link">View Appointment History</span></div>
                                </div>
                            </a>
                        </div>

                    </div>

                    </div>
                    <!-- Modern Dashboard Cards End -->

                </div>
            </div>

        </div>

        <?php include('include/footer.php');?>
        <?php include('include/setting.php');?>

    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>

    <script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
    <script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
    <script src="vendor/autosize/autosize.min.js"></script>
    <script src="vendor/selectFx/classie.js"></script>
    <script src="vendor/selectFx/selectFx.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/form-elements.js"></script>
    <script>
        jQuery(document).ready(function() {
            Main.init();
            FormElements.init();
        });
    </script>
	<div class="container-fluid container-fullw bg-white">
    <div class="row">

        <!-- My Profile -->
        <div class="col-sm-4">
            <div class="panel panel-white no-radius text-center" style="padding:25px; border-radius:10px;">
                <div class="panel-body">
                    <span class="fa-stack fa-2x">
                        <i class="fa fa-square fa-stack-2x text-primary"></i>
                        <i class="fa fa-user-md fa-stack-1x fa-inverse"></i>
                    </span>
                    <h2 class="StepTitle" style="margin-top:15px;">My Profile</h2>

                    <p class="links cl-effect-1" style="margin-top:10px;">
                        <a href="edit-profile.php" style="font-size:14px;">
                            Update Profile
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- My Appointments -->
        <div class="col-sm-4">
            <div class="panel panel-white no-radius text-center" style="padding:25px; border-radius:10px;">
                <div class="panel-body">
                    <span class="fa-stack fa-2x">
                        <i class="fa fa-square fa-stack-2x text-primary"></i>
                        <i class="fa fa-calendar fa-stack-1x fa-inverse"></i>
                    </span>
                    <h2 class="StepTitle" style="margin-top:15px;">My Appointments</h2>

                    <p class="links cl-effect-1" style="margin-top:10px;">
                        <a href="appointment-history.php" style="font-size:14px;">
                            View Appointment History
                        </a>
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>


</body>
</html>
<?php } ?>
