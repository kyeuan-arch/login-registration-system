<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/layout.php';

if (!is_logged_in()) {
    flash('error', 'Please log in to view that page.');
    redirect('login.php');
}

$user = $_SESSION['user'];
render_header('Dashboard', 'hello.exe', 'You\'re in, ' . $user['username'] . '!', 'Access granted. The cats approve. 🐾', 'status: logged in', 'yay!');
?>
<div class="info">
    <p><span>Username</span><strong><?= e($user['username']) ?></strong></p>
    <p><span>Email</span><strong><?= e($user['email']) ?></strong></p>
</div>

<form method="post" action="logout.php" class="actions">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <button type="submit" class="btn">Log out</button>
</form>
<?php render_footer();
