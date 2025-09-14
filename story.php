<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Story - BlogStory</title>
    <link rel="stylesheet" href="story.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Georgia:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="write-story-container">
        <!-- Back Button -->
        <a href="user.php" class="back-button">
            ← Back to Stories
        </a>

        <!-- Write Story Card -->
        <div class="write-story-card">
            <div class="card-header">
                <div class="card-icon">✍️</div>
                <h1 class="card-title">Write Your Story</h1>
                <p class="card-description">
                    Share your thoughts, experiences, and ideas with the community. Your unique perspective matters.
                </p>
            </div>

            <form action="user.php" method="POST" class="form-section">
                <div class="form-group">
                    <label for="story-title" class="form-label">Story Title</label>
                    <input 
                    name="title"
                        type="text" 
                        id="story-title" 
                        class="form-input title-input"
                        placeholder="Enter a compelling title for your story..."
                        maxlength="100"
                    >
                </div>

                <div class="form-group">
                    <label for="story-content" class="form-label">Story Content</label>
                    <textarea 
                    name="content"
                        id="story-content" 
                        class="form-input content-textarea"
                        placeholder="Tell your story... Share your experiences, insights, or creative ideas. Write from the heart and let your authentic voice shine through."
                        rows="12"
                    ></textarea>
                </div>

                <div class="form-footer">
                    <div class="form-hint">
                        <span class="character-count">0 / 5000 characters</span>
                    </div>
                    <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                            🚀 Publish Story
                        </button>
                    </div>
                </div>
            </form>

            <div class="tips-section">
                <h3 class="tips-title">Writing Tips</h3>
                <ul class="tips-list">
                    <li>Start with a compelling hook to grab readers' attention</li>
                    <li>Use clear, concise language and short paragraphs</li>
                    <li>Include personal anecdotes and real examples</li>
                    <li>End with a strong conclusion or call-to-action</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>