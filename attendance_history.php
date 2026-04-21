<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

$user = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM attendance 
WHERE user_id=$user ORDER BY id DESC");
?>

<h2 class="section">Attendance History</h2>

<div class="card">
<table>
<tr>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Work Hours</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo date("Y-m-d", strtotime($row['check_in'])); ?></td>
<td><?php echo $row['check_in']; ?></td>
<td><?php echo $row['check_out']; ?></td>
<td><?php echo $row['work_hours']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php include("footer.php"); ?>