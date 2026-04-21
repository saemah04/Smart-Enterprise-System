<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("config.php");

$uid = $_SESSION['user_id'];

/* Notification Count */
$count_query = mysqli_query($conn,"SELECT * FROM notifications WHERE user_id=$uid AND is_read=0");
$notif_count = mysqli_num_rows($count_query);

/* Get User Info */
$user_query = mysqli_query($conn,"SELECT name, profile_pic FROM users WHERE id=$uid");
$user = mysqli_fetch_assoc($user_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Enterprise</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .top-bar {
            width: 100%;
            height: 60px;
            background: #f8f9fa;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-right: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .top-bar a {
            text-decoration: none;
            color: black;
            margin-left: 20px;
            font-weight: bold;
        }

        .profile-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-area img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="top-bar">

    <!-- Notification Bell -->
    <a href="notifications.php">
        🔔 (<?php echo $notif_count; ?>)
    </a>

    <!-- Profile Section -->
    <div class="profile-area">
        <a href="profile.php">
            <?php if(!empty($user['profile_pic'])){ ?>
                <img src="uploads/<?php echo $user['profile_pic']; ?>">
            <?php } else { ?>
                <img src="https://via.placeholder.com/40">
            <?php } ?>
        </a>
        <a href="profile.php">
            <?php echo $user['name']; ?>
        </a>
    </div>

</div>