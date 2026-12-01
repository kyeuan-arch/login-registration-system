<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $_SESSION = [];
    session_regenerate_id(true);
    flash('success', 'You have been logged out successfully.');
}

redirect('login.php');
