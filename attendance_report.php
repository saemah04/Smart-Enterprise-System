<?php
session_start();
include("config.php");

/* Allow only Admin & Manager */
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager'){
    header("Location: dashboard.php");
    exit();
}

include("header.php");
include("sidebar.php");

/* Fetch Attendance with Role */
$result = mysqli_query($conn,"
SELECT a.*, u.name, u.role
FROM attendance a
JOIN users u ON a.user_id = u.id
ORDER BY a.id DESC
");
?>

<h2 class="section">Attendance Report</h2>

<div class="card">
<table border="1" width="100%" cellpadding="8">
<tr>
    <th>Employee</th>
    <th>Role</th>
    <th>Date</th>
    <th>Check In</th>
    <th>Check Out</th>
    <th>Work Hours</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo ucfirst($row['role']); ?></td>
    <td><?php echo date("Y-m-d", strtotime($row['check_in'])); ?></td>
    <td><?php echo $row['check_in']; ?></td>
    <td><?php echo $row['check_out'] ? $row['check_out'] : '—'; ?></td>
    <td><?php echo $row['work_hours'] ? $row['work_hours'] : '—'; ?></td>
</tr>
<?php } ?>

</table>
</div>

<?php include("footer.php"); ?>