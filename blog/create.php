


<?php
include("config/db.php");
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = mysqli_prepare($conn,"INSERT INTO posts(title,content)VALUES(?, ?)");
    mysqli_stmt_bind_param($stmt,"ss",$title,$content);
    mysqli_stmt_execute($stmt);

    header("Location: ../index.php");
    if (empty($_POST['title']) || empty($_POST['content'])) 
{
    die("Title and Content cannot be empty.");
}
}
?>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<form method="POST">
    Title:<br>
    <input type="text" name="title" required><br><br>

    Content:<br>
    <textarea name="content" required></textarea><br><br>

    <button type="submit" name="submit">Add Post</button>
</form>