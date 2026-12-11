
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | TechNews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<header>
    <nav class="navbar">
        <h1>TechNews Admin</h1>

        <div class="nav-links">
            <a href="/news">Visit Website</a>
            <a href="/logout">Logout</a>
        </div>
    </nav>

    <p>Website Administration Panel</p>
</header>

<div class="container">

    <h2>Welcome, <?= esc(session()->get('user_name')) ?>!</h2>
    <p>Here's an overview of your website.</p>

    <div class="stats-grid">

        <div class="stat-card">
            <h3>Total News Articles</h3>
            <h2><?= esc($totalNews) ?></h2>
        </div>

        <div class="stat-card">
            <h3>Registered Users</h3>
            <h2><?= esc($totalUsers) ?></h2>
        </div>

    </div>

    <h2>Manage Website</h2>

    <div class="admin-actions">
        <a href="/news/manage">Manage News Articles</a>
        <a href="/news/add">Publish New Article</a>
        <a href="/news">Visit Homepage</a>
    </div>

</div>

</body>
</html>
