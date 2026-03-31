<?php
$con = mysqli_connect("localhost", "root", "", "women's_hostel");

if(isset($_GET['id']) && isset($_GET['room'])) {
    $sid = $_GET['id'];
    $rno = $_GET['room'];
    $q1 = "UPDATE student SET status='leaved' WHERE id='$sid'";
    $q2 = "UPDATE rooms SET occupied_beds = occupied_beds- 1, status = 'AVAILABLE' 
           WHERE room_no = '$rno' AND occupied_beds > 0";

    if(mysqli_query($con, $q1) && mysqli_query($con, $q2)) {
        
        echo "<script>alert('Student marked as leaved. Room updated!'); window.location.href='admin_portal.php?view=student_records';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

