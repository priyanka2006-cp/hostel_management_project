<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "women's_hostel");

$error = "";
if(isset($_POST['btn_admin_login'])) {
    $username = mysqli_real_escape_string($con, $_POST['user']);
    $password = mysqli_real_escape_string($con, $_POST['pass']);
    if($username == "admin" && $password == "admin123") {
        $_SESSION['admin_user'] = $username;
        header("Location: admin_portal.php");
        exit();
    } else {
        $error = "Access Denied: Invalid Admin Credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | Hostel Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #1a2a3a; /* Matching your sidebar color */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .admin-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            width: 380px;
            text-align: center;
        }
        .admin-card i.fa-user-shield {
            font-size: 50px;
            color: #3498db;
            margin-bottom: 20px;
        }
        .admin-card h2 {
            margin: 0 0 10px 0;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .admin-card p {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 30px;
        }
        .input-box {
            position: relative;
            margin-bottom: 20px;
        }
        .input-box i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: #95a5a6;
        }
        .input-box input {
            width: 100%;
            padding: 12px 12px 12px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }
        .input-box input:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
        }
        .login-btn {
            width: 100%;
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        .login-btn:hover {
            background: #2980b9;
        }
        .error-alert {
            background: #fee;
            color: #c0392b;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border: 1px solid #facaca;
        }
    </style>
</head>
<body>

    <div class="admin-card">
        <i class="fa fa-user-shield"></i>
        <h2>Admin Access</h2>
        <p>Hostel Management System</p>

        <?php if($error != ""): ?>
            <div class="error-alert"><i class="fa fa-exclamation-triangle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-box">
                <i class="fa fa-user"></i>
                <input type="text" name="user" placeholder="Admin Username" required>
            </div>
            <div class="input-box">
                <i class="fa fa-lock"></i>
                <input type="password" name="pass" placeholder="Password" required>
            </div>
            <button type="submit" name="btn_admin_login" class="login-btn">Login to Dashboard</button>
        </form>
    </div>

</body>
</html>