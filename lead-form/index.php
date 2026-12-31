<?php
/**
 * Lead form: /lead-form. A heading, one line and a form (name, phone, email, store website).
 * api/submit.php saves what is sent in the BRIX Google Sheet with Source "Lead form".
 * Words: includes/content.php. Settings (links, Google Sheet): config.php.
 */
declare(strict_types=1);

define('BRIX_LF', true);
require __DIR__ . '/includes/bootstrap.php';

$c = require LF_ROOT . '/includes/content.php';
$f = $c['form'];

// The form's security token, and when the page was shown (a bot check in api/submit.php).
lf_session();
$csrf = csrf_token();
$_SESSION['lf_shown_at'] = time();
session_write_close();

// The form's result when it was sent without JavaScript (api/submit.php sends the visitor back here).
$result = $_GET['lead'] ?? '';
$result = is_string($result) && in_array($result, ['sent', 'error', 'name', 'phone', 'email', 'site'], true) ? $result : '';

send_security_headers();
header('Cache-Control: no-cache, private');
if ($result !== '') {
    // A page with a form result in its address is not a separate page for search engines.
    header('X-Robots-Tag: noindex');
}

$canonical = rtrim((string) lf_config('site_url'), '/') . LF_WEB;
$install = (string) lf_config('install_url');
$json = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;

// One form field: label, input and its error line. A field the server refused shows its message.
$field = static function (string $name, string $id, string $type, string $auto, int $max, string $extra = '') use ($f, $result): string {
    $bad = $result === $name;
    return '<div class="f"><label for="' . $id . '">' . e($f[$name]) . '</label>'
        . '<input id="' . $id . '" name="' . $name . '" type="' . $type . '" autocomplete="' . $auto . '" maxlength="' . $max . '" required'
        . $extra . ' aria-describedby="' . $id . 'Err"' . ($bad ? ' aria-invalid="true"' : '') . '>'
        . '<p class="err" id="' . $id . 'Err">' . ($bad ? e($f['errors'][$name]) : '') . '</p></div>';
};
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<script async src="/assets/gtm.js"></script>
<script async src="/assets/clarity.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['meta']['title']) ?></title>
<meta name="description" content="<?= e($c['meta']['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($c['meta']['title']) ?>">
<meta property="og:description" content="<?= e($c['meta']['description']) ?>">
<meta property="og:image" content="https://bundles.thebrix.io/assets/og-image.png">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebPage","name":"Know more about BRIX","url":"https://bundles.thebrix.io/lead-form/","inLanguage":"en"},{"@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"BRIX","item":"https://bundles.thebrix.io/"},{"@type":"ListItem","position":2,"name":"Know more about BRIX","item":"https://bundles.thebrix.io/lead-form/"}]}]}</script>
<meta name="theme-color" content="#f4f5f7">
<link rel="icon" type="image/png" href="<?= e(asset('img/favicon.png')) ?>">
<link rel="preload" href="<?= e(LF_WEB) ?>assets/fonts/poppins-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(LF_WEB) ?>assets/fonts/poppins-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</head>
<body>
<main class="lf">
  <h1><?= e($c['title']) ?></h1>
  <p class="lead"><?= e($c['text']) ?></p>

  <form class="card" id="leadForm" method="post" action="<?= e(LF_WEB . 'api/submit.php') ?>" novalidate
        data-sending="<?= e($f['sending']) ?>" data-error="<?= e($f['error']) ?>" data-errors="<?= e(json_encode($f['errors'], $json)) ?>">
    <div class="fields"<?= $result === 'sent' ? ' hidden' : '' ?>>
      <?= $field('name', 'lfName', 'text', 'name', 100) ?>
      <?= $field('phone', 'lfPhone', 'tel', 'tel', 30) ?>
      <?= $field('email', 'lfEmail', 'email', 'email', 150) ?>
      <?= $field('site', 'lfSite', 'text', 'url', 200, ' inputmode="url" placeholder="' . e($f['site_hint']) . '"') ?>
      <div class="trap" aria-hidden="true"><label for="lfBot">Leave this empty</label><input id="lfBot" name="bot_check" tabindex="-1" autocomplete="off"></div>
      <input type="hidden" name="_token" value="<?= e($csrf) ?>">
      <p class="err form-err" id="lfErr" role="alert"><?= $result === 'error' ? e($f['error']) : '' ?></p>
      <button class="btn" type="submit" id="lfSend"><?= e($f['button']) ?></button>
      <p class="consent"><?= e($f['consent']) ?> <a href="<?= e($f['privacy'][1]) ?>"><?= e($f['privacy'][0]) ?></a></p>
    </div>
    <div class="done" role="status"<?= $result === 'sent' ? '' : ' hidden' ?>>
      <span class="done-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span>
      <h2 tabindex="-1"><?= e($f['done_title']) ?></h2>
      <p><?= e($f['done_text']) ?></p>
      <a href="<?= e($install) ?>" target="_blank" rel="noopener"><?= e($f['done_link']) ?> <span aria-hidden="true">→</span></a>
    </div>
  </form>
</main>
<footer class="foot"><nav aria-label="Footer"><?php foreach ($c['footer'] as $i => [$label, $href]): ?><?= $i ? '<span aria-hidden="true">·</span>' : '' ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?></nav></footer>
</body>
</html>
