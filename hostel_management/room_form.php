<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con=mysqli_connect("localhost","root","","women's_hostel");
if(isset($_POST['save']))
{
	$rno=$_POST['room_no'];
	$rtype=$_POST['room_type'];
	$beds=$_POST['no_of_beds'];
	$q="INSERT INTO rooms(room_no,room_type,no_of_beds,occupied_beds,status)VALUES('$rno','$rtype','$beds',0,'available')";
$result=mysqli_query($con,$q);
if($result)
{
	echo "<h3 style='color:green;'>success: room $rno added </h3>";
}
else
{
	if (mysqli_errno($con)==1062)
	 {
	 echo "<h3 style='color:red;'>Error: room $rno already exists. you cannot ass it twice.</h3>";		
	}
	else
	{
		echo "<h3 style='color:red;'>Registration failed </h3>";
	}	
}
}
?>
<html>
<head>
<title> Rooms Entry </title>
</head>
<body>
<h2>Hostel management -add room </h2>
<form method="POST">
Room_no: <input type="text" name="room_no" required> <br><br>
Room_type: <select name="room_type">
	<option value="AC">AC</option>
	<option value="Non-AC">Non-AC</option>
</select> <br><br>
No_of_Beds: <input type="number" name="no_of_beds" required> <br><br>
<input type="submit" name="save" value="Save Room info">
</form>
</body>
</html>