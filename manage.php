
<!DOCTYPE html>
<html>
<head>
    <title>Manage News | TechNews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<header>
    <nav class="navbar">
        <h1>TechNews Admin</h1>

        <div class="nav-links">
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/news">Homepage</a>
            <a href="/logout">Logout</a>
        </div>
    </nav>
    <p>Manage your technology articles</p>
</header>

<div class="container">

    <h2>Manage News Articles</h2>
    <p>View, edit and delete published articles.</p>

    <a class="primary-link" href="/news/add">+ Add New Article</a>

    <div class="table-wrapper">

        <?php if (!empty($news)): ?>

        <table class="news-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($news as $item): ?>
                <tr>
                    <td><?= esc($item['id']) ?></td>
                    <td><?= esc($item['title']) ?></td>
                    <td><?= esc($item['category']) ?></td>
                    <td class="action-buttons">
                        <a class="edit-btn" href="/news/edit/<?= esc($item['id']) ?>">Edit</a>

                        <form action="/news/delete/<?= esc($item['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button class="delete-btn" type="submit"
                                onclick="return confirm('Delete this article?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php else: ?>

            <p>No articles found. Add your first article!</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
