<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Gallery | Zaayka Admin';
$categories = ['food' => 'Food', 'bbq' => 'BBQ', 'interior' => 'Restaurant', 'events' => 'Events', 'catering' => 'Catering'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/gallery.php');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title = clean($_POST['title'] ?? '', 120);
        $cat = array_key_exists($_POST['category'] ?? '', $categories) ? $_POST['category'] : 'food';
        $photo = save_image_input('photo', 'photo_link', 'gallery');
        if ($title === '') {
            set_flash('error', 'Please enter a caption.');
        } elseif ($photo['error']) {
            set_flash('error', $photo['error']);
        } elseif (!$photo['path']) {
            set_flash('error', 'Please choose a photo or paste a picture link.');
        } else {
            $pdo->prepare('INSERT INTO gallery (category, title, image) VALUES (?,?,?)')->execute([$cat, $title, $photo['path']]);
            set_flash('success', 'Photo added to the gallery.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $img = $pdo->prepare('SELECT image FROM gallery WHERE id = ?');
        $img->execute([$id]);
        delete_upload($img->fetchColumn());
        $pdo->prepare('DELETE FROM gallery WHERE id = ?')->execute([$id]);
        set_flash('success', 'Photo removed.');
    }
    redirect('admin/gallery.php');
}

$photos = $pdo->query('SELECT * FROM gallery ORDER BY id DESC')->fetchAll();
include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Gallery</h1>
<p class="page-sub">Photos shown on the public Gallery page.</p>

<div class="admin-grid-2">
    <div class="panel">
        <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px">
            <?php if (!$photos): ?><p class="muted">No photos yet.</p><?php endif; ?>
            <?php foreach ($photos as $p): ?>
                <div class="food-card" style="border-radius:12px">
                    <div class="food-img" style="aspect-ratio:1"><img src="<?= e(img_url($p['image'])) ?>" alt=""></div>
                    <div style="padding:12px;display:flex;justify-content:space-between;gap:8px;align-items:center">
                        <div style="min-width:0"><strong class="text-sm" style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($p['title']) ?></strong><span class="muted text-sm"><?= e($categories[$p['category']] ?? $p['category']) ?></span></div>
                        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button name="action" value="delete" class="act danger" data-confirm="Remove this photo?"><?= icon('trash') ?></button></form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <form method="post" enctype="multipart/form-data" class="panel">
        <?= csrf_field() ?><input type="hidden" name="action" value="add">
        <h2 style="margin-bottom:16px">Add a Photo</h2>
        <img id="galPreview" class="img-preview" style="display:none" alt="">
        <label for="photo" style="margin-top:10px">Upload photo</label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-preview="galPreview">
        <label for="photo_link" style="margin-top:12px">…or paste a picture link</label><input id="photo_link" type="url" name="photo_link" placeholder="https://...">
        <label for="title" style="margin-top:14px">Caption</label><input id="title" name="title" maxlength="120" required>
        <label for="category" style="margin-top:14px">Category</label>
        <select id="category" name="category"><?php foreach ($categories as $k => $l): ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach; ?></select>
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold"><?= icon('plus') ?> Add Photo</button></div>
    </form>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
