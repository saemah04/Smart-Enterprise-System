<!-- <?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

$pending = mysqli_query($conn,"SELECT * FROM tasks WHERE status='Pending'");
$progress = mysqli_query($conn,"SELECT * FROM tasks WHERE status='In Progress'");
$completed = mysqli_query($conn,"SELECT * FROM tasks WHERE status='Completed'");
?>

<h2 class="section">Kanban Board</h2>

<div style="display:flex; gap:20px;">

<div style="flex:1;">
<h3>Pending</h3>
<?php while($row=mysqli_fetch_assoc($pending)){ ?>
<div class="card">
<strong><?php echo $row['task_title']; ?></strong>
<p>Priority: <?php echo $row['priority']; ?></p>
</div>
<?php } ?>
</div>

<div style="flex:1;">
<h3>In Progress</h3>
<?php while($row=mysqli_fetch_assoc($progress)){ ?>
<div class="card">
<strong><?php echo $row['task_title']; ?></strong>
<p>Priority: <?php echo $row['priority']; ?></p>
</div>
<?php } ?>
</div>

<div style="flex:1;">
<h3>Completed</h3>
<?php while($row=mysqli_fetch_assoc($completed)){ ?>
<div class="card">
<strong><?php echo $row['task_title']; ?></strong>
<p>Priority: <?php echo $row['priority']; ?></p>
</div>
<?php } ?>
</div>

</div>

<?php include("footer.php"); ?> -->