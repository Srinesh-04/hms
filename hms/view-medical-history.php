<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('include/config.php');
include('include/checklogin.php');
check_login();

$vid = $_GET['viewid'] ?? 0;

if (isset($_POST['submit'])) {
    $bp = $_POST['bp'];
    $bs = $_POST['bs'];
    $weight = $_POST['weight'];
    $temp = $_POST['temp'];
    $pres = $_POST['pres'];

    $query = mysqli_query($con, "INSERT INTO tblmedicalhistory (PatientID, BloodPressure, BloodSugar, Weight, Temperature, MedicalPres)
    VALUES ('$vid', '$bp', '$bs', '$weight', '$temp', '$pres')");

    if ($query) {
        echo "<script>alert('Medical history added successfully!');window.location='view-medical-history.php?viewid=$vid';</script>";
        exit;
    } else {
        echo "<script>alert('Something went wrong.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Medical History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f9fbfc; }
        .container { max-width: 1000px; margin-top: 40px; }
        .card { border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-header { font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4 text-center">Patient Medical History</h2>

    <!-- ✅ PATIENT DETAILS -->
    <?php
    $ret = mysqli_query($con, "SELECT * FROM tblpatient WHERE ID='$vid'");
    if ($row = mysqli_fetch_array($ret)) {
    ?>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Patient Details</div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-6"><b>Name:</b> <?= htmlspecialchars($row['PatientName']) ?></div>
                <div class="col-md-6"><b>Email:</b> <?= htmlspecialchars($row['PatientEmail']) ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><b>Mobile:</b> <?= htmlspecialchars($row['PatientContno']) ?></div>
                <div class="col-md-6"><b>Address:</b> <?= htmlspecialchars($row['PatientAdd']) ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><b>Gender:</b> <?= htmlspecialchars($row['PatientGender']) ?></div>
                <div class="col-md-6"><b>Age:</b> <?= htmlspecialchars($row['PatientAge']) ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><b>Medical History:</b> <?= htmlspecialchars($row['PatientMedhis']) ?></div>
                <div class="col-md-6"><b>Registered:</b> <?= htmlspecialchars($row['CreationDate']) ?></div>
            </div>
        </div>
    </div>
    <?php } else { ?>
        <div class="alert alert-danger">Invalid patient ID or not found.</div>
    <?php } ?>

    <!-- ✅ ADD NEW RECORD -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">Add New Record</div>
        <div class="card-body">
            <form method="post">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>Blood Pressure</label>
                        <input type="text" name="bp" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Blood Sugar</label>
                        <input type="text" name="bs" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Weight</label>
                        <input type="text" name="weight" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Temperature</label>
                        <input type="text" name="temp" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Medical Prescription</label>
                    <textarea name="pres" class="form-control" required></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-success">Add Record</button>
            </form>
        </div>
    </div>

    <!-- ✅ DISPLAY HISTORY -->
    <div class="card">
        <div class="card-header bg-dark text-white">Previous Medical Records</div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>BP</th>
                        <th>Weight</th>
                        <th>Blood Sugar</th>
                        <th>Temperature</th>
                        <th>Prescription</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ret = mysqli_query($con, "SELECT * FROM tblmedicalhistory WHERE PatientID='$vid'");
                    $cnt = 1;
                    while ($row = mysqli_fetch_array($ret)) {
                        echo "<tr>
                            <td>{$cnt}</td>
                            <td>{$row['BloodPressure']}</td>
                            <td>{$row['Weight']}</td>
                            <td>{$row['BloodSugar']}</td>
                            <td>{$row['Temperature']}</td>
                            <td>{$row['MedicalPres']}</td>
                            <td>{$row['CreationDate']}</td>
                        </tr>";
                        $cnt++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
