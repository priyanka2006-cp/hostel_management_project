<?php
$con = mysqli_connect("localhost", "root", "", "women's_hostel");
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
if (isset($_GET['verify_sid']) && isset($_GET['set_status'])) {
    $sid = $_GET['verify_sid'];
    $new_status = $_GET['set_status'];
    mysqli_query($con, "UPDATE documents SET status='$new_status' WHERE stud_id='$sid'");
    mysqli_query($con, "UPDATE student SET status='$new_status' WHERE id='$sid'");
    header("Location: admin_portal.php?view=dashboard");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Warden Control Panel | Women's Hostel</title>
    <style>

        body {
    display: flex;
    margin: 0;
    overflow-x: hidden; 
}

.sidebar {
    width: 280px;
    height: 100vh;
    position: fixed; 
    left: 0;
    top: 0;
    z-index: 1000;
}

.main-content {
    margin-left: 280px; 
    padding: 40px;
    width: calc(100% - 280px); 
    min-height: 100vh;
}

.stats-grid { 
    display: grid; 
    grid-template-columns: repeat(3, 1fr); 
    gap: 20px; 
    margin-top: 30px; 
}

@media (max-width: 1000px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); } 
}

.form-container {
    background: white;
    padding: 30px;
    border-radius: 8px;
    max-width: 600px; 
    margin: 0 auto; 
}
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: #f4f7f6; min-height: 100vh; }
        .sidebar { width: 280px; background: #2c3e50; color: white; position: fixed; height: 100%; overflow-y: auto; }
        .sidebar h2 { padding: 25px; text-align: center; border-bottom: 1px solid #34495e; color: #3498db; }
       
        .menu-item { border-bottom: 1px solid #34495e; }
        .dropdown-btn {
            width: 100%; padding: 15px 25px; text-align: left; background: none;
            color: #ecf0f1; border: none; outline: none; cursor: pointer; font-size: 16px;
            transition: 0.3s; display: flex; justify-content: space-between;
        }
        .dropdown-btn:hover { background: #34495e; }
        .dropdown-container { display: none; background-color: #1a252f; padding-left: 20px; }
        .dropdown-container a {
            padding: 12px 25px; text-decoration: none; display: block;
            color: #bdc3c7; font-size: 14px; transition: 0.3s;
        }
        .dropdown-container a:hover { color: #3498db; }

        .main-content { margin-left: 280px; padding: 40px; width: 100%; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }

        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px; }
        .stat-box { padding: 20px; background: #fff; border-radius: 10px; border-left: 5px solid #3498db; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .logout-btn { background: #e74c3c; color: white; text-align: center; padding: 15px; margin-top: 50px; display: block; text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>HOSTEL ADMIN</h2>
    
    <a href="?view=dashboard" style="display:block; padding:15px 25px; color:white; text-decoration:none;">🏠 Dashboard Home</a>

     <div class="menu-item">
        <button class="dropdown-btn">🛏️ Room Allocation <span>▾</span></button>
        <div class="dropdown-container">
            <a href="?view=room_form">✚ Add New Room</a>
            <a href="?view=room_records">📄 Room Status</a>
        </div>
    </div>

    <div class="menu-item">
        <button class="dropdown-btn">🎓 Student Management <span>▾</span></button>
        <div class="dropdown-container">
            <a href="?view=student_form">✚ Add Student</a>
            <a href="?view=student_records">📄 View All Students</a>
        </div>
    </div>

    <div class="menu-item">
        <button class="dropdown-btn">📂 Documents <span>▾</span></button>
        <div class="dropdown-container">
            <a href="?view=doc_upload">✚ Upload New Docs</a>
            <a href="?view=doc_records">📄 Verification Table</a>
        </div>
    </div>

   

    <div class="menu-item">
        <button class="dropdown-btn">🍽️ Mess Management <span>▾</span></button>
        <div class="dropdown-container">
            <a href="?view=mess_form">✚ Add Mess Record</a>
            <a href="?view=mess_records">📄 Mess Logs</a>
        </div>
    </div>

    <div class="menu-item">
        <button class="dropdown-btn">💳 Payment Portal <span>▾</span></button>
        <div class="dropdown-container">
            <a href="?view=payment_form">✚ Record Payment</a>
            <a href="?view=payment_records">📄 History</a>
        </div>
    </div>

        <div class="menu-item">
        <button class="dropdown-btn"> Attendence Portal <span>▾</span></button>
        <div class="dropdown-container">
            <a href="?view=attendence_form">✚ Record Attendens</a>
            <a href="?view=attendence_records">📄 History</a>
        </div>
    </div>

            <div class="menu-item">
        <button class="dropdown-btn"> Visitors Portal <span>▾</span></button>
        <div class="dropdown-container">
            <a href="?view=visitor_form">✚ Record Visitors</a>
            <a href="?view=visitors_records">📄 History</a>
        </div>
    </div>



    <div class="menu-item">
        <a href="?view=complaint_records" style="display:block; padding:15px 25px; color:white; text-decoration:none;">⚠️ Student Complaints</a>
    </div>

    

    <a href="logout.php" class="logout-btn">🚪 Secure Logout</a>
</div>

<div class="main-content">
    <div class="card">
        <?php 
        switch($view) {
            case 'student_form': include('student_form.php'); break;
            case 'student_records': include('student_managment.php'); break;
            
            case 'room_form': include('room_form.php'); break;
            case 'room_records': include('room_managment.php'); break;
            
            case 'mess_form': include('mess_form.php'); break;
            case 'mess_records': include('mess_managment.php'); break;

            case 'payment_form': include('payment_form.php'); break;
            case 'payment_records': include('payment_managment.php'); break;

             case 'attendence_form': include('attendence_form.php'); break;
            case 'attendence_records': include('attendence_managment.php'); break;

             case 'visitor_form': include('visitor_form.php'); break;
            case 'visitors_records': include('visitors_managment.php'); break;
            
            case 'complaint_records': include('complait_mangment.php'); break;
            
            case 'doc_upload': include('document_form.php'); break;
            case 'doc_records': include('doc_managment.php'); break;
            
            default: 
                echo "<h1>Welcome back, Admin</h1>";
                echo "<p>Here is a quick look at your hostel status.</p>";
                ?>
               <div class="stats-grid">
    <div class="stat-box">
        <h3>Students</h3>
        <p>staying: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT * FROM student WHERE status!='leaved'")); ?></p>
          <p>leaved: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT * FROM student WHERE status='leaved'")); ?></p>
    </div>
    <div class="stat-box">
        <h3>Rooms</h3>
        <p>Total: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT room_no FROM rooms")); ?></p>
    </div>
    <div class="stat-box">
        <h3>Complaints</h3>
        <p>Pending: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT complaint_id FROM complaints WHERE status='pending'")); ?></p>
    </div>

    <div class="stat-box" style="border-left-color: #f39c12;">
        <h3>Mess Logs</h3>
        <p>Entries: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT receipt_no FROM mess")); ?></p>
    </div>

    <div class="stat-box" style="border-left-color: #2ecc71;">
        <h3>Payments</h3>
        <p>Processed: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT pay_id FROM hostel_payments WHERE status='active'")); ?></p>
    </div>

    <div class="stat-box" style="border-left-color: #9b59b6;">
        <h3>Verification</h3>
        <p>verified Docs: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT * FROM documents WHERE status='approved'")); ?></p>
    </div>
</div>
                <?php
                break;
        }
        ?>
    </div>
</div>

<script>
  
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var container = this.nextElementSibling;
            if (container.style.display === "block") {
                container.style.display = "none";
            } else {
                container.style.display = "block";
            }
        });
    }
</script>

</body>
</html>