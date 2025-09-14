<?php
session_start();

$connection = mysqli_connect("localhost", "root", "", "social");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($connection, $_POST['username']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);
    $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: user.php");
            exit;
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "User not found.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Room Booking Platform</title>
    <meta name="description" content="Sign in to your room booking account. Access your bookings, manage your properties, and explore available rooms.">
    <link rel="stylesheet" href="all.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body>
    <div class="min-h-screen room-gradient-bg flex items-center justify-center p-4">
        <div class="form-card w-full max-w-md p-8 rounded-2xl shadow-2xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-br from-primary to-secondary rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="bed" class="text-white text-2xl w-8 h-8"></i>
                </div>
                <h1 class="text-3xl font-bold text-foreground mb-2">Welcome Back</h1>
                <p class="text-muted-foreground">Sign in to your account</p>
            </div>

            <!-- Login Form -->
            <form action="database.php" method="POST" id="loginForm" class="space-y-6">
                <!-- Email Field -->
                <div class="form-item">
                    <div class="relative">
                        <input
                            type="name"
                            id="email"
                            name="email"
                            placeholder=" "
                            class="input-field h-12 px-4 border-2 rounded-xl bg-background w-full"
                            required
                        >
                        <label for="email" class="floating-label">Username</label>
                    </div>
                    <div class="validation-message" id="emailError"></div>
                </div>

                <!-- Password Field -->
                <div class="form-item">
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="pass"
                            placeholder=" "
                            class="input-field h-12 px-4 pr-12 border-2 rounded-xl bg-background w-full"
                            required
                        >
                        <label for="password" class="floating-label">Password</label>
                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute right-2 top-1/2 transform -translate-y-1/2 h-8 w-8 flex items-center justify-center"
                        >
                            <i data-lucide="eye" class="h-4 w-4 text-muted-foreground"></i>
                        </button>
                    </div>
                    <div class="validation-message" id="passwordError"></div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="remember" class="checkbox">
                        <label for="remember" class="text-sm text-muted-foreground">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="text-sm text-primary hover:text-primary/80">
                        Forgot password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button
                    name="login"
                    type="submit"
                    id="submitBtn"
                    class="btn-primary w-full h-12 rounded-xl font-semibold shadow-lg hover:shadow-xl flex items-center justify-center"
                >
                    <i data-lucide="log-in" class="w-5 h-5 mr-2"></i>
                    <span>Sign In</span>
                </button>

                <!-- Register Link -->
                <div class="text-center mt-6">
                    <p class="text-muted-foreground">Don't have an account?</p>
                    <a href="register.php" class="text-primary hover:text-primary/80 font-semibold">
                        Create Account
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="login.js"></script>
</body>
</html>