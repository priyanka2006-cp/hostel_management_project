<!DOCTYPE html>
<html>
<head>
    <style>
      
        .table-section {
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: left;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
        }
        tr:hover { background-color: #f8f9fa; }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            color: white;
            font-size: 11px;
            font-weight: bold;
        }
        .bg-active { background-color: #2ecc71; }
        .bg-inactive { background-color: #95a5a6; }
    </style>
</head>
<body>

<div class="table-section">
    <h2>Hostel Mess Records</h2>
    <table>
        <thead>
            <tr>
                <th>Receipt No</th>
                <th>Mess ID</th>
                <th>Student ID</th>
                <th>Timings</th>
                <th>Fees</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
           
            $con = mysqli_connect("localhost", "root", "", "women's_hostel");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $query = "SELECT * FROM mess ORDER BY receipt_no ASC";
            $result = mysqli_query($con, $query);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $statusClass = ($row['status'] == 'active') ? 'bg-active' : 'bg-inactive';
                    
                    echo "<tr>";
                    echo "<td>" . $row['receipt_no'] . "</td>";
                    echo "<td>" . $row['mess_id'] . "</td>";
                    echo "<td>" . $row['stud_id'] . "</td>";
                    echo "<td>" . $row['timings'] . "</td>";
                    echo "<td>₹" . $row['fees'] . "</td>";
                    echo "<td><span class='badge $statusClass'>" . strtoupper($row['status']) . "</span></td>";
                    echo "</tr>";
                }
            } else {
                
                echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color: #7f8c8d;'>
                      No mess records found. Add a student to the mess to see records here.</td></tr>";
            }
            mysqli_close($con);
            ?>
        </tbody>
    </table>
</div>

</body>
</html>