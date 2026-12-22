<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Messages | Zaayka Admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/messages.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
        set_flash('success', 'Message deleted.');
    } elseif ($action === 'read' || $action === 'unread') {
        $pdo->prepare('UPDATE contact_messages SET is_read = ? WHERE id = ?')->execute([$action === 'read' ? 1 : 0, $id]);
        set_flash('success', 'Message marked as ' . $action . '.');
    } elseif ($action === 'read_all') {
        $pdo->exec('UPDATE contact_messages SET is_read = 1');
        set_flash('success', 'All messages marked as read.');
    }
    redirect('admin/messages.php');
}

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY is_read, created_at DESC LIMIT 200')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<div class="panel-head">
    <div><h1>Messages</h1><p class="page-sub" style="margin:0">Messages sent from the Contact page.</p></div>
    <form method="post"><?= csrf_field() ?><button name="action" value="read_all" class="btn btn-small btn-outline"><?= icon('check') ?> Mark all read</button></form>
</div>

<?php if (!$messages): ?><div class="panel empty">No messages yet.</div><?php endif; ?>
<?php foreach ($messages as $m): ?>
    <div class="panel" style="<?= $m['is_read'] ? 'opacity:.75' : 'border-color:var(--line-strong)' ?>">
        <div class="panel-head" style="margin-bottom:10px">
            <div>
                <?php if (!$m['is_read']): ?><span class="status status-amber">New</span><?php endif; ?>
                <h2 style="display:inline;margin-left:6px;font-size:1.15rem"><?= e($m['subject']) ?></h2>
                <p class="muted text-sm" style="margin-top:4px"><?= e($m['name']) ?> · <a href="mailto:<?= e($m['email']) ?>" class="text-gold"><?= e($m['email']) ?></a> · <a href="tel:<?= e($m['phone']) ?>"><?= e($m['phone']) ?></a> · <?= e(time_ago($m['created_at'])) ?></p>
            </div>
            <form method="post" class="row-actions">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <a class="act" title="Reply by email" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . $m['subject']) ?>"><?= icon('mail') ?></a>
                <button name="action" value="<?= $m['is_read'] ? 'unread' : 'read' ?>" class="act ok" title="Mark as <?= $m['is_read'] ? 'unread' : 'read' ?>"><?= icon($m['is_read'] ? 'eye-off' : 'check') ?></button>
                <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this message?"><?= icon('trash') ?></button>
            </form>
        </div>
        <p style="white-space:pre-line;color:var(--text)"><?= e($m['message']) ?></p>
    </div>
<?php endforeach; ?>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
