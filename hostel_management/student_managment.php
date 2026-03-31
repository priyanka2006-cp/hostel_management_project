<?php
$con = mysqli_connect("localhost", "root", "", "women's_hostel");
if (isset($_GET['leave_id']) && isset($_GET['room_no'])) {
    $sid = $_GET['leave_id'];
    $rno = $_GET['room_no'];
    $u1 = mysqli_query($con, "UPDATE student SET status='leaved' WHERE id='$sid'");
    $u2 = mysqli_query($con, "UPDATE rooms SET occupied_beds = occupied_beds - 1 WHERE room_no = '$rno' ");
    mysqli_query($con, "UPDATE rooms SET status = 'AVAILABLE' WHERE room_no = '$rno' AND occupied_beds < no_of_beds");

    if ($u1 && $u2) {
        echo "<script>alert('Student Marked Leaved & Bed Freed'); window.location.href='admin_portal.php?view=student_records';</script>";
        exit();
    }
}
if (isset($_GET['rejoin_id']) && isset($_GET['room_no'])) {
    $sid = $_GET['rejoin_id'];
    $rno = $_GET['room_no'];
    
    mysqli_query($con, "UPDATE student SET status='staying' WHERE id='$sid'");
    mysqli_query($con, "UPDATE rooms SET occupied_beds = occupied_beds + 1 WHERE room_no = '$rno'");
    
    // Update room to FULL if necessary
    mysqli_query($con, "UPDATE rooms SET status = 'FULL' WHERE room_no = '$rno' AND occupied_beds >= no_of_beds");

    echo "<script>alert('Student Re-joined'); window.location.href='admin_portal.php?view=student_records';</script>";
    exit();
}
?>

<style>
    .leaved-red { background-color: #f8d7da !important; color: #721c24 !important; }
    .btn-leave { background-color: #dc3545; color: white !important; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 11px; font-weight: bold; display: inline-block; }
    table { width: 100%; border-collapse: collapse; background: white; margin-top: 10px; }
    th { background: #2c3e50; color: white; padding: 12px; text-align: left; }
    td { padding: 12px; border-bottom: 1px solid #ddd; }
</style>

<div class="table-section">
    <h2 style="text-align: center;">Registered Student Records</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>STUDENT NAME</th>
                <th>CONTACT</th>
                <th>ADDRESS</th>
                <th>YEAR/COURSE</th>
                <th>STATUS</th>
                <th>ROOM NO</th>
                <th>REG DATE</th>
                <th style="min-width: 120px;">ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($con, "SELECT * FROM student");
            while ($row = mysqli_fetch_assoc($res)) {
                $current_status = (!empty($row['status'])) ? $row['status'] : 'staying';
                $row_class = ($current_status == 'leaved') ? 'leaved-red' : '';

                echo "<tr class='$row_class'>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['stud_name'] . "</td>";
                echo "<td>" . $row['contact'] . "</td>";
                echo "<td>" . $row['address'] . "</td>";
                echo "<td>" .$row['study_year']."/". $row['course'] . "</td>";
                $status_color = ($current_status == 'staying') ? "green" : "red";
                echo "<td style='color:$status_color; font-weight:bold;'>" . strtoupper($current_status) . "</td>";
                
                echo "<td>" . $row['room_no'] . "</td>";
                echo "<td>" . $row['reg_date'] . "</td>";

                echo "<td>";
                if ($current_status == 'staying') {
                    echo "<a href='admin_portal.php?view=student_records&leave_id=".$row['id']."&room_no=".$row['room_no']."' 
                          class='btn-leave' onclick='return confirm(\"Mark student as leaved?\")'>Leave</a>";
                } else {
                    echo "<a href='admin_portal.php?view=student_records&rejoin_id=".$row['id']."&room_no=".$row['room_no']."' 
                          style='background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 11px;'>Re-Join</a>";
                }
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>