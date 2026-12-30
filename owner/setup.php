<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
set_private_page_headers();
$errors = [];

try {
    $ownerCount = (int) db()->query('SELECT COUNT(*) FROM owner_users')->fetchColumn();
} catch (PDOException $exception) {
    http_response_code(503);
    exit('The database is not ready. Import database/schema.sql first, then refresh this page.');
}

if ($ownerCount > 0) {
    header('Location: login.php');
    exit;
}

$setupKey = (string) (app_config()['owner_setup_key'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ($setupKey === '' || !hash_equals($setupKey, (string) ($_POST['setup_key'] ?? ''))) {
        $errors[] = 'The setup key is not valid.';
    }
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,80}$/', $username)) {
        $errors[] = 'Use 3–80 letters, numbers, dots, underscores or hyphens for the username.';
    }
    if (strlen($password) < 12) {
        $errors[] = 'Choose a password with at least 12 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'The passwords do not match.';
    }

    if (!$errors) {
        try {
            $insert = db()->prepare('INSERT INTO owner_users (username, password_hash) VALUES (:username, :password_hash)');
            $insert->execute(['username' => $username, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?setup=complete');
            exit;
        } catch (PDOException $exception) {
            $errors[] = 'Owner setup has already completed, or that username is already in use. Reload this page and sign in if an account exists.';
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Set up owner access | Ritzers</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="owner-page"><main class="auth-card"><a class="auth-brand" href="../index.php"><img src="../assets/images/ritzers-logo.png" alt="Ritzers"></a><p class="eyebrow">One-time setup</p><h1>Create owner access</h1><p class="muted">This private area is only for managing client work notes. Nothing entered here appears on the public website.</p>
<?php if ($setupKey === ''): ?><div class="notice error">Owner setup is disabled. Add a long, private <strong>owner_setup_key</strong> in config.local.php first.</div><?php else: ?>
<?php foreach ($errors as $error): ?><div class="notice error"><?= h($error) ?></div><?php endforeach; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><label>One-time setup key<input name="setup_key" type="password" required autocomplete="off"></label><label>Owner username<input name="username" required minlength="3" maxlength="80" autocomplete="username"></label><label>Password (12+ characters)<input name="password" type="password" required minlength="12" autocomplete="new-password"></label><label>Confirm password<input name="confirm_password" type="password" required minlength="12" autocomplete="new-password"></label><button class="button" type="submit">Create owner account <span>↗</span></button></form>
<?php endif; ?><a class="back-link" href="../index.php">← Back to Ritzers</a></main></body></html>
