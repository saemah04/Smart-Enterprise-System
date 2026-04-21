<?php
session_start();
include("config.php");

$completed = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE status='Completed'"));
$pending = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE status='Pending'"));
$progress = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE status='In Progress'"));
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include("sidebar.php"); ?>

<div class="main">
<h2>Task Report</h2>

<canvas id="pieChart"></canvas>

<br><br>
<a href="export_pdf.php"><button>Export PDF</button></a>

</div>

<script>
new Chart(document.getElementById("pieChart"), {
type: 'pie',
data: {
      labels: ['Completed','Pending','In Progress'],
datasets: [{
data: [<?php echo $completed;?>,<?php echo $pending;?>,<?php echo $progress;?>],
backgroundColor:['green','red','orange']
}]
}
});
</script>

</body>
</html>