<?php
include("config/db.php");

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title,content)
            VALUES('$title','$content')";

    mysqli_query($conn,$sql);

    header("Location: ../index.php");
}
?>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<form method="POST">
    Title:<br>
    <input type="text" name="title"><br><br>

    Content:<br>
    <textarea name="content"></textarea><br><br>

    <button type="submit" name="submit">Add Post</button>
</form>