<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "social");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
$post_id = $_GET['id'] ?? null;
if (!$post_id) {
    die("No post ID provided.");
}
$post_id = mysqli_real_escape_string($connection, $post_id);

$query = "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = '$post_id' LIMIT 1";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Post not found.");
}
$post = mysqli_fetch_assoc($result);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Story Page - BlogStory</title>
    <link rel="stylesheet" href="read-more.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Georgia:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Back Button -->
        <a href="user.php" class="back-button">
            ← Back to Stories
        </a>
<div class="story-container">
    <div class="story-header">
        <h1 class="story-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="story-meta">
            <div class="story-author">
                <div class="avatar">SC</div>
                <div class="author-info">
                    <div class="author-name"><?php echo htmlspecialchars($post['username']); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="story-content">
        <p><?php echo htmlspecialchars($post['content']); ?></p>
    </div>
</div>

        <!-- Comments Section -->
        <div class="comments-section">
            <div class="comments-header">
                <div class="comments-icon">💬</div>
                <h2 class="comments-title">Comments</h2>
                <div class="comments-count">3</div>
            </div>

            <!-- Comment Form -->
             <form action="database.php" method="POST">
                 <div class="comment-form">
                <div class="form-header">
                    <h3 class="form-title">Leave a comment</h3>
                    <p class="form-subtitle">Share your thoughts on this story</p>
                </div>
                
                <div class="form-group">
                    <textarea name="comment" 
                        class="form-input" 
                        placeholder="What do you think about this story? Share your thoughts..."
                        rows="4"
                    ></textarea>
                    <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                </div>
                
                <div class="form-actions">
                   <!-- <a href="read-more.php">-->
                        <button name="post" class="btn btn-primary">Post Comment</button>
                    <!--</a>-->
                </div>
            </div>
             </form>

            <!-- Comments List -->
            <div class="comments-list">
                <?php
                $connection = mysqli_connect("localhost", "root", "", "social");
                $query = "SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id
                WHERE comments.post_id = '$post_id'";
                $result = mysqli_query($connection, $query);
                while($column=mysqli_fetch_assoc($result)){
                    $name=$column["user_id"];
                    $comment=$column["comment"];
                ?>
                <div class="comment">
                    <div class="comment-header">
                        <div class="avatar">C</div>
                        <div class="comment-author">
                            <div class="comment-author-name">
                                <?php echo htmlspecialchars($column['username']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="comment-content">
                       <?php echo htmlspecialchars($column['comment']); ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>