<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect("localhost", "root", "", "women's_hostel");

if(isset($_POST['save_visitor']))
{
    $sid = $_POST['stud_id'];
    $vname = $_POST['v_name'];
    $rel = $_POST['relation'];
    $contact = $_POST['v_contact'];
    $status = $_POST['status'];
    $verify = mysqli_query($con, "SELECT * FROM student WHERE id='$sid'");
    if(mysqli_num_rows($verify) > 0)
    {
        $q = "INSERT INTO visitors (stud_id, v_name, relation, v_contact, status) 
              VALUES ('$sid', '$vname', '$rel', '$contact', '$status')";
        
        if(mysqli_query($con, $q))
        {
            echo "<h3 style='color:green;'>Visitor record added successfully</h3>";
        }
        else
        {
            echo "<h3 style='color:red;'>Failed to add visitor. Please try again</h3>";
        }
    }
    else
    {
        echo "<h3 style='color:red;'>Error: Student ID $sid not found!</h3>";
    }
}
?>

<html>
<head>
    <title>Visitor Entry</title>
</head>
<body>
    <h2>Hostel Management - Visitor Entry</h2>
    
    <form method="POST">
        Student ID (Host): <input type="text" name="stud_id" required><br><br>
        
        Visitor Name: <input type="text" name="v_name" required><br><br>
        
        Relation: <input type="text" name="relation" required><br><br>
        
        Contact No: <input type="text" name="v_contact" pattern="[0-9]{10}" title="please enter exactly 10 digits" required><br><br>
        
        Status: 
        <select name="status" required>
            <option value="inside">Inside</option>
            <option value="left">Left</option>
        </select><br><br>
        
        <input type="submit" name="save_visitor" value="Add Visitor Record">
    </form>
</body>
</html>