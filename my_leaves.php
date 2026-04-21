<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM leaves WHERE employee_id=$user_id ORDER BY id DESC");
?>

<h2 class="section">My Leave Requests</h2>

<table>
<tr>
<th>From</th>
<th>To</th>
<th>Reason</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['from_date']; ?></td>
<td><?php echo $row['to_date']; ?></td>
<td><?php echo $row['reason']; ?></td>
<td>
<?php 
if($row['status']=='Approved'){
    echo "<span style='color:green;font-weight:bold;'>Approved</span>";
}
elseif($row['status']=='Rejected'){
    echo "<span style='color:red;font-weight:bold;'>Rejected</span>";
}
else{
    echo "<span style='color:orange;font-weight:bold;'>Pending</span>";
}
?>
</td>
</tr>
<?php } ?>

</table>

<?php include("footer.php"); ?>