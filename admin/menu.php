<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Menu Items | Zaayka Admin';

function read_dish_form() {
    return [
        'name'         => clean($_POST['name'] ?? '', 120),
        'description'  => clean($_POST['description'] ?? '', 500),
        'price'        => round((float)($_POST['price'] ?? 0), 2),
        'category_id'  => (int)($_POST['category_id'] ?? 0),
        'spice_level'  => max(0, min(3, (int)($_POST['spice_level'] ?? 0))),
        'is_signature' => isset($_POST['is_signature']) ? 1 : 0,
        'is_available' => isset($_POST['is_available']) ? 1 : 0,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/menu.php');
    }
    $action = $_POST['action'] ?? '';
    $itemId = (int)($_POST['item_id'] ?? 0);

    if ($action === 'save') {
        $d = read_dish_form();
        $photo = save_image_input('photo', 'photo_link', 'dish');
        $back = 'admin/menu.php' . ($itemId ? '?edit=' . $itemId : '?new=1');

        if ($d['name'] === '' || $d['price'] <= 0) {
            set_flash('error', 'Dish name and a price greater than zero are required.');
            redirect($back);
        }
        if ($photo['error']) {
            set_flash('error', $photo['error']);
            redirect($back);
        }
        try {
            if ($itemId) {
                $old = $pdo->prepare('SELECT image FROM menu_items WHERE id = ?');
                $old->execute([$itemId]);
                $oldImage = $old->fetchColumn();
                $image = $photo['path'] ?? $oldImage;
                $pdo->prepare('UPDATE menu_items SET category_id=?, name=?, description=?, price=?, spice_level=?, is_signature=?, is_available=?, image=? WHERE id=?')
                    ->execute([$d['category_id'], $d['name'], $d['description'], $d['price'], $d['spice_level'], $d['is_signature'], $d['is_available'], $image, $itemId]);
                if ($photo['path'] && $oldImage !== $photo['path']) delete_upload($oldImage);
                set_flash('success', '"' . $d['name'] . '" was updated.');
            } else {
                $pdo->prepare('INSERT INTO menu_items (category_id, name, description, price, spice_level, is_signature, is_available, image) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$d['category_id'], $d['name'], $d['description'], $d['price'], $d['spice_level'], $d['is_signature'], $d['is_available'], $photo['path']]);
                set_flash('success', '"' . $d['name'] . '" added to the menu.');
            }
        } catch (PDOException $ex) {
            set_flash('error', 'Could not save the dish. Please choose a valid category.');
            redirect($back);
        }

    } elseif ($action === 'toggle' || $action === 'signature') {
        $col = $action === 'toggle' ? 'is_available' : 'is_signature';
        $pdo->prepare("UPDATE menu_items SET $col = 1 - $col WHERE id = ?")->execute([$itemId]);
        if (is_ajax()) json_out(['ok' => true]);
        set_flash('success', 'Dish updated.');

    } elseif ($action === 'delete') {
        $old = $pdo->prepare('SELECT image FROM menu_items WHERE id = ?');
        $old->execute([$itemId]);
        $oldImage = $old->fetchColumn();
        $pdo->prepare('DELETE FROM menu_items WHERE id = ?')->execute([$itemId]);
        delete_upload($oldImage);
        set_flash('success', 'Dish deleted. Past orders keep their record.');
    }
    redirect('admin/menu.php');
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order, name')->fetchAll();

$editItem = null;
$editId = (int)($_GET['edit'] ?? 0);
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = ?');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch() ?: null;
}
$showForm = $editItem || isset($_GET['new']);

$catFilter = (int)($_GET['cat'] ?? 0);
$sql = 'SELECT m.*, c.name AS category,
        (SELECT COALESCE(SUM(quantity),0) FROM order_items WHERE menu_item_id = m.id) AS sold
        FROM menu_items m JOIN categories c ON c.id = m.category_id';
$params = [];
if ($catFilter) { $sql .= ' WHERE m.category_id = ?'; $params[] = $catFilter; }
$sql .= ' ORDER BY c.sort_order, m.name';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<div class="panel-head">
    <div>
        <h1>Menu Items</h1>
        <p class="page-sub" style="margin:0">Add dishes, change prices and photos, or hide items that are sold out.</p>
    </div>
    <?php if (!$showForm): ?><a href="<?= url('admin/menu.php?new=1') ?>" class="btn btn-gold"><?= icon('plus') ?> Add New Dish</a><?php endif; ?>
</div>

<?php if ($showForm): ?>
<div class="panel admin-section">
    <div class="panel-head"><h2><?= $editItem ? 'Edit: ' . e($editItem['name']) : 'Add a New Dish' ?></h2><a href="<?= url('admin/menu.php') ?>" class="act" title="Close"><?= icon('x') ?></a></div>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="item_id" value="<?= (int)($editItem['id'] ?? 0) ?>">
        <div class="admin-grid-2">
            <div class="form-grid">
                <div class="full"><label for="name">Dish Name</label><input id="name" name="name" required maxlength="120" value="<?= e($editItem['name'] ?? '') ?>"></div>
                <div>
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= ($editItem && (int)$editItem['category_id'] === (int)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label for="price">Price (PKR)</label><input id="price" type="number" min="1" step="1" name="price" required value="<?= e($editItem ? (float)$editItem['price'] : '') ?>"></div>
                <div class="full"><label for="description">Description</label><textarea id="description" name="description" maxlength="500"><?= e($editItem['description'] ?? '') ?></textarea></div>
                <div>
                    <label for="spice_level">Spice Level</label>
                    <select id="spice_level" name="spice_level">
                        <?php foreach (['Not spicy', 'Mild', 'Medium', 'Spicy'] as $lvl => $lbl): ?>
                            <option value="<?= $lvl ?>" <?= (int)($editItem['spice_level'] ?? 0) === $lvl ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Options</label>
                    <div class="check-row" style="padding-top:10px">
                        <label><input type="checkbox" name="is_available" <?= (!$editItem || $editItem['is_available']) ? 'checked' : '' ?>> Available</label>
                        <label><input type="checkbox" name="is_signature" <?= ($editItem && $editItem['is_signature']) ? 'checked' : '' ?>> Chef's Special (homepage)</label>
                    </div>
                </div>
            </div>
            <div>
                <label>Dish Photo</label>
                <img id="dishPreview" class="img-preview" src="<?= e(img_url($editItem['image'] ?? '')) ?>" alt="">
                <div style="margin-top:14px">
                    <label for="photo" class="text-sm">Upload from your computer (JPG, PNG, WEBP – max 4 MB)</label>
                    <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-preview="dishPreview">
                </div>
                <div style="margin-top:12px">
                    <label for="photo_link" class="text-sm">…or paste a direct picture link</label>
                    <input id="photo_link" type="url" name="photo_link" placeholder="https://example.com/karahi.jpg">
                </div>
                <p class="field-hint"><?= $editItem ? 'Leave both empty to keep the current photo.' : 'Tip: use a landscape photo (4:3) for the best look.' ?></p>
            </div>
        </div>
        <div class="form-actions" style="justify-content:flex-start">
            <button type="submit" class="btn btn-gold"><?= icon('check') ?> <?= $editItem ? 'Save Changes' : 'Add Dish' ?></button>
            <a href="<?= url('admin/menu.php') ?>" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="toolbar">
    <div class="tabs">
        <a href="<?= url('admin/menu.php') ?>" class="<?= !$catFilter ? 'active' : '' ?>">All</a>
        <?php foreach ($categories as $c): ?>
            <a href="<?= url('admin/menu.php?cat=' . (int)$c['id']) ?>" class="<?= $catFilter === (int)$c['id'] ? 'active' : '' ?>"><?= e($c['name']) ?></a>
        <?php endforeach; ?>
    </div>
    <div class="search-box" style="margin-left:auto"><?= icon('search') ?><input type="search" placeholder="Search dishes" data-table-search="#dishTable"></div>
</div>

<div class="table-wrap panel" style="padding:0" id="dishTable">
    <table>
        <thead><tr><th>Photo</th><th>Dish</th><th>Category</th><th>Price</th><th>Sold</th><th>Available</th><th>Special</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$items): ?><tr><td colspan="8" class="empty">No dishes yet. Click “Add New Dish”.</td></tr><?php endif; ?>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><img class="thumb" src="<?= e(img_url($it['image'])) ?>" alt=""></td>
                <td><strong><?= e($it['name']) ?></strong><br><span class="muted text-sm"><?= spice_icons($it['spice_level']) ?: 'Not spicy' ?></span></td>
                <td><?= e($it['category']) ?></td>
                <td><?= price($it['price']) ?></td>
                <td><?= (int)$it['sold'] ?></td>
                <td>
                    <form method="post" class="ajax-toggle">
                        <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                        <label class="switch" title="Show / hide on menu"><input type="checkbox" <?= $it['is_available'] ? 'checked' : '' ?> onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()"><span></span></label>
                    </form>
                </td>
                <td>
                    <form method="post" class="ajax-toggle">
                        <?= csrf_field() ?><input type="hidden" name="action" value="signature"><input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                        <label class="switch" title="Show on homepage"><input type="checkbox" <?= $it['is_signature'] ? 'checked' : '' ?> onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()"><span></span></label>
                    </form>
                </td>
                <td>
                    <div class="row-actions">
                        <a href="<?= url('admin/menu.php?edit=' . (int)$it['id']) ?>" class="act" title="Edit"><?= icon('edit') ?></a>
                        <form method="post">
                            <?= csrf_field() ?><input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                            <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete “<?= e($it['name']) ?>” from the menu?"><?= icon('trash') ?></button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
// Toggle switches save instantly without reloading the page
document.querySelectorAll('.ajax-toggle').forEach(function (f) {
    f.addEventListener('submit', function (e) {
        if (!window.fetch) return;
        e.preventDefault();
        var fd = new FormData(f); fd.append('ajax', '1');
        fetch(location.pathname, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function () { window.zToast && zToast('Saved', 'success'); })
            .catch(function () { f.submit(); });
    });
});
</script>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
