<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

$users = mysqli_query($conn,"SELECT * FROM users WHERE id != ".$_SESSION['user_id']);

if(isset($_POST['send'])){
    $sender   = $_SESSION['user_id'];
    $receiver = $_POST['receiver'];
    $msg      = $_POST['message'];

    mysqli_query($conn,"INSERT INTO messages(sender_id,receiver_id,message,status,created_at)
    VALUES('$sender','$receiver','$msg','unread',NOW())");

    echo "<script>alert('Message Sent');</script>";
}
?>

<h2 class="section">Send Message</h2>

<form method="post" class="card" style="max-width:400px;">
<select name="receiver">
<?php while($u=mysqli_fetch_assoc($users)){ ?>
<option value="<?php echo $u['id']; ?>">
<?php echo $u['name']; ?>
</option>
<?php } ?>
</select>

<textarea name="message" placeholder="Type message"></textarea>
<button name="send">Send</button>
</form>

<?php include("footer.php"); ?>