<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhysioAssist - Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>PHYSIO ASSIST</h2>
    <p>Pusat Kesihatan UTeM</p>
</header>

<div class="login-container">

    <h2>PHYSIO ASSIST</h2>
    <p>Pusat Kesihatan UTeM</p>

    <h3>Welcome Back!</h3>
    <p>Log in to your student physiotherapy portal</p>

    <form action="login.php" method="POST">

        <label>Student ID or Email</label>
        <input
            type="text"
            name="identity"
            placeholder="Enter your student ID or email"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <div class="options">
            <label>
                <input type="checkbox" name="remember">
                Remember Me
            </label>

            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" name="login">
            Sign In to Portal →
        </button>

    </form>

    <hr>

    <p>Don't have an account?
        <a href="register.php">Sign up here</a>
    </p>

    <div class="help">
        Need urgent rehabilitation treatment?
        <br>
        Contact UTeM Health Centre.
    </div>

</div>

<footer>
    Pusat Kesihatan Universiti Teknikal Malaysia Melaka
</footer>

</body>
</html>
