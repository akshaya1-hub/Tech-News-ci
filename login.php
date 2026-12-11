
<!DOCTYPE html>
<html>
<head>
    <title>Login | TechNews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<header>
    <h1>TechNews</h1>
    <p>Your Daily Technology Update</p>
</header>

<div class="auth-container">
    <div class="auth-card">

        <h2>Welcome Back!</h2>
        <p>Login to your TechNews account.</p>

        <?php if (session()->getFlashdata('message')): ?>
            <p style="color:green; background:#dcfce7; padding:10px; border-radius:6px;">
                <?= esc(session()->getFlashdata('message')) ?>
            </p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="error-message">
                <?= esc(session()->getFlashdata('error')) ?>
            </p>
        <?php endif; ?>

        <form action="/authenticate" method="post">
            <?= csrf_field() ?>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login</button>
            <p style="text-align:center; margin-top:15px;">
    <a href="/forgot-password">Forgot Password?</a>
</p>
        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="/signup">Create Account</a>
        </p>

        <a href="/news">← Back to Home</a>

    </div>
</div>

</body>
</html>
