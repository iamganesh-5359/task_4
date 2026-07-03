


<?php
include("config/db.php");
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$limit = 5;
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';

if ($search != '') {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM posts
         WHERE title LIKE '%$search%'
         OR content LIKE '%$search%'
         LIMIT $limit OFFSET $offset"
    );

    $countResult = mysqli_query(
        $conn,
        "SELECT COUNT(*) as total
         FROM posts
         WHERE title LIKE '%$search%'
         OR content LIKE '%$search%'"
    );

} else {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM posts
         LIMIT $limit OFFSET $offset"
    );

    $countResult = mysqli_query(
        $conn,
        "SELECT COUNT(*) as total FROM posts"
    );
}

$totalPosts = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalPosts / $limit);
?>



<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<form method="GET">
    <input type="text" name="search" placeholder="Search posts..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
    <button type="submit">Search</button>
</form>

<h2>All Posts</h2>

<?php while($row=mysqli_fetch_assoc($result)) { ?>

<h3><?php echo htmlspecialchars($row['title']); ?></h3>

<p><?php echo htmlspecialchars($row['content']); ?></p>

<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this post?');">
Delete
</a>

<hr>

<?php } ?>

<div style="margin-top:20px;">

<?php if($page > 1): ?>
    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo $search; ?>">
        Previous   
    </a>
<?php endif; ?>

<?php if($page < $totalPages): ?>
    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo $search; ?>">
        Next
    </a>
<?php endif; ?>

</div>