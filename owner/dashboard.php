<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
set_private_page_headers();
require_owner();
$errors = [];
$notice = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            $errors[] = 'That work entry could not be found.';
        } else {
            $delete = db()->prepare('DELETE FROM private_client_work WHERE id = :id');
            $delete->execute(['id' => $id]);
            $_SESSION['flash'] = 'Private work entry deleted.';
            header('Location: dashboard.php');
            exit;
        }
    } elseif ($action === 'add') {
        $client = trim((string) ($_POST['client_name'] ?? ''));
        $title = trim((string) ($_POST['project_title'] ?? ''));
        $service = trim((string) ($_POST['service'] ?? ''));
        $summary = trim((string) ($_POST['summary'] ?? ''));
        $notes = trim((string) ($_POST['private_notes'] ?? ''));
        $completedOn = trim((string) ($_POST['completed_on'] ?? ''));

        if ($client === '' || strlen($client) > 160) $errors[] = 'Client name is required (up to 160 characters).';
        if ($title === '' || strlen($title) > 180) $errors[] = 'Project title is required (up to 180 characters).';
        if ($service === '' || strlen($service) > 120) $errors[] = 'Service is required (up to 120 characters).';
        if ($summary === '') $errors[] = 'Add a short private summary of the work.';
        if (strlen($summary) > 10000 || strlen($notes) > 20000) $errors[] = 'The summary or private notes are too long.';
        if ($completedOn !== '') {
            $date = DateTime::createFromFormat('!Y-m-d', $completedOn);
            if (!$date || $date->format('Y-m-d') !== $completedOn) $errors[] = 'Enter a valid completion date.';
        }

        if (!$errors) {
            $insert = db()->prepare('INSERT INTO private_client_work (client_name, project_title, service, summary, private_notes, completed_on) VALUES (:client, :title, :service, :summary, :notes, :completed_on)');
            $insert->execute([
                'client' => $client,
                'title' => $title,
                'service' => $service,
                'summary' => $summary,
                'notes' => $notes !== '' ? $notes : null,
                'completed_on' => $completedOn !== '' ? $completedOn : null,
            ]);
            $_SESSION['flash'] = 'Private work entry saved. It is not shown on the public website.';
            header('Location: dashboard.php');
            exit;
        }
    } else {
        $errors[] = 'That action is not available.';
    }
}

$entries = db()->query('SELECT id, client_name, project_title, service, summary, private_notes, completed_on, created_at FROM private_client_work ORDER BY created_at DESC, id DESC')->fetchAll();
$unreadMessages = (int) db()->query('SELECT COUNT(*) FROM contact_messages WHERE read_at IS NULL')->fetchColumn();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Private client work | Ritzers</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body>
<header class="admin-header"><div class="admin-shell admin-header-inner"><a class="admin-brand" href="../index.php"><img src="../assets/images/ritzers-logo.png" alt="Ritzers"></a><div class="admin-actions"><a href="inbox.php">Enquiries<?= $unreadMessages > 0 ? ' (' . $unreadMessages . ')' : '' ?></a><span>Signed in as <strong><?= h($_SESSION['owner_username'] ?? 'owner') ?></strong></span><form method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button class="button-quiet" type="submit">Sign out</button></form></div></div></header>
<main class="admin-shell dashboard"><div class="dashboard-title"><div><p class="eyebrow">Owner workspace</p><h1>Client work</h1><p>Keep a private record of work completed for other clients.</p></div><span class="private-badge">Owner only · never public</span></div>
<?php if ($notice !== ''): ?><div class="notice success"><?= h($notice) ?></div><?php endif; ?><?php foreach ($errors as $error): ?><div class="notice error"><?= h($error) ?></div><?php endforeach; ?>
<div class="dashboard-grid"><section class="panel"><h2>Add a work entry</h2><p class="panel-intro">These details are stored privately and appear only in this signed-in owner area.</p><form method="post" class="work-form"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="add"><label>Client name<input name="client_name" required maxlength="160" value="<?= h($_POST['client_name'] ?? '') ?>"></label><label>Project title<input name="project_title" required maxlength="180" value="<?= h($_POST['project_title'] ?? '') ?>"></label><label>Service<input name="service" required maxlength="120" placeholder="Website, branding, social media…" value="<?= h($_POST['service'] ?? '') ?>"></label><label>Short summary<textarea name="summary" rows="4" required maxlength="10000"><?= h($_POST['summary'] ?? '') ?></textarea></label><label>Private notes (optional)<textarea name="private_notes" rows="4" maxlength="20000"><?= h($_POST['private_notes'] ?? '') ?></textarea></label><label>Completion date (optional)<input name="completed_on" type="date" value="<?= h($_POST['completed_on'] ?? '') ?>"></label><button class="button" type="submit">Save privately <span>↗</span></button></form></section>
<section class="panel"><h2>Saved work <span>(<?= count($entries) ?>)</span></h2><p class="panel-intro">Only your owner account can view, add or remove these records.</p><?php if (!$entries): ?><div class="empty-state">No client work saved yet. Add the first entry using the form.</div><?php else: ?><div class="entry-list"><?php foreach ($entries as $entry): ?><article class="entry"><div class="entry-head"><div><h3><?= h($entry['project_title']) ?></h3><p class="entry-client"><?= h($entry['client_name']) ?></p></div><form class="delete-form" method="post" onsubmit="return confirm('Delete this private work entry?')"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $entry['id'] ?>"><button class="delete-button" type="submit">Delete</button></form></div><p class="entry-meta"><?= h($entry['service']) ?><?= $entry['completed_on'] ? ' · Completed ' . h($entry['completed_on']) : '' ?></p><p class="entry-summary"><?= h($entry['summary']) ?></p><?php if ($entry['private_notes']): ?><div class="entry-notes"><strong>Private notes</strong><?= nl2br(h($entry['private_notes'])) ?></div><?php endif; ?></article><?php endforeach; ?></div><?php endif; ?><p class="fine-print">Private client records are not included on the public Ritzers homepage.</p></section></div></main></body></html>
