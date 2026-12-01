<?php
/**
 * Shared page layout: a retro "desktop window" floating over the meme hill,
 * decorated with stickers.
 */

declare(strict_types=1);

/**
 * @param string $title    Browser tab title
 * @param string $file     Fake program name shown in the title bar (e.g. login.exe)
 * @param string $heading  Big heading inside the window
 * @param string $sub      Small text under the heading
 * @param string $status   Text in the status bar at the bottom of the window
 * @param string $burst    Word on the yellow starburst sticker
 */
function render_header(string $title, string $file, string $heading, string $sub, string $status, string $burst): void
{
    $flash = get_flash();
    $GLOBALS['__status'] = $status;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,800&family=Pixelify+Sans:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
</head>
<body>
<main class="desktop">
    <div class="stage">
        <!-- Stickers (decoration only) -->
        <div class="stickers" aria-hidden="true">
            <img class="st st-cat" src="assets/img/cat-peek.svg" alt="">
            <div class="st st-burst"><img src="assets/img/burst.svg" alt=""><span><?= e($burst) ?></span></div>
            <img class="st st-fish" src="assets/img/fish.svg" alt="">
            <img class="st st-yarn" src="assets/img/yarn.svg" alt="">
            <img class="st st-heart" src="assets/img/heart.svg" alt="">
            <img class="st st-sparkle s1" src="assets/img/sparkle.svg" alt="">
            <img class="st st-sparkle s2" src="assets/img/sparkle.svg" alt="">
            <img class="st st-paw p1" src="assets/img/paw.svg" alt="">
            <img class="st st-paw p2" src="assets/img/paw.svg" alt="">
            <img class="st st-cursor" src="assets/img/cursor.svg" alt="">
        </div>

        <section class="window">
            <header class="titlebar">
                <span class="app"><img src="assets/img/cat-icon.svg" alt="" width="18" height="18"><?= e($file) ?></span>
                <span class="win-btns" aria-hidden="true"><i>_</i><i>□</i><i>×</i></span>
            </header>

            <div class="win-body">
                <h1><?= e($heading) ?></h1>
                <p class="sub"><?= e($sub) ?></p>

                <?php if ($flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                        <span class="alert-icon"><?= $flash['type'] === 'success' ? '✓' : '!' ?></span>
                        <span><?= e($flash['message']) ?></span>
                    </div>
                <?php endif; ?>
    <?php
}

function render_footer(): void
{
    ?>
            </div>

            <footer class="statusbar"><span class="dot"></span><?= e($GLOBALS['__status'] ?? '') ?></footer>
        </section>
    </div>
</main>
<script src="assets/js/validation.js"></script>
</body>
</html>
    <?php
}

/** Prints a field's error text under the input. */
function field_error(array $errors, string $field): void
{
    $msg = $errors[$field] ?? '';
    echo '<p class="field-error" id="' . e($field) . '-error" aria-live="polite">' . e($msg) . '</p>';
}

/** Adds the "has-error" class when a field failed validation. */
function error_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' has-error' : '';
}
