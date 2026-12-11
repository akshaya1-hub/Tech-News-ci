
<!DOCTYPE html>
<html>
<head>
    <title>Publish News | TechNews</title>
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

    <p>Publish the latest technology updates</p>
</header>

<div class="form-container">

    <div class="form-card">

        <h2>Publish New Article</h2>
        <p>Share an interesting technology update with your readers.</p>

        <form action="/news/save" method="post">
            <?= csrf_field() ?>

            <label>Article Title</label>
            <input type="text" name="title" placeholder="Enter article title" required>

            <label>Article Content</label>
            <textarea name="content" placeholder="Write your article here..." required></textarea>

            <label>Category</label>
            <input type="text" name="category" placeholder="Example: Artificial Intelligence">

            <label>Image URL</label>
            <input type="url" name="image" placeholder="Paste image URL (optional)">

            <button type="submit">Publish Article</button>
        </form>

        <a href="/news/manage">← Back to Manage News</a>

    </div>

</div>

</body>
</html>
