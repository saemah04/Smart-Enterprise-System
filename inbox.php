<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user_id'];

/* ================= DELETE MESSAGE ================= */
if(isset($_GET['delete'])){
    $msg_id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM messages 
                        WHERE id=$msg_id AND receiver_id=$user");

    echo "<script>alert('Message Deleted Successfully'); 
          window.location='inbox.php';</script>";
}

/* ================= FETCH MESSAGES ================= */
$result=mysqli_query($conn,"
SELECT m.*, u.name 
FROM messages m
JOIN users u ON m.sender_id=u.id
WHERE receiver_id=$user
ORDER BY created_at DESC
");
?>

<h2 class="section">Inbox</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<div class="card">

<strong><?php echo $row['name']; ?></strong>

<p><?php echo $row['message']; ?></p>

<small><?php echo $row['created_at']; ?></small>

<br><br>

<a href="inbox.php?delete=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure you want to delete this message?');"
   style="color:red; text-decoration:none; font-size:14px;">
   Delete
</a>

</div>
<?php } ?>

<?php include("footer.php"); ?>