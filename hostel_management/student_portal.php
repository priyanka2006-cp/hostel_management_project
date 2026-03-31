<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "women's_hostel");

if(!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$sid = $_SESSION['student_id'];
$sname = $_SESSION['student_name'];
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Portal | Hostel Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: #f4f7f6; }
        .sidebar { width: 260px; background: #1a2a3a; height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 25px; background: #1a2a3a; border-bottom: 1px solid #2c3e50; }
        .sidebar-header h2 { color: #3498db; margin: 0; font-size: 20px; text-transform: uppercase; }
        
        .nav-item { padding: 15px 25px; display: block; color: #bdc3c7; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-item:hover, .active { background: #2c3e50; color: white; border-left: 4px solid #3498db; }
        .nav-item i { margin-right: 10px; width: 20px; }
        .dropdown-btn { width: 100%; background: none; border: none; text-align: left; cursor: pointer; outline: none; }
        .dropdown-container { display: none; background-color: #111d27; padding-left: 20px; }
        .dropdown-container a { font-size: 14px; padding: 10px 25px; }

        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        .welcome-card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th { background: #1a2a3a; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        
        .logout-btn { background: #e74c3c; padding: 15px; text-align: center; position: absolute; bottom: 0; width: 100%; color: white; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><h2>STUDENT PORTAL</h2></div>
    
    <a href="student_portal.php?view=dashboard" class="nav-item <?php if($view=='dashboard') echo 'active'; ?>"><i class="fa fa-home"></i> Dashboard</a>
    <a href="student_portal.php?view=documents" class="nav-item"><i class="fa fa-file"></i> Profile</a>
    <a href="student_portal.php?view=mess" class="nav-item"><i class="fa fa-utensils"></i> Mess Records</a>
    <a href="student_portal.php?view=payments" class="nav-item"><i class="fa fa-receipt"></i> Payment Portal</a>
        <a href="student_portal.php?view=attendence" class="nav-item"><i class="fa fa-receipt"></i> Attendence</a>
           
    <button class="nav-item dropdown-btn" onclick="toggleDrop()"><i class="fa fa-exclamation-circle"></i> Complaints <i class="fa fa-caret-down" style="float:right"></i></button>
    <div id="compDrop" class="dropdown-container">
        <a href="student_portal.php?view=comp_form" class="nav-item">New Complaint</a>
        <a href="student_portal.php?view=comp_status" class="nav-item">Track History</a>
    </div>

    <a href="std_logout.php" class="logout-btn"><i class="fa fa-sign-out-alt"></i> SECURE LOGOUT</a>
</div>

<div class="main-content">
    <?php
    switch($view) {
        case 'dashboard':
           
            $res = mysqli_query($con, "SELECT * FROM student WHERE id='$sid'");
            $row = mysqli_fetch_assoc($res);
            ?>
            <div class="welcome-card">
                <h1>Welcome, <?php echo $row['stud_name']; ?></h1>
                <p><b>Student ID:</b> <?php echo $row['id']; ?></p>
                <p><b>Contact:</b> <?php echo $row['contact']; ?></p>
                <p><b>Room Assigned:</b> <?php echo $row['room_no']; ?></p>
            </div>
            <?php break;

          case 'documents':
    $student_query = mysqli_query($con, "SELECT * FROM student WHERE id='$sid'");
    $s = mysqli_fetch_assoc($student_query);

    if ($s) {
        ?>
        <div style="max-width: 600px; margin: 20px auto; background: #fff; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12); overflow: hidden; font-family: 'Segoe UI', sans-serif;">
            
            <div style="background: #1a2a3a; padding: 40px 20px; text-align: center; color: white;">
                <h2 style="margin: 0; font-size: 24px;"><?php echo $s['stud_name']; ?></h2>
                <p style="margin: 10px 0 0; opacity: 0.8; font-size: 14px;">Official Student Profile</p>
            </div>

            <div style="padding: 30px;">
                
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #7f8c8d; font-weight: 600;">STUDENT ID</span>
                    <span style="color: #2c3e50; font-weight: bold;"><?php echo $s['id']; ?></span>
                </div>

                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #7f8c8d; font-weight: 600;">CONTACT NO</span>
                    <span style="color: #2c3e50; font-weight: bold;"><?php echo $s['contact']; ?></span>
                </div>

                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #7f8c8d; font-weight: 600;">ADDRESS</span>
                    <span style="color: #2c3e50; text-align: right; width: 60%;"><?php echo $s['address']; ?></span>
                </div>

                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #7f8c8d; font-weight: 600;">COURSE / YEAR</span>
                    <span style="color: #2c3e50; font-weight: bold;">
                        <?php echo $s['course']; ?> (<?php echo $s['study_year']; ?>)
                    </span>
                </div>

                <div style="display: flex; justify-content: space-between; padding: 12px 0;">
                    <span style="color: #7f8c8d; font-weight: 600;">REGISTRATION DATE</span>
                    <span style="color: #2c3e50; font-weight: bold;">
                        <?php echo date('d M, Y', strtotime($s['reg_date'])); ?>
                    </span>
                </div>

            </div>

            <div style="background: #f8f9fa; padding: 15px; text-align: center;">
                <span style="color: #27ae60; font-size: 13px; font-weight: bold;">
                    ✓ DATA VERIFIED BY HOSTEL ADMINISTRATION
                </span>
            </div>
        </div>
        <?php
    } else {
        echo "<div style='padding:40px; text-align:center; color:red;'>No profile data found for this ID.</div>";
    }
break;
        case 'mess':

            echo "<h3>Your Mess Records</h3><table><tr><th>Timing</th><th>Fees</th><th>Status</th></tr>";
            $m_query = mysqli_query($con, "SELECT * FROM mess WHERE stud_id='$sid'");
            if(mysqli_num_rows($m_query) > 0) {
                while($m = mysqli_fetch_assoc($m_query)) {
                    echo "<tr><td>".$m['timings']."</td><td>".$m['fees']."</td><td>".strtoupper($m['status'])."</td></tr>";
                }
            } else { echo "<tr><td colspan='3'>No mess records found.</td></tr>"; }
            echo "</table>";
            break;

        case 'payments':
            echo "<h3>Your Payment History</h3><table><tr><th>Date</th><th>Amount</th><th>For</th><th>Status</th></tr>";
            $p_query = mysqli_query($con, "SELECT * FROM hostel_payments WHERE stud_id='$sid'");
            while($p = mysqli_fetch_assoc($p_query)) {
                echo "<tr><td>".$p['pay_date']."</td><td>".$p['amount']."</td><td>".$p['payment_for']."</td><td>".$p['status']."</td></tr>";
            }
            echo "</table>";
            break;

               case 'attendence':
            echo "<h3>Your attendence History</h3><table><tr><th>Date</th><th>Status</th></tr>";
            $p_query = mysqli_query($con, "SELECT * FROM attendence WHERE stud_id='$sid'");
            while($p = mysqli_fetch_assoc($p_query)) {
                echo "<tr><td>".$p['att_date']."</td><td>".$p['status']."</td></tr>";
            }
            echo "</table>";
            break;



            
     case 'comp_form': include('complaint_form.php'); break;
           
            
        case 'comp_status':
            echo "<h3>Track Your Complaints</h3><table><tr><th>Subject</th><th>Status</th><th>Date</th></tr>";
            $c_query = mysqli_query($con, "SELECT * FROM complaints WHERE stud_id='$sid'");
            while($c = mysqli_fetch_assoc($c_query)) {
                echo "<tr><td>".$c['subject']."</td><td>".strtoupper($c['status'])."</td><td>".$c['date_filled']."</td></tr>";
            }
            echo "</table>";
            break;
    }
    ?>

</div>

<script>
    function toggleDrop() {
        var x = document.getElementById("compDrop");
        if (x.style.display === "block") { x.style.display = "none"; } 
        else { x.style.display = "block"; }
    }
</script>

</body>
</html>