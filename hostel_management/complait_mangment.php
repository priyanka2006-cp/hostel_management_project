<!DOCTYPE html>
<html>
<head>
    <style>
      
        .table-section {
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            font-family: 'Segoe UI', sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #333;
            font-size: 14px;
        }
        tr:hover { background-color: #f1f4f9; }

        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            color: white;
            font-size: 11px;
            font-weight: bold;
        }
        .bg-pending { background-color: #e67e22; } 
        .bg-resolved { background-color: #2ecc71; } 
    </style>
</head>
<body>

<?php
$con = mysqli_connect("localhost", "root", "", "women's_hostel");
if (isset($_GET['action']) && $_GET['action'] == 'solve') {
    $cid = $_GET['id'];
    mysqli_query($con, "UPDATE complaints SET status='solved' WHERE complaint_id='$cid'");
    echo "<script>alert('Complaint marked as solved!'); window.location.href='admin_portal.php?view=complaint_records';</script>";
}
?>

<div class="table-section">
    <h2>Active Student Complaints</h2>
    <table>
        <thead>
            <tr>
                <th>Complaint ID</th>
                <th>Student ID</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Date Filed</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM complaints ORDER BY date_filled DESC";
            $result = mysqli_query($con, $query);
            while($row = mysqli_fetch_assoc($result)) {
                $statusClass = ($row['status'] == 'solved') ? 'bg-resolved' : 'bg-pending';
                echo "<tr>";
                echo "<td>".$row['complaint_id']."</td>";
                echo "<td>".$row['stud_id']."</td>";
                echo "<td>".$row['subject']."</td>";
                echo "<td>".$row['description']."</td>";
                echo "<td>".$row['date_filled']."</td>";
                echo "<td><span class='badge $statusClass'>".strtoupper($row['status'])."</span></td>";
                echo "<td>";
                if($row['status'] == 'pending') {
                    echo "<a href='admin_portal.php?view=complaint_records&action=solve&id=".$row['complaint_id']."' 
                          style='background:#2ecc71; color:white; padding:5px 8px; text-decoration:none; border-radius:3px; font-size:12px;'>Mark Solved</a>";
                } else {
                    echo "<span style='color:grey;'>No Action</span>";
                }
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>