<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ================= FETCH DATA ================= */
$projects = mysqli_query($conn, "SELECT * FROM projects");
$employees = mysqli_query($conn, "SELECT * FROM users WHERE role='employee'");

if(isset($_POST['assign'])){

    $title     = $_POST['task_title'];
    $project   = intval($_POST['project_id']);
    $employee  = intval($_POST['employee_id']);
    $priority  = $_POST['priority'];

    $fileName = NULL;

    /* ================= FILE UPLOAD ================= */
    if(isset($_FILES['attachment']) && $_FILES['attachment']['name'] != ""){

        $uploadDir = "uploads/";

        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time()."_".basename($_FILES["attachment"]["name"]);
        move_uploaded_file($_FILES["attachment"]["tmp_name"], $uploadDir.$fileName);
    }

    /* ================= INSERT TASK ================= */
    $stmt = $conn->prepare("INSERT INTO tasks 
        (task_title, project_id, employee_id, status, priority, attachment) 
        VALUES (?, ?, ?, 'Pending', ?, ?)");
    $stmt->bind_param("siiss", $title, $project, $employee, $priority, $fileName);
    $stmt->execute();
    $stmt->close();

    /* ================= NOTIFICATION ================= */
    $message = "New task assigned: " . $title;
    $stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt2->bind_param("is", $employee, $message);
    $stmt2->execute();
    $stmt2->close();

    /* ================= ACTIVITY LOG ================= */
    $admin_id = $_SESSION['user_id'];
    $log = "Assigned task: " . $title;
    $stmt3 = $conn->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
    $stmt3->bind_param("is", $admin_id, $log);
    $stmt3->execute();
    $stmt3->close();

    echo "<script>alert('Task Assigned Successfully');</script>";
}
?>

<h2 class="section">Assign Task</h2>

<form method="POST" enctype="multipart/form-data" class="card" style="max-width:600px;">
    <label>Task Title</label>
    <input type="text" name="task_title" required>

    <label>Select Project</label>
    <select name="project_id" required>
        <option value="">Select Project</option>
        <?php while($p=mysqli_fetch_assoc($projects)){ ?>
            <option value="<?php echo $p['id']; ?>">
                <?php echo $p['title']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Select Employee</label>
    <select name="employee_id" required>
        <option value="">Select Employee</option>
        <?php while($e=mysqli_fetch_assoc($employees)){ ?>
            <option value="<?php echo $e['id']; ?>">
                <?php echo $e['name']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Priority</label>
    <select name="priority">
        <option value="High">High</option>
        <option value="Medium">Medium</option>
        <option value="Low">Low</option>
    </select>

    <label>Attach File (Optional)</label>
    <input type="file" name="attachment">

    <br>
    <button type="submit" name="assign">Assign Task</button>
</form>

<?php include("footer.php"); ?>