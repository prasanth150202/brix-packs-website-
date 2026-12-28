<?php
declare(strict_types=1);

/*
 * BRIX AOV playbook landing page.
 * Settings: config.php. Repeated content (chapters, levers, quiz, FAQ...): app/content.php.
 * The hero, then each chapter (views/sections/) beside the chapter rail, then the closing call to action.
 */
require __DIR__ . '/app/helpers.php';

$c = require BASE_PATH . '/app/content.php';

// Chapters and blocks between the hero and the closing call to action, in page order.
$lessons = [
    'aov',
    'experiment',
    'why',
    'who',
    'levers',
    'steps',
    'calculator',
    'mistakes',
    'quiz',
    'brix',      // "Put it into practice" block (not a numbered chapter)
    'faq',
];
?>
<!DOCTYPE html>
<html lang="en">
<?php partial('partials/head', ['c' => $c]); ?>
<body>

<?php partial('partials/sprite'); ?>
<?php partial('partials/header', ['c' => $c]); ?>

<main>
<?php partial('sections/hero', ['c' => $c]); ?>

<div class="course">
<?php partial('partials/rail', ['c' => $c]); ?>
  <div class="lessons">
<?php foreach ($lessons as $lesson) {
    partial('sections/' . $lesson, ['c' => $c]);
} ?>
  </div>
</div>

<?php partial('sections/final-cta', ['c' => $c]); ?>
</main>

<?php partial('partials/footer', ['c' => $c]); ?>

<script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>
