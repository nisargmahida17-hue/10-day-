<?php
session_start();
include('db.php');

$message = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($query) > 0)
    {
        $user = mysqli_fetch_assoc($query);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $message = "Wrong Password";
        }
    }
    else
    {
        $message = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="card">

    <h2>Login</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               id="password"
               name="password"
               placeholder="Password"
               required>

        <input type="checkbox"
               onclick="togglePass()">
        Show Password

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <a href="register.php">Create Account</a>

</div>

<script>
function togglePass() {
    var x = document.getElementById("password");

    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</body>
</html>