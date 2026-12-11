
<!DOCTYPE html>
<html>
<head>
    <title>TechNews | Latest Technology Updates</title>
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
                <a href="/news/add">Publish</a>
                <a href="/logout">Logout</a>
            <?php else: ?>
                <a href="/login">Login</a>
                <a href="/signup">Sign Up</a>
            <?php endif; ?>

            <?php if (session()->get('user_role') === 'admin'): ?>
                <a href="/admin/dashboard">Admin</a>
            <?php endif; ?>
        </div>
    </nav>

    <p>Your Daily Technology Update</p>
</header>

<div class="container">

    <h2>Latest Technology News</h2>
    <p>Explore the latest updates from the world of technology.</p>

    <form action="/news" method="get">
        <input
            type="text"
            name="search"
            placeholder="Search technology news..."
            value="<?= esc($search ?? '') ?>"
        >
        <button type="submit">Search</button>
        <a href="/news">Clear</a>
    </form>

    <hr>

    <div class="news-grid">

        <?php if (!empty($news)): ?>

            <?php foreach ($news as $item): ?>

                <article class="news-card">

                    <?php if (!empty($item['image'])): ?>
                        <img
                            src="<?= esc($item['image']) ?>"
                            alt="<?= esc($item['title']) ?>"
                        >
                    <?php endif; ?>

                    <div class="news-content">

                        <small><?= esc($item['category']) ?></small>

                        <h3>
    <a href="/news/view/<?= esc($item['id']) ?>">
        <?= esc($item['title']) ?>
    </a>
</h3>

                        <p><?= esc($item['content']) ?></p>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No news articles found.</p>

        <?php endif; ?>

    </div>

    <hr>

    <h2>Subscribe to TechNews</h2>

    <?php if (session()->getFlashdata('message')): ?>
        <p><?= esc(session()->getFlashdata('message')) ?></p>
    <?php endif; ?>

    <form action="/subscribe" method="post">
        <?= csrf_field() ?>

        <input
            type="email"
            name="email"
            placeholder="Enter your email address"
            required
        >

        <button type="submit">Subscribe</button>
    </form>

</div>

</body>
</html>
