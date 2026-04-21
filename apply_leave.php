<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

if(isset($_POST['apply'])){
    $emp = $_SESSION['user_id'];
    $from = $_POST['from_date'];
    $to = $_POST['to_date'];
    $reason = $_POST['reason'];

    mysqli_query($conn,"INSERT INTO leaves(employee_id,from_date,to_date,reason)
    VALUES('$emp','$from','$to','$reason')");

    echo "<script>alert('Leave Applied Successfully');</script>";
}
?>

<h2 class="section">Apply Leave</h2>

<form method="post" class="card" style="max-width:400px;">
<input type="date" name="from_date" required>
<input type="date" name="to_date" required>
<textarea name="reason" placeholder="Reason"></textarea>
<button name="apply">Apply Leave</button>
</form>

<?php include("footer.php"); ?>