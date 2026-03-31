<?php
$con=mysqli_connect("localhost","root","","women's_hostel");
if(isset($_POST['submit_docs'])) {
    $sid = $_POST['stud_id'];
    $folder = "uploads/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }
    $aadhar_path = $folder . time() . "aadhar" . $_FILES['aadhar_card']['name'];
    $photo_path = $folder . time() . "photo" . $_FILES['photo']['name'];
    $sign_path = $folder . time() . "sign" . $_FILES['parent_sign']['name'];
    if (move_uploaded_file($_FILES['aadhar_card']['tmp_name'], $aadhar_path) &&
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path) &&
        move_uploaded_file($_FILES['parent_sign']['tmp_name'], $sign_path)) {
        $query = "INSERT INTO documents (stud_id, aadhar_card, photo, parent_sign, status) 
                  VALUES ('$sid', '$aadhar_path', '$photo_path', '$sign_path', 'pending')";

        if(mysqli_query($con, $query)) {
            echo "<h3 style='color:green;'>Documents successfully uploaded for Student ID: $sid</h3>";
        } else {
            echo "Database Error: " . mysqli_error($con);
        }
    } else {
        echo "Error: Could not upload files to the server.";
    }
}
?>
<html>
<head><title>Document Upload</title>
</head>
<body>
    <h2>Student Document Submission</h2>
    <form  method="POST" enctype="multipart/form-data">
        <label>Student ID:</label><br>
        <input type="number" name="stud_id" required><br><br>

        <label>Aadhar Card (PDF or Image):</label><br>
        <input type="file" name="aadhar_card" required><br><br>

        <label>Student Photo:</label><br>
        <input type="file" name="photo" required><br><br>

        <label>Parent Signature:</label><br>
        <input type="file" name="parent_sign" required><br><br>

        <input type="submit" name="submit_docs" value="Upload All Documents">
    </form>
</body>
</html>