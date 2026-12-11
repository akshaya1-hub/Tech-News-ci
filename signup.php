
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up | TechNews</title>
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

        <h2>Create Account</h2>
        <p>Join the TechNews community today.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="error-message">
                <?= esc(session()->getFlashdata('error')) ?>
            </p>
        <?php endif; ?>

        <form action="/register" method="post">
            <?= csrf_field() ?>

            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Create a password" minlength="8" required>

            <button type="submit">Create Account</button>
        </form>

        <p class="auth-footer">
            Already have an account?
            <a href="/login">Login</a>
        </p>

        <a href="/news">← Back to Home</a>

    </div>

</div>

</body>
</html>
