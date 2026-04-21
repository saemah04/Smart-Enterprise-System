<?php
session_start();
include("config.php");
include("header.php");
include("sidebar.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$loggedUser = $_SESSION['user_id'];

/* ================= ADMIN VIEW OTHER USERS ================= */
if($role == 'admin' || $role == 'manager'){

    if(isset($_GET['id'])){
        $viewUser = $_GET['id'];
    } else {
        $viewUser = $loggedUser;
    }

} else {
    $viewUser = $loggedUser;
}

/* ================= UPDATE PROFILE ================= */
if(isset($_POST['update']) && $viewUser == $loggedUser){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if($_FILES['profile_pic']['name'] != ""){
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)){
            mkdir($uploadDir,0777,true);
        }

        $picName = time()."_".$_FILES['profile_pic']['name'];
        move_uploaded_file($_FILES['profile_pic']['tmp_name'],$uploadDir.$picName);

        mysqli_query($conn,"UPDATE users 
            SET name='$name', phone='$phone', address='$address', profile_pic='$picName'
            WHERE id=$loggedUser");
    } else {
        mysqli_query($conn,"UPDATE users 
            SET name='$name', phone='$phone', address='$address'
            WHERE id=$loggedUser");
    }

    echo "<script>alert('Profile Updated'); window.location='profile.php';</script>";
}

/* ================= GET USER DATA ================= */
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$viewUser"));
?>

<h2 class="section">User Profile</h2>

<?php if($role == 'admin' || $role == 'manager'){ ?>

<!-- Admin User List -->
<div class="card" style="margin-bottom:20px;">
    <strong>All Employees</strong><br><br>

    <?php
    $users = mysqli_query($conn,"SELECT id,name,role FROM users ORDER BY role DESC");
    while($u = mysqli_fetch_assoc($users)){
    ?>
        <a href="profile.php?id=<?php echo $u['id']; ?>" 
           style="display:block;margin-bottom:5px;">
            <?php echo $u['name']; ?> (<?php echo ucfirst($u['role']); ?>)
        </a>
    <?php } ?>
</div>

<?php } ?>

<!-- Profile View -->
<form method="post" enctype="multipart/form-data" class="card" style="max-width:600px;">

<?php if($data['profile_pic']){ ?>
<img src="uploads/<?php echo $data['profile_pic']; ?>" width="100" style="border-radius:50%; margin-bottom:10px;">
<?php } ?>

<label>Name</label>
<input type="text" name="name" value="<?php echo $data['name']; ?>" 
<?php if($viewUser != $loggedUser) echo "disabled"; ?>>

<label>Email</label>
<input type="email" value="<?php echo $data['email']; ?>" disabled>

<label>Role</label>
<input type="text" value="<?php echo ucfirst($data['role']); ?>" disabled>

<label>Phone</label>
<input type="text" name="phone" value="<?php echo $data['phone']; ?>" 
<?php if($viewUser != $loggedUser) echo "disabled"; ?>>

<label>Address</label>
<textarea name="address" 
<?php if($viewUser != $loggedUser) echo "disabled"; ?>>
<?php echo $data['address']; ?>
</textarea>

<?php if($viewUser == $loggedUser){ ?>
<label>Profile Picture</label>
<input type="file" name="profile_pic">
<br>
<button name="update">Update Profile</button>
<?php } ?>

</form>

<?php include("footer.php"); ?>