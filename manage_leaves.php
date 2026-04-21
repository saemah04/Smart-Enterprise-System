<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

if(isset($_GET['approve'])){
    $id=$_GET['approve'];
    mysqli_query($conn,"UPDATE leaves SET status='Approved' WHERE id=$id");
}

if(isset($_GET['reject'])){
    $id=$_GET['reject'];
    mysqli_query($conn,"UPDATE leaves SET status='Rejected' WHERE id=$id");
}

$result=mysqli_query($conn,"SELECT * FROM leaves");
?>

<h2 class="section">Manage Leaves</h2>

<table>
<tr>
<th>Employee ID</th>
<th>From</th>
<th>To</th>
<th>Reason</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['employee_id']; ?></td>
<td><?php echo $row['from_date']; ?></td>
<td><?php echo $row['to_date']; ?></td>
<td><?php echo $row['reason']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a href="?approve=<?php echo $row['id']; ?>">Approve</a> |
<a href="?reject=<?php echo $row['id']; ?>">Reject</a>
</td>
</tr>
<?php } ?>
</table>

<?php include("footer.php"); ?>