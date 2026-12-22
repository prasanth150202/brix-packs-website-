<?php
// Saves the website's "Book a demo" form in MySQL.
//   POST api/lead.php  JSON { id, name, email, store, features[], day, time, timezone, planPick }
//   Answers { "ok": true } only once the lead is stored. Settings: config.php (see config.sample.php).
declare(strict_types=1);

const MAX_BODY = 4000;          // characters
const PER_VISITOR_AN_HOUR = 8;
const EVERYONE_AN_HOUR = 120;

ini_set('display_errors', '0');  // problems go to the hosting's error log, never to the visitor
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function answer(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body);
    exit;
}

function fail(int $status, string $message): never
{
    answer($status, ['ok' => false, 'error' => $message]);
}

// One line of plain text, no longer than $max characters. Anything that is not text becomes ''.
function line(mixed $value, int $max): string
{
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) return '';
    return mb_substr(trim((string) preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value)), 0, $max);
}

function connect(array $config): PDO
{
    return new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_TIMEOUT => 8]
    );
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    fail(405, 'Method not allowed');
}
$raw = (string) file_get_contents('php://input', false, null, 0, MAX_BODY * 4 + 1);
if (strlen($raw) > MAX_BODY * 4) fail(413, 'That is too long.');
$in = json_decode($raw, true);
if (!is_array($in)) fail(400, 'Invalid request.');

// A field people cannot see. Only a bot fills it in; it is told "ok" and nothing is kept.
if (!empty($in['website'])) answer(200, ['ok' => true]);

$id = is_string($in['id'] ?? null) ? $in['id'] : '';
$name = line($in['name'] ?? '', 120);
$email = line($in['email'] ?? '', 191);
$dayText = line($in['day'] ?? '', 10);
$time = line($in['time'] ?? '', 16);
if (!preg_match('/\A[A-Za-z0-9-]{16,64}\z/', $id)) fail(422, 'Please reload the page and try again.');
if ($name === '') fail(422, 'Please add your name.');
if (mb_strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) fail(422, 'Please add a valid email.');
$day = DateTimeImmutable::createFromFormat('!Y-m-d', $dayText, new DateTimeZone('UTC'));
$daysAway = $day ? ($day->getTimestamp() - time()) / 86400 : -99;
if (!$day || $day->format('Y-m-d') !== $dayText || $daysAway < -2 || $daysAway > 60) fail(422, 'Please pick a day.');
if (!in_array($time, ['Morning', 'Afternoon', 'Evening'], true)) fail(422, 'Please pick a time.');
$features = array_filter(array_map(fn ($f) => line($f, 40), array_slice(is_array($in['features'] ?? null) ? $in['features'] : [], 0, 10)));
$lead = [
    'submission_id' => $id,
    'name' => $name,
    'email' => $email,
    'store' => line($in['store'] ?? '', 255) ?: null,
    'features' => implode(', ', $features) ?: null,
    'demo_day' => $dayText,
    'demo_time' => $time,
    'timezone' => line($in['timezone'] ?? '', 64) ?: null,
    'plan_pick' => line($in['planPick'] ?? '', 32) ?: null,
];

try {
    if (!is_file(__DIR__ . '/config.php')) throw new RuntimeException('api/config.php is missing: copy config.sample.php and fill it in');
    $config = require __DIR__ . '/config.php';
    $db = connect($config);

    // Who is asking, kept only as a scrambled code so repeat senders can be limited without storing an IP address.
    // The site is behind Cloudflare, which passes the visitor's address in CF-Connecting-IP.
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    $lead['visitor_hash'] = hash_hmac('sha256', $ip, $config['db_pass'] . $config['db_name']);

    $count = 'SELECT COUNT(*) AS everyone, COALESCE(SUM(visitor_hash = ?), 0) AS mine FROM website_leads WHERE created_at > NOW() - INTERVAL 1 HOUR AND submission_id <> ?';
    try {
        $recent = $db->prepare($count);
        $recent->execute([$lead['visitor_hash'], $id]);
    } catch (PDOException $e) {
        if ($e->getCode() !== '42S02') throw $e;   // 42S02 = the table is not there yet
        $db->exec((string) file_get_contents(__DIR__ . '/database.sql'));
        $recent = $db->prepare($count);
        $recent->execute([$lead['visitor_hash'], $id]);
    }
    $recent = $recent->fetch(PDO::FETCH_ASSOC);
    if ($recent['mine'] >= PER_VISITOR_AN_HOUR || $recent['everyone'] >= EVERYONE_AN_HOUR) {
        fail(429, 'Too many requests. Please try again later.');
    }

    // The same request sent again (a retry after a slow answer) stays one lead.
    $columns = array_keys($lead);
    $save = $db->prepare('INSERT INTO website_leads (' . implode(', ', $columns) . ') VALUES (:' . implode(', :', $columns) . ') ON DUPLICATE KEY UPDATE id = id');
    $save->execute($lead);
    $isNew = $save->rowCount() === 1;
} catch (Throwable $e) {
    error_log('[website lead] not saved: ' . $e->getMessage());
    fail(500, 'We could not save your request. Please try again.');
}

// The lead is safe now. The email is a bonus: if it fails, the lead is still in the database.
if ($isNew && !empty($config['notify_email'])) {
    $body = "New demo request from the BRIX website.\n\nName: {$lead['name']}\nEmail: {$lead['email']}\nStore: " . ($lead['store'] ?? 'Not given')
        . "\nWants to see: " . ($lead['features'] ?? 'Everything') . "\nPreferred time: {$lead['demo_day']}, {$lead['demo_time']} (" . ($lead['timezone'] ?? 'time zone not given') . ')'
        . ($lead['plan_pick'] ? "\nPlan Finder pick: {$lead['plan_pick']}" : '') . "\n";
    $headers = ['Content-Type' => 'text/plain; charset=utf-8', 'Reply-To' => $lead['email']];
    if (!empty($config['from_email'])) $headers['From'] = $config['from_email'];
    if (!@mail($config['notify_email'], 'New BRIX demo request', $body, $headers)) error_log('[website lead] saved, but the email could not be sent');
}
answer(200, ['ok' => true]);
