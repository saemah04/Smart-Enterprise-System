<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include("header.php");
include("sidebar.php");

$result = mysqli_query($conn,"
    SELECT activity_log.*, users.name 
    FROM activity_log
    JOIN users ON activity_log.user_id = users.id
    ORDER BY activity_log.id DESC
");
?>
<!-- 
<div class="main"> -->

<h2 class="section">Activity Logs</h2>

<div class="card">

<table>
<tr>
    <th>User</th>
    <th>Action</th>
    <th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['action']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

<?php include("footer.php"); ?>