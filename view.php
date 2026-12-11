
<!DOCTYPE html>
<html>
<head>
    <title><?= esc($news['title']) ?> | TechNews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<header>
    <nav class="navbar">
        <h1>TechNews</h1>

        <div class="nav-links">
            <a href="/news">Home</a>

            <?php if (session()->get('isLoggedIn')): ?>
                <a href="/news/manage">Manage News</a>
                <a href="/logout">Logout</a>
            <?php else: ?>
                <a href="/login">Login</a>
                <a href="/signup">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <p>Your Daily Technology Update</p>
</header>

<div class="article-container">

    <article class="article-detail">

        <small><?= esc($news['category']) ?></small>

        <h1><?= esc($news['title']) ?></h1>

        <?php if (!empty($news['image'])): ?>
            <img
                src="<?= esc($news['image']) ?>"
                alt="<?= esc($news['title']) ?>"
            >
        <?php endif; ?>

        <div class="article-content">
            <?= nl2br(esc($news['content'])) ?>
        </div>

        <a href="/news" class="primary-link">← Back to News</a>

    </article>

</div>

</body>
</html>
