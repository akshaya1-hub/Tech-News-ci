
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password | TechNews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<header>
    <h1>TechNews</h1>
    <p>Create a new password</p>
</header>

<div class="auth-container">
    <div class="auth-card">

        <h2>Reset Password</h2>
        <p>Enter your new password below.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="error-message">
                <?= esc(session()->getFlashdata('error')) ?>
            </p>
        <?php endif; ?>

        <form action="/reset-password" method="post">
            <?= csrf_field() ?>

            <input type="hidden" name="token" value="<?= esc($token) ?>">

            <label>New Password</label>
            <input type="password" name="password"
                   minlength="8" maxlength="72" required>

            <button type="submit">Update Password</button>
        </form>

        <a href="/login">← Back to Login</a>

    </div>
</div>

</body>
</html>
