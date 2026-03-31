<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .logout-box { background: white; padding: 50px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; }
        .icon { font-size: 50px; margin-bottom: 20px; display: block; }
        h2 { color: #2c3e50; }
        p { color: #7f8c8d; margin-bottom: 30px; }
        .login-link { text-decoration: none; background: #3498db; color: white; padding: 12px 30px; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="logout-box">
        <span class="icon">🔒</span>
        <h2>student Logged Out</h2>
        <p>Your session has ended securely. Student data is protected.</p>
        <a href="student_login.php" class="login-link">Login to Dashboard</a>
    </div>
</body>
</html>