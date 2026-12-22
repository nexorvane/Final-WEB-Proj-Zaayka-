<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Branches | Zaayka Admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/branches.php');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'save') {
        $f = [
            clean($_POST['name'] ?? '', 120), clean($_POST['city'] ?? '', 80), clean($_POST['address'] ?? '', 255),
            clean($_POST['phone'] ?? '', 20), clean($_POST['opening_hours'] ?? '', 120), clean($_POST['map_url'] ?? '', 500),
            isset($_POST['is_active']) ? 1 : 0,
        ];
        if ($f[0] === '' || $f[1] === '' || $f[2] === '') {
            set_flash('error', 'Name, city and address are required.');
            redirect('admin/branches.php' . ($id ? '?edit=' . $id : '?new=1'));
        }
        if ($f[5] !== '' && !preg_match('#^https?://#i', $f[5])) $f[5] = '';
        if ($f[5] === '') $f[5] = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($f[2]);
        if ($id) {
            $f[] = $id;
            $pdo->prepare('UPDATE branches SET name=?, city=?, address=?, phone=?, opening_hours=?, map_url=?, is_active=? WHERE id=?')->execute($f);
            set_flash('success', 'Branch updated.');
        } else {
            $pdo->prepare('INSERT INTO branches (name, city, address, phone, opening_hours, map_url, is_active) VALUES (?,?,?,?,?,?,?)')->execute($f);
            set_flash('success', 'Branch added.');
        }
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM branches WHERE id = ?')->execute([$id]);
        set_flash('success', 'Branch deleted.');
    }
    redirect('admin/branches.php');
}

$edit = null;
if (!empty($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM branches WHERE id = ?');
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch() ?: null;
}
$showForm = $edit || isset($_GET['new']);
$branches = $pdo->query('SELECT * FROM branches ORDER BY city, name')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<div class="panel-head">
    <div><h1>Branches</h1><p class="page-sub" style="margin:0">Locations shown on the public Locations page, with a live map.</p></div>
    <?php if (!$showForm): ?><a href="<?= url('admin/branches.php?new=1') ?>" class="btn btn-gold"><?= icon('plus') ?> Add Branch</a><?php endif; ?>
</div>

<?php if ($showForm): ?>
<form method="post" class="panel admin-section">
    <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="panel-head"><h2><?= $edit ? 'Edit Branch' : 'New Branch' ?></h2><a href="<?= url('admin/branches.php') ?>" class="act"><?= icon('x') ?></a></div>
    <div class="form-grid">
        <div><label for="name">Branch Name</label><input id="name" name="name" required value="<?= e($edit['name'] ?? '') ?>" placeholder="e.g. Gulberg Branch"></div>
        <div><label for="city">City</label><input id="city" name="city" required value="<?= e($edit['city'] ?? 'Lahore') ?>"></div>
        <div class="full"><label for="address">Full Address</label><input id="address" name="address" required value="<?= e($edit['address'] ?? '') ?>"></div>
        <div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
        <div><label for="opening_hours">Opening Hours</label><input id="opening_hours" name="opening_hours" value="<?= e($edit['opening_hours'] ?? '12:00 PM - 11:00 PM') ?>"></div>
        <div class="full"><label for="map_url">Google Maps Link <span class="muted">(optional)</span></label><input id="map_url" type="url" name="map_url" value="<?= e($edit['map_url'] ?? '') ?>" placeholder="Leave empty to create one from the address"></div>
        <div class="full check-row"><label><input type="checkbox" name="is_active" <?= (!$edit || $edit['is_active']) ? 'checked' : '' ?>> Show on website</label></div>
    </div>
    <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold"><?= icon('check') ?> Save Branch</button></div>
</form>
<?php endif; ?>

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead><tr><th>Branch</th><th>Address</th><th>Phone</th><th>Hours</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$branches): ?><tr><td colspan="6" class="empty">No branches yet.</td></tr><?php endif; ?>
        <?php foreach ($branches as $b): ?>
            <tr>
                <td><strong><?= e($b['name']) ?></strong><br><span class="muted text-sm"><?= e($b['city']) ?></span></td>
                <td class="text-sm"><?= e($b['address']) ?></td>
                <td><?= e($b['phone']) ?></td>
                <td class="text-sm"><?= e($b['opening_hours']) ?></td>
                <td><?= $b['is_active'] ? status_badge('Approved') : '<span class="status status-grey">Hidden</span>' ?></td>
                <td><div class="row-actions">
                    <a href="<?= url('admin/branches.php?edit=' . (int)$b['id']) ?>" class="act" title="Edit"><?= icon('edit') ?></a>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this branch?"><?= icon('trash') ?></button></form>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
