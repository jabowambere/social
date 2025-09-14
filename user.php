<?php
session_start();
echo "Logged in as: " . ($_SESSION['username'] ?? "Not logged in");
$connection = mysqli_connect("localhost", "root", "", "social");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['id'] ?? null;
    if ($user_id) {
        $title = mysqli_real_escape_string($connection, $_POST['title'] ?? '');
        $content = mysqli_real_escape_string($connection, $_POST['content'] ?? '');

        if (!empty($title) && !empty($content)) {
            $insert_query = "INSERT INTO posts (user_id, title, content, created_at) VALUES ('$user_id', '$title', '$content', NOW())";
            if (!mysqli_query($connection, $insert_query)) {
                die("Error inserting post: " . mysqli_error($connection));
            }
            header("Location: user.php");
            exit;
        } else {
            echo "<p>Please fill in both title and content.</p>";
        }
    } else {
        echo "<p>You must be logged in to post stories.</p>";
    }
}
$query = "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC";
$media = mysqli_query($connection, $query);
if (!$media) {
    die("Query failed: " . mysqli_error($connection));
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogStory - Your Stories</title>
    <link rel="stylesheet" href="user.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">BlogStory</div>
                <div class="header-actions">
                    <div class="user-menu">
                        <a href="story.php">
                            <button class="btn btn-primary">Write Story</button>
                        </a>
                        <div class="avatar">JD</div>
                        <a href="logout.php">
                            <button class="btn btn-ghost">Sign Out</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

<?php
$connection = mysqli_connect("localhost", "root", "", "social");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id";
$media = mysqli_query($connection, $query);
if (!$media) {
    die("Query failed: " . mysqli_error($connection));
}
?>

<!-- Main Content -->
<main>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Your Stories</h1>
            <p class="page-description">Discover and engage with stories from our community</p>
        </div>
        <div class="stories-grid">

            <?php while ($card = mysqli_fetch_assoc($media)) { ?>
                <div class="story-card">
                    <div class="story-card-header">
                        <h3 class="story-card-title">
                            <?php echo htmlspecialchars($card['title']); ?>
                        </h3>
                    </div>
                    <div class="story-card-content">
                        <p class="story-card-excerpt">
                            <?php echo htmlspecialchars($card['content']); ?>  
                        </p>
                    </div>
                    <div class="story-card-footer">
                        <div class="story-author">
                            <div class="avatar">OW</div>
                            <div class="story-author-info">
                                <div class="story-author-name">
                                    <?php echo htmlspecialchars($card['username']); ?>
                                </div>
                            </div>
                        </div>
                        <a href="read-more.php?id=<?php echo $card['id']; ?>">
                            <button class="btn btn-ghost">Read More</button>
                        </a>
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>
</main>
</body>
</html>
