<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect("localhost", "root", "", "women's_hostel");

if(isset($_POST['save']))
{
    $sid = $_POST['stud_id'];
    $adate = $_POST['att_date'];
    $astatus = $_POST['status'];
    $aremarks = $_POST['remarks'];
    $varify = mysqli_query($con, "SELECT * FROM student WHERE id='$sid'");
    if(mysqli_num_rows($varify) > 0)
    {
        $q = "INSERT INTO attendence (stud_id, att_date, status, remarks) VALUES ('$sid', '$adate', '$astatus', '$aremarks')";
        
        if(mysqli_query($con, $q))
        {
            echo "<h3 style='color:green;'>Attendance marked successfully</h3>";
        }
        else
        {
            echo "<h3 style='color:red;'>failed to mark attendance. Please try again</h3>";
        }
    }
    else
    {
        echo "<h3 style='color:red;'>Error: student id $sid is not found!</h3>";
    }
}
?>

<html>
<head>
    <title>Attendance Entry</title>
</head>
<body>
    <h2>Hostel management - Attendance</h2>
    
    <form method="POST">
        Student Id: <input type="number" name="stud_id" required><br><br>
        
        Attendance Date: <input type="date" name="att_date" required><br><br>
        
        Status: 
        <select name="status" required>
            <option value="">--Select Status--</option>
            <option value="present">Present</option>
            <option value="absent">Absent</option>
            <option value="on_leave">On Leave</option>
        </select><br><br>
        
        Remarks:<br>
        <textarea name="remarks" rows="5" cols="40"></textarea><br><br>
        
        <input type="submit" name="save" value="submit attendance">
    </form>
</body>
</html>