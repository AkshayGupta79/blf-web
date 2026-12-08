<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';
$edit_item = null;
$upload_dir = '../assets/uploads/blog/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    // Handle image upload
    $image_url = $_POST['existing_image'] ?? '';
    if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowed)) {
            $filename = 'blog_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . $filename)) {
                $image_url = 'assets/uploads/blog/' . $filename;
            }
        }
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare('INSERT INTO blogs (title, category, excerpt, content, image_url, published_date) VALUES (?,?,?,?,?,?)');
        $stmt->execute([
            trim($_POST['title']),
            trim($_POST['category']),
            trim($_POST['excerpt']),
            trim($_POST['content']),
            $image_url,
            $_POST['published_date'] ?: date('Y-m-d')
        ]);
        $msg = 'Blog post added successfully!';
        $msg_type = 'success';
    }

    if ($action === 'edit') {
        $stmt = $pdo->prepare('UPDATE blogs SET title=?, category=?, excerpt=?, content=?, image_url=?, published_date=? WHERE id=?');
        $stmt->execute([
            trim($_POST['title']),
            trim($_POST['category']),
            trim($_POST['excerpt']),
            trim($_POST['content']),
            $image_url,
            $_POST['published_date'] ?: date('Y-m-d'),
            (int)$_POST['id']
        ]);
        $msg = 'Blog post updated successfully!';
        $msg_type = 'success';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM blogs WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $msg = 'Blog post deleted.';
        $msg_type = 'success';
    }
}

if (isset($_GET['edit']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM blogs WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM blogs ORDER BY published_date DESC, id DESC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Blogs</h1>
    <p>Manage blog articles</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? 'Edit Blog Post' : 'Add New Blog Post' ?></h2>
        <?php if ($edit_item): ?>
            <a href="blogs.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $edit_item ? 'edit' : 'add' ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_item['image_url'] ?? '') ?>">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group" style="flex:2">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($edit_item['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($edit_item['category'] ?? '') ?>" placeholder="e.g. Business, Networking">
                </div>
                <div class="form-group">
                    <label>Published Date</label>
                    <input type="date" name="published_date" class="form-control" value="<?= htmlspecialchars($edit_item['published_date'] ?? date('Y-m-d')) ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Blog Image Upload</label>
                <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>
            <?php if (!empty($edit_item['image_url'])): ?>
                <div class="form-group">
                    <label style="display:block">Current Blog Image Preview</label>
                    <img src="<?= htmlspecialchars(resolve_image_url($edit_item['image_url'], '../')) ?>" class="image-preview" alt="Current blog image" style="max-height: 120px; border-radius: var(--radius-sm); border: 1px solid var(--line); margin-top: 6px;">
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label>Excerpt</label>
                <textarea name="excerpt" class="form-control" rows="2" placeholder="Short summary for listing pages"><?= htmlspecialchars($edit_item['excerpt'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" class="form-control" rows="10" placeholder="Full blog post content (HTML allowed)"><?= htmlspecialchars($edit_item['content'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary"><?= $edit_item ? '✓ Update Post' : '+ Add Post' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>All Blog Posts (<?= count($items) ?>)</h2></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Title</th><th>Category</th><th>Excerpt</th><th>Published</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="text-center text-muted" style="padding:32px">No blog posts found.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><strong><?= htmlspecialchars($item['title']) ?></strong></td>
                            <td><span class="badge badge-yellow"><?= htmlspecialchars($item['category']) ?></span></td>
                            <td class="truncate"><?= htmlspecialchars($item['excerpt']) ?></td>
                            <td><?= htmlspecialchars($item['published_date']) ?></td>
                            <td class="actions">
                                <a href="blogs.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this post?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
