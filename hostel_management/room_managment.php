<!DOCTYPE html>
<html>
<head>
    <style>
        .table-section {
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: sans-serif;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: left;
            text-transform: uppercase;
            font-size: 14px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
        }
        tr:hover { background-color: #f1f4f9; }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
        .bg-full { background-color: #e74c3c; } 
        .bg-available { background-color: #2ecc71; } 
    </style>
</head>
<body>

<div class="table-section">
    <h2>Hostel Room Records</h2>
    <table>
        <thead>
            <tr>
                <th>Room No</th>
                <th>Room Type</th>
                <th>Total Beds</th>
                <th>Occupied</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
           
          
$con=mysqli_connect("localhost","root","","women's_hostel");

            $query = "SELECT * FROM rooms";
            $result = mysqli_query($con, $query);

            // 3. Loop through every row
            while($row = mysqli_fetch_assoc($result)) {
                // Logic: Determine status badge color
                $statusClass = ($row['status'] == 'full') ? 'bg-full' : 'bg-available';
                
                echo "<tr>";
                echo "<td>" . $row['room_no'] . "</td>";
                echo "<td>" . $row['room_type'] . "</td>";
                echo "<td>" . $row['no_of_beds'] . "</td>";
                echo "<td>" . $row['occupied_beds'] . "</td>"; // Added Occupied Section
                echo "<td><span class='badge $statusClass'>" . strtoupper($row['status']) . "</span></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>