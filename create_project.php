<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

if(isset($_POST['create'])){
    
    $title = $_POST['title'];
    $client = $_POST['client'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $budget = $_POST['budget'];
    $priority = $_POST['priority'];
    $description = $_POST['description'];

    mysqli_query($conn,"INSERT INTO projects
    (title,client,start_date,end_date,budget,priority,description)
    VALUES
    ('$title','$client','$start','$end','$budget','$priority','$description')");

    echo "<script>alert('Project Created Successfully');</script>";
}
?>

<h2 class="section">Create New Project</h2>

<form method="post" class="card" style="max-width:600px;">

<label>Project Title</label>
<input type="text" name="title" required>

<label>Client Name</label>
<input type="text" name="client">

<label>Start Date</label>
<input type="date" name="start_date">

<label>End Date</label>
<input type="date" name="end_date">

<label>Budget ($)</label>
<input type="number" name="budget">

<label>Priority</label>
<select name="priority">
<option value="Low">Low</option>
<option value="Medium">Medium</option>
<option value="High">High</option>
</select>

<label>Description</label>
<textarea name="description" rows="4"></textarea>

<br>
<button name="create">Create Project</button>

</form>

<?php include("footer.php"); ?>