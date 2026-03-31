<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "women's_hostel");

$error = "";
if(isset($_POST['btn_login'])) {
    $username = mysqli_real_escape_string($con, strtolower(trim($_POST['user'])));
    $password = $_POST['pass'];

    if($password == "admin") {
        $res = mysqli_query($con, "SELECT id, stud_name FROM student");
        $found = false;
        while($row = mysqli_fetch_assoc($res)) {
            // Replace spaces with underscores and combine with ID
            $clean_name = strtolower(str_replace(' ', '_', $row['stud_name']));
            $check_user = $row['id'] . $clean_name;
            
            if($username == $check_user) {
                $_SESSION['student_id'] = $row['id'];
                $_SESSION['student_name'] = $row['stud_name'];
                header("Location: student_portal.php");
                exit();
            }
        }
        $error = "Invalid Username! Format: [ID][name_with_underscores]";
    } else {
        $error = "Incorrect Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login | Hostel Management</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #1abc9c, #2c3e50); height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 350px; text-align: center; }
        .login-card h2 { color: #2c3e50; margin-bottom: 25px; }
        .input-group { margin-bottom: 15px; text-align: left; }
        .input-group label { display: block; margin-bottom: 5px; color: #7f8c8d; font-size: 14px; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-login { width: 100%; background: #1abc9c; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background: #16a085; }
        .error-msg { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Student Login</h2>
        <?php if($error != "") { echo "<div class='error-msg'>$error</div>"; } ?>
        <form method="POST">
            <div class="input-group">
                <input type="text" name="user" required placeholder="Username">
            </div>
            <div class="input-group">
                <input type="password" name="pass" required placeholder="password">
            </div>
            <button type="submit" name="btn_login" class="btn-login">Login to Portal</button>
        </form>
    </div>
</body>
</html>