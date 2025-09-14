<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogStory - Share Your Stories with the World</title>
    <meta name="description" content="A minimal, elegant platform for writers to publish their stories and engage with readers through meaningful conversations.">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Georgia:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.css">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo" data-testid="text-logo">BlogStory</h1>
                <div class="header-actions" id="headerActions">
                    <!-- Logged out state -->
                    <div class="logged-out" id="loggedOut">
                        <a href="login.php">
                            <button class="btn btn-primary" onclick="showLogin()" data-testid="button-login">
                            Sign In
                        </button>
                        </a>
                    </div>
                    <div class="logged-out" id="loggedOut">
                        <a href="register.php">
                            <button class="btn btn-primary" onclick="showLogin()" data-testid="button-login">
                            Create Account
                        </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main id="mainContent">
        <!-- Landing Page -->
        <div class="page" id="landingPage">
            <!-- Hero Section -->
            <section class="hero">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title" data-testid="text-hero-title">
                            Share Your Stories with the World
                        </h1>
                        <p class="hero-description" data-testid="text-hero-description">
                            A minimal, elegant platform for writers to publish their stories and engage with readers through meaningful conversations.
                        </p>
                        <button class="btn btn-primary btn-large" onclick="showLogin()" data-testid="button-get-started">
                            Start Writing Today
                        </button>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section class="features">
                <div class="container">
                    <div class="features-grid">
                        <div class="feature">
                            <div class="feature-icon">
                                <i data-lucide="book-open"></i>
                            </div>
                            <h3 class="feature-title" data-testid="text-feature-write">Write & Publish</h3>
                            <p class="feature-description">
                                Create beautiful stories with our clean, distraction-free writing interface.
                            </p>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i data-lucide="users"></i>
                            </div>
                            <h3 class="feature-title" data-testid="text-feature-community">Build Community</h3>
                            <p class="feature-description">
                                Connect with fellow writers and readers who share your passion for storytelling.
                            </p>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i data-lucide="message-circle"></i>
                            </div>
                            <h3 class="feature-title" data-testid="text-feature-engage">Engage Readers</h3>
                            <p class="feature-description">
                                Foster meaningful discussions through our thoughtful commenting system.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="script.js"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>