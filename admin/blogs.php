<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Blog Posts | Zaayka Admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/blogs.php');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'save') {
        $title   = clean($_POST['title'] ?? '', 150);
        $excerpt = clean($_POST['excerpt'] ?? '', 300);
        $content = trim((string)($_POST['content'] ?? ''));
        $date    = clean($_POST['published_at'] ?? '', 20);
        $dt = DateTime::createFromFormat('Y-m-d\TH:i', $date) ?: new DateTime();
        $photo = save_image_input('photo', 'photo_link', 'blog');
        $back = 'admin/blogs.php?' . ($id ? 'edit=' . $id : 'new=1');

        if ($title === '' || $excerpt === '' || $content === '') {
            set_flash('error', 'Title, summary and content are all required.');
            redirect($back);
        }
        if ($photo['error']) {
            set_flash('error', $photo['error']);
            redirect($back);
        }
        $slug = slugify($title);
        $exists = $pdo->prepare('SELECT id FROM blogs WHERE slug = ? AND id <> ?');
        $exists->execute([$slug, $id]);
        if ($exists->fetch()) $slug .= '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        if ($id) {
            $old = $pdo->prepare('SELECT image FROM blogs WHERE id = ?');
            $old->execute([$id]);
            $oldImage = $old->fetchColumn();
            $pdo->prepare('UPDATE blogs SET title=?, slug=?, excerpt=?, content=?, image=?, published_at=? WHERE id=?')
                ->execute([$title, $slug, $excerpt, $content, $photo['path'] ?? $oldImage, $dt->format('Y-m-d H:i:s'), $id]);
            if ($photo['path']) delete_upload($oldImage);
            set_flash('success', 'Post updated.');
        } else {
            $pdo->prepare('INSERT INTO blogs (title, slug, excerpt, content, image, published_at) VALUES (?,?,?,?,?,?)')
                ->execute([$title, $slug, $excerpt, $content, $photo['path'], $dt->format('Y-m-d H:i:s')]);
            set_flash('success', 'Post published.');
        }
    } elseif ($action === 'delete') {
        $old = $pdo->prepare('SELECT image FROM blogs WHERE id = ?');
        $old->execute([$id]);
        delete_upload($old->fetchColumn());
        $pdo->prepare('DELETE FROM blogs WHERE id = ?')->execute([$id]);
        set_flash('success', 'Post deleted.');
    }
    redirect('admin/blogs.php');
}

$edit = null;
if (!empty($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM blogs WHERE id = ?');
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch() ?: null;
}
$showForm = $edit || isset($_GET['new']);
$posts = $pdo->query('SELECT id, title, slug, excerpt, image, published_at FROM blogs ORDER BY published_at DESC')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<div class="panel-head">
    <div><h1>Blog Posts</h1><p class="page-sub" style="margin:0">Write stories, recipes and news for your customers.</p></div>
    <?php if (!$showForm): ?><a href="<?= url('admin/blogs.php?new=1') ?>" class="btn btn-gold"><?= icon('plus') ?> New Post</a><?php endif; ?>
</div>

<?php if ($showForm): ?>
<form method="post" enctype="multipart/form-data" class="panel admin-section">
    <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="panel-head"><h2><?= $edit ? 'Edit Post' : 'New Post' ?></h2><a href="<?= url('admin/blogs.php') ?>" class="act"><?= icon('x') ?></a></div>
    <div class="admin-grid-2">
        <div>
            <label for="title">Title</label><input id="title" name="title" maxlength="150" required value="<?= e($edit['title'] ?? '') ?>">
            <label for="excerpt" style="margin-top:14px">Short Summary</label><input id="excerpt" name="excerpt" maxlength="300" required value="<?= e($edit['excerpt'] ?? '') ?>">
            <label for="content" style="margin-top:14px">Content</label><textarea id="content" name="content" style="min-height:260px" required><?= e($edit['content'] ?? '') ?></textarea>
            <p class="field-hint">Leave an empty line between paragraphs.</p>
        </div>
        <div>
            <label for="published_at">Publish Date</label>
            <input id="published_at" type="datetime-local" name="published_at" value="<?= e(date('Y-m-d\TH:i', strtotime($edit['published_at'] ?? 'now'))) ?>">
            <label style="margin-top:14px">Cover Photo</label>
            <img id="blogPreview" class="img-preview" src="<?= e(img_url($edit['image'] ?? '')) ?>" alt="">
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-preview="blogPreview" style="margin-top:10px">
            <input type="url" name="photo_link" placeholder="…or paste a picture link" style="margin-top:10px">
        </div>
    </div>
    <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold"><?= icon('check') ?> <?= $edit ? 'Save Changes' : 'Publish Post' ?></button></div>
</form>
<?php endif; ?>

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead><tr><th>Cover</th><th>Title</th><th>Published</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$posts): ?><tr><td colspan="4" class="empty">No posts yet.</td></tr><?php endif; ?>
        <?php foreach ($posts as $p): ?>
            <tr>
                <td><img class="thumb" src="<?= e(img_url($p['image'])) ?>" alt=""></td>
                <td><strong><?= e($p['title']) ?></strong><br><span class="muted text-sm"><?= e($p['excerpt']) ?></span></td>
                <td class="text-sm"><?= e(date('d M Y', strtotime($p['published_at']))) ?><?= strtotime($p['published_at']) > time() ? '<br>' . status_badge('Pending') : '' ?></td>
                <td><div class="row-actions">
                    <a href="<?= url('blog.php?slug=' . urlencode($p['slug'])) ?>" target="_blank" class="act" title="View"><?= icon('eye') ?></a>
                    <a href="<?= url('admin/blogs.php?edit=' . (int)$p['id']) ?>" class="act" title="Edit"><?= icon('edit') ?></a>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this post?"><?= icon('trash') ?></button></form>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
