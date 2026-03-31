<?php
$con = mysqli_connect("localhost", "root", "", "women's_hostel");
if (isset($_GET['approve_doc_id'])) {
    $did = $_GET['approve_doc_id'];
    $query = "UPDATE documents SET status='approved' WHERE doc_id='$did'";   
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Document Approved'); window.location.href='admin_portal.php?view=doc_records';</script>";
        exit();
    }
}
?>

<style>
    .doc-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-family: sans-serif; }
    .doc-table thead tr { background-color: #2c3e50; color: white; text-align: left; }
    .doc-table th, .doc-table td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: center; }
    .doc-table tbody tr:hover { background-color: #f5f5f5; }
    .btn-approve { background-color: #27ae60; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; }
    .status-pending { color: #e67e22; font-weight: bold; }
    .status-approved { color: #27ae60; font-weight: bold; }
</style>

<h2 style="text-align: center; margin-top: 20px;">Document Verification</h2>

<table class="doc-table">
    <thead>
        <tr>
            <th>DOC ID</th>
            <th>STUDENT ID</th>
            <th>AADHAR CARD</th>
            <th>PHOTO</th>
            <th>PARENT SIGN</th>
            <th>STATUS</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $res = mysqli_query($con, "SELECT * FROM documents");
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<td>" . $row['doc_id'] . "</td>";
            echo "<td>" . $row['stud_id'] . "</td>";
            $columns = ['aadhar_card', 'photo', 'parent_sign'];
            foreach ($columns as $col) {
                $filename = str_replace("uploads/", "", $row[$col]);
                $path = "uploads/" . $filename;
                echo "<td>";
                if (!empty($filename) && file_exists($path)) {
                    echo "<img src='$path' width='50' height='50' onclick='window.open(this.src)' style='cursor:pointer; border: 1px solid #ddd;'>";
                } else {
                    echo "<span style='color:red;'>Missing</span>";
                }
                echo "</td>";
            }
            $statusClass = ($row['status'] == 'approved') ? 'status-approved' : 'status-pending';
            echo "<td><span class='$statusClass'>" . strtoupper($row['status']) . "</span></td>";
            echo "<td>";
            if ($row['status'] == 'pending') {
                echo "<a href='admin_portal.php?view=doc_records&approve_doc_id=" . $row['doc_id'] . "' class='btn-approve'>Approve</a>";
            } else {
                echo "<span style='color: #7f8c8d;'>Verified</span>";
            }
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>