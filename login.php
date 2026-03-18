<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login">
        <div class="title-login">
            <img src="Resource/pfp-none.jpeg" alt="pokoknya profile picture" class="pfp-none">
            <h1 class="login-text">Login</h1>
        </div>

        <form method="POST" action="dashboard.php">
            <div class="form-email">
                <label for="email">Email</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="form-password">
                <label for="password">Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            <p class="forgot-password">Forgot password?</p>

            <button class="button-login" type="submit">Log In</button>
        </form>

        <div class="continue-with">
            <p>or continue with</p>
        </div>

        <div class="google-login">
            <img src="Resource/Google logo.jpg" alt="pokoknya logo google" class="google-logo">
        </div>

        <div class="footer-login">
            <p>Not registered yet?</p>
            <P style="color: #FF0000;">Sign Up ></P>
        </div>
    </div>
</body>
</html>