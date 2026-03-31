<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect("localhost", "root", "", "women's_hostel");
$q = "SELECT attendence.*, student.stud_name 
      FROM attendence 
      INNER JOIN student ON attendence.stud_id = student.id 
      ORDER BY attendence.att_date DESC";

$res = mysqli_query($con, $q);
?>

<html>
<head>
    <title>Attendance Records</title>
    <style>
        table { width: 95%; margin: 20px auto; border-collapse: collapse; font-family: sans-serif; }
        th { background-color: #1a2a3a; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .status-present { color: green; font-weight: bold; }
        .status-absent { color: red; font-weight: bold; }
        .status-leave { color: orange; font-weight: bold; }
    </style>
</head>
<body>

<h2 style="text-align: center; color: #1a2a3a;">Student Attendance Records</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Date</th>
            <th>Status</th>
            <th>Remarks</th>
            <th>Log Time</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if(mysqli_num_rows($res) > 0)
        {
            while($row = mysqli_fetch_assoc($res))
            {
                // Applying dynamic color based on status
                $statusClass = "";
                if($row['status'] == 'present') $statusClass = "status-present";
                else if($row['status'] == 'absent') $statusClass = "status-absent";
                else if($row['status'] == 'on_leave') $statusClass = "status-leave";

                echo "<tr>";
                echo "<td>" . $row['stud_id'] . "</td>";
                echo "<td>" . $row['stud_name'] . "</td>";
                echo "<td>" . $row['att_date'] . "</td>";
                echo "<td class='$statusClass'>" . strtoupper($row['status']) . "</td>";
                echo "<td>" . $row['remarks'] . "</td>";
                echo "<td>" . $row['time_recorded'] . "</td>";
                echo "</tr>";
            }
        }
        else
        {
            echo "<tr><td colspan='6' style='text-align:center;'>No attendance records found.</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>