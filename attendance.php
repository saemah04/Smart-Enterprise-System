<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

date_default_timezone_set("Asia/Kolkata"); // CHANGE if needed

$user = $_SESSION['user_id'];
$today = date("Y-m-d");

/* CHECK IF ALREADY CHECKED IN TODAY */
$check = mysqli_query($conn,"
SELECT * FROM attendance 
WHERE user_id=$user AND DATE(check_in)='$today'
");

$row = mysqli_fetch_assoc($check);

/* ================= CHECK IN ================= */
if(isset($_POST['checkin'])){
    mysqli_query($conn,"
    INSERT INTO attendance(user_id, check_in) 
    VALUES($user, NOW())
    ");
    echo "<script>window.location='attendance.php';</script>";
    exit();
}

/* ================= CHECK OUT ================= */
if(isset($_POST['checkout'])){

    if($row && empty($row['check_out'])){

        $checkin_time  = new DateTime($row['check_in']);
        $checkout_time = new DateTime(); // current time

        $interval = $checkin_time->diff($checkout_time);

        $hours = $interval->h + ($interval->i / 60);

        // Add days if present
        if($interval->d > 0){
            $hours += $interval->d * 24;
        }

        $hours = round($hours, 2);

        mysqli_query($conn,"
        UPDATE attendance 
        SET check_out = NOW(),
            work_hours = '$hours Hours'
        WHERE id=".$row['id']."
        ");
    }

    echo "<script>window.location='attendance.php';</script>";
    exit();
}
?>

<h2 class="section">Attendance</h2>

<div class="card" style="max-width:600px;">

<?php if(!$row){ ?>
    <form method="post">
        <button name="checkin">Check In</button>
    </form>

<?php } else if($row && empty($row['check_out'])){ ?>
    <p><strong>Checked In At:</strong> <?php echo $row['check_in']; ?></p>
    <form method="post">
        <button name="checkout">Check Out</button>
    </form>

<?php } else { ?>
    <p><strong>Check In:</strong> <?php echo $row['check_in']; ?></p>
    <p><strong>Check Out:</strong> <?php echo $row['check_out']; ?></p>
    <p><strong>Worked:</strong> <?php echo $row['work_hours']; ?></p>
<?php } ?>

</div>

<?php include("footer.php"); ?>