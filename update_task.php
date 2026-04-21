<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

// ===================== DEBUG SESSION =====================
// If session not set, still allow viewing all tasks for 5 employees
if(!isset($_SESSION['user_id'])){
    echo "<p style='color:red;'>Session not set! Showing tasks for all employees.</p>";
    $show_all = true;
} else {
    $show_all = false;
    $user = intval($_SESSION['user_id']);
}

// ===================== FETCH TASKS =====================
if($show_all){
    // Fetch tasks for first 5 employees (adjust IDs as needed)
    $stmt = $conn->prepare("SELECT t.*, u.name as employee_name FROM tasks t 
                            JOIN users u ON t.employee_id = u.id
                            WHERE t.employee_id IN (1,2,3,4,5) ORDER BY t.employee_id");
} else {
    $stmt = $conn->prepare("SELECT t.*, u.name as employee_name FROM tasks t 
                            JOIN users u ON t.employee_id = u.id
                            WHERE t.employee_id = ?");
    $stmt->bind_param("i", $user);
}

$stmt->execute();
$tasks = $stmt->get_result();

// ===================== UPDATE TASK =====================
if(isset($_POST['update'])){
    $task_id = intval($_POST['task_id']);
    $status  = $_POST['status'];

    // If session exists, restrict update to logged-in user
    if($show_all){
        // Allow updating any of the 5 employees for testing
        $stmt2 = $conn->prepare("UPDATE tasks SET status=? WHERE id=?");
        $stmt2->bind_param("si", $status, $task_id);
    } else {
        $stmt2 = $conn->prepare("UPDATE tasks SET status=? WHERE id=? AND employee_id=?");
        $stmt2->bind_param("sii", $status, $task_id, $user);
    }

    $stmt2->execute();
    $stmt2->close();

    echo "<p style='color:green;'>Task Updated Successfully!</p>";
}
?>

<h2>Update Tasks for Employees</h2>

<?php if($tasks->num_rows > 0){ ?>

<form method="POST">
    <label>Select Task</label>
    <select name="task_id" required>
        <option value="">-- Select Task --</option>
        <?php while($row = $tasks->fetch_assoc()){ ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo htmlspecialchars($row['task_title']); ?> 
                <!-- (<?php echo $row['status']; ?>) - 
                <?php echo htmlspecialchars($row['employee_name']); ?> -->
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Update Status</label>
    <select name="status" required>
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
    </select>

    <br><br>
    <button type="submit" name="update">Update</button>
</form>

<?php } else { ?>

<p style="color:red;">No tasks found for these employees.</p>

<?php } ?>

<?php include("footer.php"); ?>