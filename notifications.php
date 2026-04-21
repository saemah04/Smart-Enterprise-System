<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

$user_id = $_SESSION['user_id'];

// Mark all as read
mysqli_query($conn,"UPDATE notifications SET is_read=1 WHERE user_id=$user_id");

$result = mysqli_query($conn,"SELECT * FROM notifications 
WHERE user_id=$user_id ORDER BY created_at DESC");
?>

<!-- <div class="main"> -->
<h2>My Notifications</h2>

<table>
<tr>
    <th>Message</th>
    <th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>
</div>

<?php include("footer.php"); ?>