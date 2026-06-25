<?php
session_start();
include ('db.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($result);

$count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$total = mysqli_fetch_assoc($count);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Welcome, <?php echo $user['name']; ?></h1>

<?php if(!empty($user['profile_image'])) { ?>
    <img src="uploads/<?php echo $user['profile_image']; ?>" width="120">
<?php } ?>

<h3>Total Users: <?php echo $total['total']; ?></h3>

<h3>Current Time: <?php echo date("d-m-Y h:i:s A"); ?></h3>

<a href="logout.php">Logout</a>

</body>
</html>