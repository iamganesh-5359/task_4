<?php
include("config/db.php");
if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'editor';

    $sql = "INSERT INTO users(username,password,role)
            VALUES('$username','$password','$role')";

    if(mysqli_query($conn,$sql))
    {
        echo "Registration Successful!";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
    if (empty($_POST['username']) || empty($_POST['password']))
   {
    die("All fields are required.");
   }

    else if (strlen($_POST['password']) < 6) 
   {
    die("Password must be at least 6 characters.");
   }
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<h2>User Registration</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>

    <input type="password" name="password" placeholder="Password" required minlength="6"><br><br>

    <button type="submit" name="register">Register</button>
</form>

<a href="login.php">Login Here</a>

</body>
</html>