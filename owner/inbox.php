<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
set_private_page_headers();
require_owner();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        $_SESSION['flash'] = 'That enquiry could not be found.';
    } elseif ($action === 'mark_read' || $action === 'mark_unread') {
        $readAt = $action === 'mark_read' ? date('Y-m-d H:i:s') : null;
        $update = db()->prepare('UPDATE contact_messages SET read_at = :read_at WHERE id = :id');
        $update->execute(['read_at' => $readAt, 'id' => $id]);
        $_SESSION['flash'] = $action === 'mark_read' ? 'Enquiry marked as read.' : 'Enquiry marked as unread.';
    } elseif ($action === 'delete') {
        $delete = db()->prepare('DELETE FROM contact_messages WHERE id = :id');
        $delete->execute(['id' => $id]);
        $_SESSION['flash'] = 'Enquiry deleted.';
    } else {
        $_SESSION['flash'] = 'That action is not available.';
    }
    header('Location: inbox.php');
    exit;
}

$notice = (string) ($_SESSION['flash'] ?? '');
unset($_SESSION['flash']);
$messages = db()->query('SELECT id, name, email, service, message, read_at, created_at FROM contact_messages ORDER BY created_at DESC, id DESC')->fetchAll();
$unreadCount = count(array_filter($messages, static fn (array $message): bool => $message['read_at'] === null));
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Customer enquiries | Ritzers owner</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="stylesheet" href="../assets/css/inbox.css">
</head>
<body>
<header class="admin-header"><div class="admin-shell admin-header-inner"><a class="admin-brand" href="../index.php"><img src="../assets/images/ritzers-logo.png" alt="Ritzers"></a><div class="admin-actions"><a href="dashboard.php">Client work</a><span>Signed in as <strong><?= h($_SESSION['owner_username'] ?? 'owner') ?></strong></span><form method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button class="button-quiet" type="submit">Sign out</button></form></div></div></header>
<main class="admin-shell inbox-page">
  <div class="inbox-title"><div><p class="eyebrow">Owner workspace</p><h1>Customer enquiries</h1><p>Messages sent through the public website stay private here.</p></div><span class="inbox-count"><?= $unreadCount ?> unread</span></div>
  <?php if ($notice !== ''): ?><div class="notice success"><?= h($notice) ?></div><?php endif; ?>
  <?php if (!$messages): ?>
    <div class="inbox-empty"><h2>No enquiries yet</h2><p>When someone contacts Ritzers through the homepage form, their message will appear here.</p></div>
  <?php else: ?>
    <div class="inbox-list">
      <?php foreach ($messages as $message): ?>
        <article class="inbox-message<?= $message['read_at'] === null ? ' is-unread' : '' ?>">
          <div class="inbox-message-head"><div><p class="inbox-service"><?= h($message['service']) ?><?= $message['read_at'] === null ? ' · NEW' : '' ?></p><h2><?= h($message['name']) ?></h2><a class="inbox-email" href="mailto:<?= h($message['email']) ?>?subject=<?= rawurlencode('Re: your Ritzers enquiry') ?>"><?= h($message['email']) ?></a></div><time datetime="<?= h(date(DATE_ATOM, strtotime($message['created_at']))) ?>"><?= h(date('M j, Y · g:i a', strtotime($message['created_at']))) ?></time></div>
          <p class="inbox-body"><?= nl2br(h($message['message'])) ?></p>
          <div class="inbox-actions"><a class="inbox-reply" href="mailto:<?= h($message['email']) ?>?subject=<?= rawurlencode('Re: your Ritzers enquiry') ?>">Reply by email ↗</a><form method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $message['id'] ?>"><input type="hidden" name="action" value="<?= $message['read_at'] === null ? 'mark_read' : 'mark_unread' ?>"><button class="inbox-secondary" type="submit">Mark <?= $message['read_at'] === null ? 'read' : 'unread' ?></button></form><form method="post" onsubmit="return confirm('Delete this enquiry?')"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $message['id'] ?>"><input type="hidden" name="action" value="delete"><button class="inbox-delete" type="submit">Delete</button></form></div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
