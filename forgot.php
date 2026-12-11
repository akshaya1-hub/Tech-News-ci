
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password | TechNews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<header>
    <h1>TechNews</h1>
    <p>Password Recovery</p>
</header>

<div class="auth-container">
    <div class="auth-card">

        <h2>Forgot Password?</h2>
        <p>Enter your registered email address.</p>

        <?php if (session()->getFlashdata('message')): ?>
            <p style="color:green;">
                <?= esc(session()->getFlashdata('message')) ?>
            </p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="error-message">
                <?= esc(session()->getFlashdata('error')) ?>
            </p>
        <?php endif; ?>

        <form action="/forgot-password" method="post">
            <?= csrf_field() ?>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter registered email" required>

            <button type="submit">Continue</button>
        </form>

        <a href="/login">← Back to Login</a>

    </div>
</div>

</body>
</html>
