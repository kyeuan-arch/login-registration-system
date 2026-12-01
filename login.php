<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/users.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/layout.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
// Pre-fill the email right after registering.
$oldEmail = $_SESSION['last_email'] ?? '';
unset($_SESSION['last_email']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(clean('email'));
    $password = (string) ($_POST['password'] ?? '');
    $oldEmail = $email;

    if (!csrf_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        if ($err = validate_email($email)) $errors['email'] = $err;
        if ($password === '')              $errors['password'] = 'Password is required.';

        if (!$errors) {
            $user = find_user($email);
            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true); // protect against session fixation
                $_SESSION['user'] = ['email' => $user['email'], 'username' => $user['username']];

                flash('success', 'Login successful. Welcome back, ' . $user['username'] . '!');
                redirect('dashboard.php');
            }
            // Same message for wrong email or wrong password so accounts can't be guessed.
            $errors['form'] = 'Incorrect email or password. Please try again.';
        }
    }
}

render_header('Login', 'login.exe', 'Welcome back, human.', 'The cats have been waiting for you.', 'status: purring…', 'meow!');
?>
<?php if (isset($errors['form'])): ?>
    <div class="alert alert-error" role="alert"><span class="alert-icon">!</span><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<form id="login-form" method="post" action="login.php" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <div class="fields">
        <div class="field<?= error_class($errors, 'email') ?>">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= e($oldEmail) ?>" placeholder="you@example.com" autocomplete="email" required>
            <?php field_error($errors, 'email'); ?>
        </div>

        <div class="field<?= error_class($errors, 'password') ?>">
            <div class="label-row">
                <label for="password">Password</label>
                <button type="button" class="show-pass" data-targets="password">show</button>
            </div>
            <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
            <?php field_error($errors, 'password'); ?>
        </div>
    </div>

    <div class="actions">
        <button type="submit" class="btn">Let me in</button>
        <p class="switch">New here? <a href="register.php">Create an account</a></p>
    </div>
</form>
<?php render_footer();
