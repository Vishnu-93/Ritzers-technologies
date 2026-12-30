<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
set_private_page_headers();
if (!empty($_SESSION['owner_id'])) {
    header('Location: dashboard.php');
    exit;
}
$errors = [];
$now = time();
$attempts = array_values(array_filter($_SESSION['login_attempts'] ?? [], static fn ($time) => $time > $now - 600));
$_SESSION['login_attempts'] = $attempts;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (count($attempts) >= 5) {
        $errors[] = 'Too many attempts. Wait ten minutes before trying again.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $query = db()->prepare('SELECT id, username, password_hash FROM owner_users WHERE username = :username LIMIT 1');
        $query->execute(['username' => $username]);
        $owner = $query->fetch();
        if ($owner && password_verify($password, $owner['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['owner_id'] = (int) $owner['id'];
            $_SESSION['owner_username'] = $owner['username'];
            unset($_SESSION['login_attempts']);
            header('Location: dashboard.php');
            exit;
        }
        $_SESSION['login_attempts'][] = $now;
        $errors[] = 'The username or password was not recognised.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Owner sign in | Ritzers</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="owner-page"><main class="auth-card"><a class="auth-brand" href="../index.php"><img src="../assets/images/ritzers-logo.png" alt="Ritzers"></a><p class="eyebrow">Private owner area</p><h1>Sign in</h1><p class="muted">Client project notes are private and visible only after owner sign-in.</p>
<?php if (isset($_GET['setup'])): ?><div class="notice success">Owner account created. Sign in to continue.</div><?php endif; ?>
<?php foreach ($errors as $error): ?><div class="notice error"><?= h($error) ?></div><?php endforeach; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input name="password" type="password" required autocomplete="current-password"></label><button class="button" type="submit">Sign in <span>↗</span></button></form><a class="back-link" href="../index.php">← Back to Ritzers</a></main></body></html>
