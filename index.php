<?php
require 'common.php';
if (!load_users()) { header('Location: setup.php'); exit; }
if (!empty($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $users = load_users();
    if (isset($users[$user]) && password_verify($pass, $users[$user])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        header('Location: dashboard.php'); exit;
    }
    $error = 'Benutzername oder Passwort falsch.';
}
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title><style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh;background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);color:#fff;display:flex;align-items:center;justify-content:center;padding:24px}
.card{max-width:420px;width:100%;background:rgba(255,255,255,.08);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.18);border-radius:24px;padding:40px;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,.35)}
h1{font-size:32px;margin-bottom:8px} p{color:rgba(255,255,255,.85);margin-bottom:24px;line-height:1.5}
input{width:100%;padding:14px 16px;margin-bottom:14px;border-radius:12px;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.1);color:#fff;font-size:16px}
input::placeholder{color:rgba(255,255,255,.55)}
button,.btn{display:inline-block;width:100%;padding:14px;border:0;border-radius:999px;background:linear-gradient(135deg,#00c6ff,#0072ff);color:#fff;font-weight:600;font-size:16px;cursor:pointer;text-decoration:none}
.error{background:rgba(255,80,80,.2);border:1px solid rgba(255,80,80,.5);padding:12px;border-radius:12px;margin-bottom:16px}
.diamond{font-size:48px;margin-bottom:12px}
</style></head><body>
<main class="card"><div class="diamond">💎</div><h1>Willkommen</h1>
<p>Melde dich an, um in den geschützten Bereich zu kommen.</p>
<?php if (isset($_GET['created'])): ?><p>✅ Konto erstellt – jetzt einloggen.</p><?php endif; ?>
<?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>">
<input name="username" placeholder="Benutzername" required autocomplete="username">
<input type="password" name="password" placeholder="Passwort" required autocomplete="current-password">
<button type="submit">Einloggen</button>
</form></main></body></html>
