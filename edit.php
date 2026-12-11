
<!DOCTYPE html>
<html>
<head>
    <title>Edit News | TechNews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<header>
    <nav class="navbar">
        <h1>TechNews Admin</h1>

        <div class="nav-links">
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/news/manage">Manage News</a>
            <a href="/logout">Logout</a>
        </div>
    </nav>

    <p>Update your published technology articles</p>
</header>

<div class="form-container">

    <div class="form-card">

        <h2>Edit Article</h2>
        <p>Make changes to your existing article.</p>

        <form action="/news/update/<?= esc($news['id']) ?>" method="post">

            <?= csrf_field() ?>

            <label>Article Title</label>
            <input
                type="text"
                name="title"
                value="<?= esc($news['title']) ?>"
                required
            >

            <label>Article Content</label>
            <textarea name="content" required><?= esc($news['content']) ?></textarea>

            <label>Category</label>
            <input
                type="text"
                name="category"
                value="<?= esc($news['category'] ?? '') ?>"
            >

            <label>Image URL</label>
            <input
                type="url"
                name="image"
                value="<?= esc($news['image'] ?? '') ?>"
                placeholder="Paste article image URL"
            >

            <button type="submit">Update Article</button>

        </form>

        <a href="/news/manage">← Back to Manage News</a>

    </div>

</div>

</body>
</html>

