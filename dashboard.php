<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

/* ================= DELETE FEATURE ================= */
if(isset($_GET['delete_task']) && ($role=='admin' || $role=='manager')){
    $task_id = intval($_GET['delete_task']);
    mysqli_query($conn,"DELETE FROM tasks WHERE id=$task_id");
    header("Location: dashboard.php");
    exit();
}

if(isset($_GET['delete_project']) && ($role=='admin' || $role=='manager')){
    $project_id = intval($_GET['delete_project']);
    mysqli_query($conn,"DELETE FROM tasks WHERE project_id=$project_id");
    mysqli_query($conn,"DELETE FROM projects WHERE id=$project_id");
    header("Location: dashboard.php");
    exit();
}

include("header.php");
include("sidebar.php");
?>

<!-- <div class="main"> -->

<?php
/* ================= ADMIN & MANAGER DASHBOARD ================= */
if($role == 'admin' || $role == 'manager'){

$total_projects = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM projects"));
$total_tasks = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks"));
$completed_tasks = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE status='Completed'"));
$total_employees = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='employee'"));

$projects = mysqli_query($conn,"SELECT * FROM projects");

$recent_tasks = mysqli_query($conn,"
    SELECT tasks.id, tasks.task_title, tasks.status, tasks.priority, users.name 
    FROM tasks 
    JOIN users ON tasks.employee_id = users.id 
    ORDER BY tasks.id DESC
");
?>

<h2 class="section">Admin Dashboard</h2>

<div class="summary section">
    <div class="summary-card"><h3><?php echo $total_projects; ?></h3><p>Total Projects</p></div>
    <div class="summary-card"><h3><?php echo $total_tasks; ?></h3><p>Total Tasks</p></div>
    <div class="summary-card"><h3><?php echo $completed_tasks; ?></h3><p>Completed Tasks</p></div>
    <div class="summary-card"><h3><?php echo $total_employees; ?></h3><p>Total Employees</p></div>
</div>

<div class="section">
    <h3>Project Progress</h3>

    <?php while($p=mysqli_fetch_assoc($projects)){

    $total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE project_id=".$p['id']));
    $completed = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE project_id=".$p['id']." AND status='Completed'"));
    $percent = ($total>0)? round(($completed/$total)*100):0;

    $today = date("Y-m-d");
    $deadline_date = new DateTime($p['end_date']);
    $current_date = new DateTime($today);
    $interval = $current_date->diff($deadline_date);
    $remaining_days = $interval->format('%r%a');

    $bar_color = ($percent==100) ? "green" : (($remaining_days<0) ? "red" : "#007bff");
    ?>

    <div class="card">
        <h4><?php echo $p['title']; ?></h4>
        <p><strong>Deadline:</strong> <?php echo $p['end_date']; ?></p>
        <div class="progress">
            <div class="progress-bar" style="width:<?php echo $percent;?>%; background:<?php echo $bar_color;?>">
                <?php echo $percent;?>%
            </div>
        </div>

        <?php if($remaining_days < 0 && $percent < 100){ ?>
            <p style="color:red;font-weight:bold;">⚠ Overdue by <?php echo abs($remaining_days); ?> days</p>
        <?php } ?>

        <a href="?delete_project=<?php echo $p['id']; ?>" 
           onclick="return confirm('Delete this project?')" 
           style="color:red;">Delete</a>
    </div>

    <?php } ?>
</div>

<div class="section">
    <h3>Recent Tasks</h3>

    <table>
    <tr>
        <th>Task</th>
        <th>Employee</th>
        <th>Status</th>
        <th>Priority</th>
        <th>Action</th>
    </tr>

    <?php while($t=mysqli_fetch_assoc($recent_tasks)){ ?>
    <tr>
        <td><?php echo $t['task_title']; ?></td>
        <td><?php echo $t['name']; ?></td>
        <td><?php echo $t['status']; ?></td>
        <td><?php echo $t['priority']; ?></td>
        <td>
            <a href="?delete_task=<?php echo $t['id']; ?>" 
               onclick="return confirm('Delete this task?')" 
               style="color:red;">Delete</a>
        </td>
    </tr>
    <?php } ?>
    </table>
</div>

<div class="section">
    <h3>Employee Performance</h3>
    <div class="card" style="padding:20px;">
        <div style="height:350px; width:100%;">
            <canvas id="barChart"></canvas>
        </div>
    </div>

    <?php
    $performance = mysqli_query($conn,"
        SELECT users.name, COUNT(tasks.id) as completed
        FROM users
        LEFT JOIN tasks ON users.id = tasks.employee_id AND tasks.status='Completed'
        WHERE users.role='employee'
        GROUP BY users.id
    ");

    $names = [];
    $counts = [];

    while($row = mysqli_fetch_assoc($performance)){
        $names[] = $row['name'];
        $counts[] = $row['completed'];
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {

        const ctx = document.getElementById('barChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($names); ?>,
                datasets: [{
                    label: 'Completed Tasks',
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: '#1e3c72',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

    });
    </script>
</div>

<?php } ?>

<?php
/* ================= EMPLOYEE DASHBOARD ================= */
if($role == 'employee'){

$my_total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE employee_id=$user_id"));
$my_completed = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE employee_id=$user_id AND status='Completed'"));
$my_pending = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE employee_id=$user_id AND status!='Completed'"));
?>

<h2 class="section">Employee Dashboard</h2>

<div class="summary section">
    <div class="summary-card"><h3><?php echo $my_total; ?></h3><p>My Total Tasks</p></div>
    <div class="summary-card"><h3><?php echo $my_completed; ?></h3><p>My Completed Tasks</p></div>
    <div class="summary-card"><h3><?php echo $my_pending; ?></h3><p>My Pending Tasks</p></div>
</div>

<div class="section">
    <h3>My Tasks</h3>

    <table>
    <tr>
        <th>Task</th>
        <th>Status</th>
        <th>Priority</th>
        <th>Attachment</th>
    </tr>

    <?php
    $my_tasks = mysqli_query($conn,"SELECT * FROM tasks WHERE employee_id=$user_id");

    while($task=mysqli_fetch_assoc($my_tasks)){
    ?>
    <tr>
        <td><?php echo $task['task_title']; ?></td>
        <td><?php echo $task['status']; ?></td>
        <td><?php echo $task['priority']; ?></td>

        <td>
            <?php if(!empty($task['attachment'])){ ?>
                <a href="uploads/<?php echo $task['attachment']; ?>" target="_blank">
                    Download
                </a>
            <?php } else { ?>
                No File
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
    </table>
</div>

<div class="section">
    <h3>My Project Progress</h3>

    <?php
    $emp_projects = mysqli_query($conn,"
    SELECT DISTINCT projects.id, projects.title, projects.end_date
    FROM projects
    JOIN tasks ON projects.id = tasks.project_id
    WHERE tasks.employee_id = $user_id
");

    while($p = mysqli_fetch_assoc($emp_projects)){

    $total = mysqli_num_rows(mysqli_query($conn,"
        SELECT * FROM tasks 
        WHERE project_id=".$p['id']." AND employee_id=$user_id"));

    $completed = mysqli_num_rows(mysqli_query($conn,"
        SELECT * FROM tasks 
        WHERE project_id=".$p['id']." AND employee_id=$user_id AND status='Completed'"));

    $percent = ($total>0)? round(($completed/$total)*100):0;
    ?>

    <div class="card">
        <h4><?php echo $p['title']; ?></h4>
        <p><strong>Deadline:</strong> <?php echo $p['end_date']; ?></p>
        <div class="progress">
            <div class="progress-bar" style="width:<?php echo $percent;?>%; background:#007bff;">
                <?php echo $percent;?>%
            </div>
        </div>
    </div>

    <?php } } ?>

</div>

<?php include("footer.php"); ?>