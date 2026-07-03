

<?php
include("config/db.php");
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "UPDATE posts
            SET title='$title',
                content='$content'
            WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        header("Location: index.php");
        exit();
    }
    if (empty($_POST['title']) || empty($_POST['content'])) 
{
    die("Title and Content cannot be empty.");
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">
    Title:<br>
    <input type="text" name="title"
           value="<?php echo $row['title']; ?>" required>
    <br><br>

    Content:<br>
    <textarea name="content" rows="5" cols="40" required><?php echo $row['content']; ?></textarea>
    <br><br>

    <button type="submit" name="update">Update Post</button>
</form>

<br>
<a href="index.php">Back to Posts</a>

</body>
</html>