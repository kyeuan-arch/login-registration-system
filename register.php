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
$old = ['email' => '', 'username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(clean('email'));
    $username = clean('username');
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    $old = ['email' => $email, 'username' => $username];

    if (!csrf_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        if ($err = validate_email($email))                $errors['email'] = $err;
        elseif (find_user($email))                        $errors['email'] = 'An account with this email already exists.';
        if ($err = validate_username($username))          $errors['username'] = $err;
        elseif (username_taken($username))                $errors['username'] = 'This username is already taken.';
        if ($err = validate_password($password))          $errors['password'] = $err;
        if ($err = validate_confirm($password, $confirm)) $errors['confirm_password'] = $err;

        if (!$errors) {
            if (create_user($email, $username, $password)) {
                $_SESSION['last_email'] = $email;
                flash('success', 'Account created successfully! You can now log in.');
                redirect('login.php');
            }
            $errors['form'] = 'Something went wrong while saving your account. Please try again.';
        }
    }
}

render_header('Register', 'signup.exe', 'Join the clowder.', 'Make an account. No cats were harmed.', 'status: 1 new cat detected', 'hi!!');
?>
<?php if (isset($errors['form'])): ?>
    <div class="alert alert-error" role="alert"><span class="alert-icon">!</span><span><?= e($errors['form']) ?></span></div>
<?php elseif ($errors): ?>
    <div class="alert alert-error" role="alert"><span class="alert-icon">!</span><span>Please fix the highlighted fields below.</span></div>
<?php endif; ?>

<form id="register-form" method="post" action="register.php" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <div class="fields">
        <div class="field<?= error_class($errors, 'email') ?>">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" placeholder="you@example.com" autocomplete="email" required>
            <?php field_error($errors, 'email'); ?>
        </div>

        <div class="field<?= error_class($errors, 'username') ?>">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" placeholder="e.g. jenny_cat" autocomplete="username" maxlength="20" required>
            <?php field_error($errors, 'username'); ?>
        </div>

        <div class="field<?= error_class($errors, 'password') ?>">
            <div class="label-row">
                <label for="password">Password</label>
                <button type="button" class="show-pass" data-targets="password,confirm_password">show</button>
            </div>
            <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="new-password" required>
            <p class="hint" id="password-hint">8+ characters with A–Z, a–z, 0–9 &amp; a symbol</p>
            <?php field_error($errors, 'password'); ?>
        </div>

        <div class="field<?= error_class($errors, 'confirm_password') ?>">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" autocomplete="new-password" required>
            <?php field_error($errors, 'confirm_password'); ?>
        </div>
    </div>

    <div class="actions">
        <button type="submit" class="btn">Create account</button>
        <p class="switch">Already have an account? <a href="login.php">Log in</a></p>
    </div>
</form>
<?php render_footer();
