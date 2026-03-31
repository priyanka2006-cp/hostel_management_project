<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect("localhost", "root", "", "women's_hostel");
if(isset($_GET['update_id'])) {
    $vid = $_GET['update_id'];
    $update_q = "UPDATE visitors SET status='left', out_time=NOW() WHERE v_id='$vid'";    
    if(mysqli_query($con, $update_q)) {
        header("Location:admin_portal.php?view=visitors_records"); 
    }
}
$q = "SELECT visitors.*, student.stud_name 
      FROM visitors 
      INNER JOIN student ON visitors.stud_id = student.id 
      ORDER BY visitors.in_time ASC";
$res = mysqli_query($con, $q);
?>

<html>
<head>
    <title>Visitor Logs</title>
    <style>
        table { width: 98%; margin: 20px auto; border-collapse: collapse; font-family: sans-serif; }
        th { background-color: #1a2a3a; color: white; padding: 10px; }
        td { padding: 8px; border: 1px solid #ccc; text-align: center; }
        .btn-left { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; }
        .status-inside { color: green; font-weight: bold; }
        .status-left { color: #7f8c8d; }
    </style>
</head>
<body>

<h2 style="text-align: center;">Hostel Visitor Records</h2>

<table>
    <tr>
        <th>V-ID</th>
        <th>Student Name</th>
        <th>Visitor Name</th>
        <th>Relation</th>
        <th>Contact</th>
        <th>In Time</th>
        <th>Out Time</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php
    while($row = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        echo "<td>" . $row['v_id'] . "</td>";
        echo "<td>" . $row['stud_name'] . "</td>";
        echo "<td>" . $row['v_name'] . "</td>";
        echo "<td>" . $row['relation'] . "</td>";
        echo "<td>" . $row['v_contact'] . "</td>";
        echo "<td>" . $row['in_time'] . "</td>";
        echo "<td>" . ($row['out_time'] ? $row['out_time'] : "---") . "</td>";
        
        // Color coding for status
        $s_class = ($row['status'] == 'inside') ? 'status-inside' : 'status-left';
        echo "<td class='$s_class'>" . strtoupper($row['status']) . "</td>";
        echo "<td>";
        if($row['status'] == 'inside') {
            echo "<a href='visitors_managment.php?update_id=" . $row['v_id'] . "' class='btn-left' onclick='return confirm(\"Mark as Left?\")'> Left</a>";
        } else {
            echo " ";
        }
        echo "</td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>