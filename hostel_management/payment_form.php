<?php
$con = mysqli_connect("localhost", "root", "", "women's_hostel");
$message = ""; 

if (isset($_POST['btn_pay'])) {
    $pay_id = $_POST['pay_id'];
    $stud_id = $_POST['stud_id'];
    $pay_method = $_POST['pay_method'];
    $payment_for = $_POST['payment_for'];
    $check_stud = mysqli_query($con, "SELECT id FROM student WHERE id = '$stud_id'");
    
    if (mysqli_num_rows($check_stud) == 0) {
        $message = "<b style='color:red;'>FAILED: Student ID $stud_id does not exist!</b>";
    } else {
        $hostel_fees = 7000;
    $mess_fees = 0;
    $mess_data = mysqli_query($con, "SELECT timings FROM mess WHERE stud_id = '$stud_id' LIMIT 1");
    if ($row = mysqli_fetch_assoc($mess_data)) {
        $timing = $row['timings'];
    
    if ($timing == 'full_day') {
       $mess_fees=2000;
   }
   else
   {
    $mess_fees=500;
   }
    } 
    if($payment_for=="Hostel")
    {
        $total=$hostel_fees;
    }
    elseif ($payment_for=="mess") {
        $total=$mess_fees;
    }
    else
    {
        $total=$hostel_fees+$mess_fees;
    }
        $status = 'active';
        $q = "INSERT INTO hostel_payments (pay_id, stud_id, amount, payment_for, pay_method, status) 
           VALUES ('$pay_id', '$stud_id', '$total', '$payment_for', '$pay_method', '$status')";
     if (mysqli_query($con, $q)) {
         $message= "<b style='color:green;'>SUCCESS: Payment recorded for ID: $pay_id. Total Amount: $total. Status: $status</b>";
     } else {
         $message= "<b style='color:red;'>FAILED: Error saving payment. (Maybe ID $pay_id already exists?)</b>";
        }
    }
}
?>
<div id="status_message"><?php echo $message; ?></div>
<html>
<head><title>Payment Portal</title>

</head>
<body>
<h2>Hostel Payment Portal</h2>
<form method="POST">
<p>
            Student ID: 
            <input type="number" name="stud_id" required>
        </p>
        <br>
<p>
            Payment Method:
            <select name="pay_method" id="pay_method" onchange="updateUI()">
                <option value="Offline">Offline (Cash/Manual)</option>
                <option value="Online">Online (Transaction ID)</option>
            </select>
        </p>
        <br>
<p id="id_container">
            <b id="label_text">Receipt Number:</b><br>
            <input type="text" name="pay_id" required>
        </p>
        <br>
        <p>
            Payment For:
            <select name="payment_for">
                <option value="Hostel">Only Hostel</option>
                <option value="Mess">Only Mess</option>
                <option value="Both">Both (Hostel + Mess)</option>
            </select>
        </p><br>
        <button type="submit" name="btn_pay">Submit Payment</button>
    </form>
    <script>
    function updateUI() {
        var method = document.getElementById('pay_method').value;
        var label = document.getElementById('label_text');
        // Logic: Change label based on method
        if(method === "Online") {
            label.innerHTML = "Transaction ID:";
        } else {
            label.innerHTML = "Receipt Number:";
        }
    }
    </script>
</body>
</html>
