<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Categories | Zaayka Admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/categories.php');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $name = clean($_POST['name'] ?? '', 80);
    $sort = (int)($_POST['sort_order'] ?? 0);

    if ($action === 'add' || $action === 'update') {
        if ($name === '') {
            set_flash('error', 'Please enter a category name.');
            redirect('admin/categories.php');
        }
        $slug = slugify($name);
        try {
            if ($action === 'add') {
                $pdo->prepare('INSERT INTO categories (name, slug, sort_order) VALUES (?,?,?)')->execute([$name, $slug, $sort]);
                set_flash('success', 'Category "' . $name . '" added.');
            } else {
                $pdo->prepare('UPDATE categories SET name = ?, slug = ?, sort_order = ? WHERE id = ?')->execute([$name, $slug, $sort, $id]);
                set_flash('success', 'Category updated.');
            }
        } catch (PDOException $ex) {
            set_flash('error', 'A category with a similar name already exists.');
        }
    } elseif ($action === 'delete') {
        $count = $pdo->prepare('SELECT COUNT(*) FROM menu_items WHERE category_id = ?');
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            set_flash('error', 'This category still has dishes. Move or delete them first.');
        } else {
            $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
            set_flash('success', 'Category deleted.');
        }
    }
    redirect('admin/categories.php');
}

$cats = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM menu_items WHERE category_id = c.id) AS dishes FROM categories c ORDER BY sort_order, name')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Menu Categories</h1>
<p class="page-sub">Categories appear as filter buttons on the menu page, in the order below.</p>

<div class="admin-grid-2">
    <div class="table-wrap panel" style="padding:0">
        <table>
            <thead><tr><th>Order</th><th>Name</th><th>Dishes</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
                <tr>
                    <form method="post">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <td style="width:90px"><input type="number" name="sort_order" value="<?= (int)$c['sort_order'] ?>" style="padding:8px"></td>
                        <td><input name="name" value="<?= e($c['name']) ?>" style="padding:8px" required></td>
                        <td><a href="<?= url('admin/menu.php?cat=' . (int)$c['id']) ?>" class="text-gold"><?= (int)$c['dishes'] ?></a></td>
                        <td><div class="row-actions">
                            <button name="action" value="update" class="act ok" title="Save"><?= icon('check') ?></button>
                            <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this category?"><?= icon('trash') ?></button>
                        </div></td>
                    </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <form method="post" class="panel">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <h2 style="margin-bottom:16px">Add Category</h2>
        <label for="name">Name</label><input id="name" name="name" placeholder="e.g. Breakfast" required>
        <label for="sort_order" style="margin-top:14px">Position</label><input id="sort_order" type="number" name="sort_order" value="<?= count($cats) + 1 ?>">
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold"><?= icon('plus') ?> Add Category</button></div>
    </form>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
