

<?php
include("config/db.php");
session_start();

if ($_SESSION['role'] !== 'admin') {
    die("Access denied. You do not have permission to delete posts.");
}   

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id'])) {
    die("Invalid request.");
}
if(isset($_GET['id']))
{
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM posts WHERE id=$id");
}

header("Location: index.php");
exit();
?>