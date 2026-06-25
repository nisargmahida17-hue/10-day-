<?php
error_reporting(E_ERROR | E_PARSE);
if(isset($_POST['register']))
{
    if((empty($_POST['name'])) || (empty($_POST['email'])) || (empty($_POST['mobile'])) || (empty($_POST['password'])))
    {
        echo "Enter all credential";
    }
    else 
    {
        include('db.php');
        $n = $_POST['name'];
        $e = $_POST['email'];
        $m = $_POST['mobile'];
        $p = $_POST['password'];

        // Validate/clean input
        $n = trim($n);
        $e = trim($e);
        $m = trim($m);
        $p = trim($p);

        // Hash password (required for password_verify in login.php)
        $hashedPassword = password_hash($p, PASSWORD_DEFAULT);

        // Use prepared statements to prevent SQL injection
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users(`name`,`email`,`mobile`,`password`) VALUES (?,?,?,?)"
        );

        if(!$stmt) {
            echo "Error";
        } else {
            mysqli_stmt_bind_param($stmt, "ssss", $n, $e, $m, $hashedPassword);

            if(mysqli_stmt_execute($stmt)) {
                echo "Successfully Created";
            } else {
                echo "Error";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<form method="POST" enctype="multipart/form-data">

<h2>Register</h2>

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="mobile" placeholder="Mobile" required>

<input type="file" name="image" required>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="confirm" placeholder="Confirm Password" required>

<button name="register">
Register
</button>

<a href="login.php">
Login Here
</a>

</form>