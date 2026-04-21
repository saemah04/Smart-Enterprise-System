<?php 
$role = $_SESSION['role'];
$uid  = $_SESSION['user_id'];

/* Count unread messages */
$unreadQuery = mysqli_query($conn, "SELECT * FROM messages WHERE receiver_id = $uid AND status = 'unread'");
$unreadCount = mysqli_num_rows($unreadQuery);
?>

<div class="sidebar">
    <h2>Enterprise</h2>

    <a href="dashboard.php">Dashboard</a>

    <?php if($role == 'admin' || $role == 'manager'){ ?>
        <a href="create_project.php">Create Project</a>
        <a href="assign_task.php">Assign Task</a>
        <!-- <a href="kanban.php">Kanban Board</a> -->
        <a href="manage_leaves.php">Manage Leaves</a>

        <!-- Added Attendance -->
        <a href="attendance.php">Attendance</a>
        <a href="attendance_history.php">Attendance History</a>
        <a href="attendance_report.php">Attendance Report</a>

        <a href="inbox.php">
            Inbox
            <?php if($unreadCount > 0){ ?>
                <span style="background:red;color:white;padding:2px 6px;border-radius:12px;font-size:12px;">
                    <?php echo $unreadCount; ?>
                </span>
            <?php } ?>
        </a>
        <a href="activity_log.php">Activity Log</a>
    <?php } ?>

    <?php if($role == 'employee'){ ?>
        <a href="update_task.php">My Tasks</a>
        <!-- <a href="kanban.php">Kanban Board</a> -->
        <a href="apply_leave.php">Apply Leave</a>

        <!-- Added Attendance -->
        <a href="attendance.php">Attendance</a>
        <a href="attendance_history.php">Attendance History</a>

        <a href="inbox.php">
            Inbox
            <?php if($unreadCount > 0){ ?>
                <span style="background:red;color:white;padding:2px 6px;border-radius:12px;font-size:12px;">
                    <?php echo $unreadCount; ?>
                </span>
            <?php } ?>
        </a>
        <a href="my_leaves.php">My Leaves</a>
    <?php } ?>

    <a href="send_message.php">Send Message</a>
    <a href="report.php">Reports</a>

    <!-- Added Profile -->
    <a href="profile.php">My Profile</a>

    <a href="logout.php">Logout</a>
</div>

<div class="main">