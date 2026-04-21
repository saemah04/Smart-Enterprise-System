<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
include("header.php");
include("sidebar.php");
$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM tasks WHERE id='$id'");
$task = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $title = $_POST['task_title'];
    $priority = $_POST['priority'];

    mysqli_query($conn,"UPDATE tasks SET task_title='$title', priority='$priority' WHERE id='$id'");

    $user = $_SESSION['user_id'];
    $log = "Edited task '$title'";
    mysqli_query($conn,"INSERT INTO activity_log (user_id, action) VALUES ('$user','$log')");

    header("Location: dashboard.php");
}
?>

<!-- <div class="main"> -->
    <div class="edit-card">
        <h2>Edit Task</h2>
        <form method="POST">

            <input type="text" name="task_title"
                   value="<?php echo $task['task_title']; ?>" required>

            <select name="priority">
                <option value="High" <?php if($task['priority']=="High") echo "selected"; ?>>High</option>
                <option value="Medium" <?php if($task['priority']=="Medium") echo "selected"; ?>>Medium</option>
                <option value="Low" <?php if($task['priority']=="Low") echo "selected"; ?>>Low</option>
            </select>

            <button name="update">Update Task</button>

        </form>
    </div>
</div>

<?php include("footer.php"); ?>