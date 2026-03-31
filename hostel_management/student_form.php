<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con=mysqli_connect("localhost","root","","women's_hostel");
if(isset($_POST['save']))
{
	$n=$_POST['name'];
	$c=$_POST['contact'];
	$a=$_POST['address'];
	$y=$_POST['study_year'];
	$co=$_POST['course'];
	$r=$_POST['room_no'];
	$exist=mysqli_query($con,"SELECT * FROM rooms WHERE room_no='$r'");
	if(mysqli_num_rows($exist)>0)
{
	$room_data=mysqli_fetch_array($exist);

	if($room_data['status']=='available')
	{

	$q="INSERT INTO student(stud_name,contact,address,study_year,course,room_no,status)VALUES('$n','$c','$a','$y','$co','$r','pending')";

if (mysqli_query($con,$q))
 {

	mysqli_query($con,"UPDATE rooms SET occupied_beds=occupied_beds+1 WHERE room_no='$r'");
	mysqli_query($con,"UPDATE rooms SET status='full' WHERE room_no='$r' AND occupied_beds>=no_of_beds");
	echo "<h3 style='color:green;'> Registration success and room $r allocated! </h3>";

}

else
{
	if (mysqli_errno($con)==1062) {
			echo "<h3 style='color:red;'>Error: This contact number is already registered! </h3>";
	}
}
}
else
{
	echo "<h3 style='color:red;'>Sorry! Room $r is full. </h3>";
}
}
else
{
	echo "<h3 style='color:red;'> Error: Room $r does not exist </h3>";
}
}

?>

<html>
<head>
<title>Student Registration </title>

</head>
<body>
<h2>Add student record </h2>
<form method="POST">
Name: <input type="text" name="name" required> <br><br>
Contact: <input type="text" name="contact" pattern="[0-9]{10}" title="please enter exactly 10 digits" required> <br><br>
Address: <input type="text" name="address" required> <br><br>
Study_year: <input type="text" name="study_year" required> <br><br>
Course: <input type="text" name="course" required> <br><br>
Room_no: <input type="text" name="room_no" required> <br><br>
<input type="submit" name="save" value="Save student info">
</form>
</body>
</html>



