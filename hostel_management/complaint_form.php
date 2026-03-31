<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con=mysqli_connect("localhost","root","","women's_hostel");
if(isset($_POST['save']))
 {
	$sid=$_POST['stud_id'];
	$sub=$_POST['subject'];
	$desc=$_POST['description'];

	$varify=mysqli_query($con,"SELECT * FROM student WHERE id='$sid'");
	if(mysqli_num_rows($varify)>0) 
	{
		$q="INSERT INTO complaints(stud_id,subject,description,status)VALUES('$sid','$sub','$desc','pending')";
		if(mysqli_query($con,$q))
		{
			echo "<h3 style='color:green;'> Complaint submitted successfully</h3>";
			
		}
		else
		{
			echo "<h3 style='color:red;'>failed to register complaint. Please try again</h3>";
		}
		
	}
	else
	{
		echo "<h3 style='color:red;'> Error: student id $sid is not found! </h3>";
	}
}
?>

<html>
<head>
<title>Complaint Entry </title>

</head>
<body>
<h2>Hostel management -Complaint </h2>
<form method="POST">
	Student Id: <input type="number" name="stud_id" required><br><br>
	Subject:<input type="text" name="subject" placeholder="e.g.,Fan is not working" required><br><br>
	Description: <br>
	<textarea name="description" rows="5" cols="40" required></textarea><br><br>
	<input type="submit" name="save" value="submit complaint">
	
</form>
</body>
</html>