<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con=mysqli_connect("localhost","root","","women's_hostel");
if(isset($_POST['save']))
{
	$sid=$_POST['sid'];
	$mid=$_POST['mid'];
	$time=$_POST['timing'];

	$fees=($time=='full_day')?2000:500;

	$c=mysqli_query($con,"SELECT * FROM mess WHERE stud_id='$sid' AND status='active'");

	if($c && mysqli_num_rows($c)>0)
	{
		echo "<h3 style='color:red;'>Error: This student  already has an active mess plan. </h3> ";
	}
	else
	{
		$cs=mysqli_query($con,"SELECT * FROM student WHERE id='$sid'");
		if($cs && mysqli_num_rows($cs)>0)
		{
			$q="INSERT INTO mess (mess_id,stud_id,timings,fees,status)VALUES('$mid','$sid','$time','$fees','active')";
			if(mysqli_query($con,$q))
			{
				echo "<h3 style='color:green;'>Registration success! Hall: $mid, fee:$fees </h3>";
			}
			else
			{
				echo "Error:".mysqli_error($con);
			}
		}
		else
		{
			echo "<h3 style='color:red;'>Error: Student ID not found in system.</h3>";
		}
	}
}
?>
<html>
<head>
	<title>
	Hostel and Mess payments </title>
	
</head>
<body>
	<form method="POST">

		Student Id:
		<input type="number" name="sid" required><br><br>
	
		Select Mess:
		<select name="mid" required>
			<option  value="1">Mess Hall 1</option>
			<option value="2">Mess HAll 2</option>
		</select><br><br>
		 Meal Timings:
		<select name="timing" required>
			<option value="Morning">Morning(500/mo)</option>
			<option value="Afternoon">Afternoon(500/mo)</option>
			<option value="Evening">Evening(500/mo)</option>
			<option value="full_day">Full day(2000/mo)</option>
		</select><br><br>
		

		<input type="submit" name="save" value="save mess records">
		
	</form>
</body>
</html>