<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Login Page</title>
    <link rel="icon" type="image/svg+xml" href="/HealthFit Project/image/heart-pulse-solid-full.svg">

</head>
<body>
    <iframe class="welcome-backdrop" src="welcome.html?backdrop" title="HealthFit welcome page"
        tabindex="-1" aria-hidden="true" inert></iframe>
    <div class="container">
        <button class="theme-toggle" type="button" id="themeToggle" aria-label="Switch to light mode">
            <i class="fa-solid fa-sun" aria-hidden="true"></i>
        </button>
        <div class="form-container sign-in">
            <form action="login.php" method="POST">
                <h1>Sign In</h1>
                <div class="social-icons">
                    <a href="https://www.instagram.com/accounts/login/" class="icon" aria-label="Continue with Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                    <a href="https://www.facebook.com/login" class="icon" aria-label="Continue with Facebook"><i class="fa-brands fa-facebook" aria-hidden="true"></i></a>
                    <a href="https://www.google.com" class="icon" aria-label="Continue with Google"><i class="fa-brands fa-google" aria-hidden="true"></i></a>
                    <a href="https://in.linkedin.com/" class="icon" aria-label="Continue with LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                </div>
                <span>or use your email & password</span>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <a href="#">Forget Your Password?</a>
                <button type="submit" name="sb">Sign IN</button>
                
            </form>
        </div>

        <div class="form-container sign-up">
            <form action="login.php" method="POST">
                <h1>Create Account</h1>
                <div class="social-icons">
                    <span class="icon disabled" title="Instagram sign-in is not available yet" aria-label="Instagram sign-in is not available yet" aria-disabled="true"><i class="fa-brands fa-instagram" aria-hidden="true"></i></span>
                    <a href="https://www.facebook.com/login" class="icon" aria-label="Continue with Facebook"><i class="fa-brands fa-facebook" aria-hidden="true"></i></a>
                    <a href="https://www.google.com" class="icon" aria-label="Continue with Google"><i class="fa-brands fa-google" aria-hidden="true"></i></a>
                    <a href="https://in.linkedin.com/" class="icon" aria-label="Continue with LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                </div>
                <span>or use your email for registration</span>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="register">Sign UP</button>
                
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your personal details to use all features</p>
                    <button class="hidden" id="signIn">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Friend!</h1>
                    <p>Register with your personal details to use all features</p>
                    <button class="hidden" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
    <button type="button" id="themeToggle" class="theme-toggle"
        aria-label="Switch to dark mode" title="Switch to dark mode">
        <i class="fa-solid fa-moon" aria-hidden="true"></i>
    </button>
    <script src="script.js"></script>
</body>
</html>
