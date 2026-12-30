<?php
/**
 * Enquiry handler for every form on the site.
 * - AJAX (Accept: application/json) -> JSON {ok, message}; the page shows the thank-you popup.
 * - Plain POST (no JS)               -> 303 redirect to thank-you.php
 * Saves to the existing `sentmail` table and emails the team (same recipients as before).
 */

$RECAPTCHA_SECRET = '6Lcrg4srAAAAAIR99H3spT1EW5jSsL2DBSXWRTFK';
$RECIPIENTS       = 'aahadecorevents@gmail.com,info@aahadecorevents.com';
$FROM             = 'no-reply@aahadecorevents.com';

$wantsJson = (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
          || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] !== '');
// Local preview (php -S on this machine only): skip captcha, DB and mail so the UI can be tested.
$isLocalDev = (PHP_SAPI === 'cli-server') && in_array(isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '', ['127.0.0.1', '::1'], true);

function respond($ok, $message, $first = '') {
    global $wantsJson;
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        if (!$ok) http_response_code(422);
        echo json_encode(['ok' => $ok, 'message' => $message]);
        exit;
    }
    if ($ok) {
        header('Location: thank-you.php' . ($first !== '' ? '?n=' . rawurlencode($first) : ''), true, 303);
        exit;
    }
    http_response_code(422);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Please check your details</title>'
       . '<style>body{font-family:system-ui,sans-serif;background:#fdf9f4;color:#1f1421;display:grid;place-items:center;min-height:100vh;margin:0;padding:20px}main{max-width:440px;background:#fff;border:1px solid #ece2d6;border-radius:20px;padding:32px;text-align:center}a{display:inline-block;margin:6px;padding:12px 20px;border-radius:99px;background:#c2185b;color:#fff;text-decoration:none;font-weight:700}a.wa{background:#15924d}</style></head>'
       . '<body><main><h1>Almost there</h1><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p><a href="javascript:history.back()">Go back</a><a class="wa" href="https://wa.me/917897444744">WhatsApp us</a></main></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: contact-us.php', true, 302); exit; }

function field($k, $max = 200) {
    $v = isset($_POST[$k]) ? (string)$_POST[$k] : '';
    $v = trim(strip_tags($v));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v);
    if (function_exists('mb_substr')) $v = mb_substr($v, 0, $max, 'UTF-8'); else $v = substr($v, 0, $max);
    return $v;
}

// Honeypot: bots fill hidden "website" field -> pretend success, store nothing.
if (field('website') !== '') respond(true, 'Thank you');

$name     = field('name', 60);
$phoneRaw = field('phone', 20);
$email    = field('email', 80);
$event    = field('event', 80);
$budget   = field('budget', 60);
$location = field('location', 120);
$message  = field('message', 1000);
$page     = field('page', 160);
$package  = field('package', 160);
$dateIn   = field('date', 20);

$digits = preg_replace('/\D/', '', $phoneRaw);
if (strlen($digits) === 12 && substr($digits, 0, 2) === '91') $digits = substr($digits, 2);
if (strlen($digits) === 11 && $digits[0] === '0') $digits = substr($digits, 1);

if (strlen($name) < 2)                   respond(false, 'Please enter your name.');
if (!preg_match('/^[6-9]\d{9}$/', $digits)) respond(false, 'Please enter a valid 10-digit mobile number.');
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) respond(false, 'Please check your email address.');
$phone = '+91 ' . substr($digits, 0, 5) . ' ' . substr($digits, 5);

$date = '';
if ($dateIn !== '') { $ts = strtotime($dateIn); $date = $ts ? date('d/m/Y', $ts) : $dateIn; }

// reCAPTCHA v3
if (!$isLocalDev) {
    $token = isset($_POST['recaptcha_token']) ? (string)$_POST['recaptcha_token'] : '';
    if ($token === '') respond(false, 'Our security check did not load. Please refresh the page and try again.');
    $payload = http_build_query(['secret' => $RECAPTCHA_SECRET, 'response' => $token, 'remoteip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '']);
    $resp = false;
    if (function_exists('curl_init')) {
        $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8]);
        $resp = curl_exec($ch); curl_close($ch);
    }
    if ($resp === false) {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => $payload, 'timeout' => 8]]);
        $resp = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $ctx);
    }
    $rc = $resp ? json_decode($resp, true) : null;
    if (!$rc || empty($rc['success']) || (isset($rc['score']) && $rc['score'] < 0.5)) {
        respond(false, 'We could not verify the request. Please try again, or message us on WhatsApp.');
    }
}

$first = preg_split('/\s+/', $name)[0];

if ($isLocalDev) {
    @file_put_contents(sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'aaha-dev-leads.log', date('c') . ' ' . json_encode(compact('name', 'phone', 'email', 'event', 'budget', 'date', 'location', 'package', 'page', 'message')) . PHP_EOL, FILE_APPEND);
    respond(true, 'Thank you', $first);
}

// Save to database (existing `sentmail` table). A DB problem must never block the email.
$serviceCol = trim($location . ($package !== '' ? ' | Package: ' . $package : '') . ($budget !== '' ? ' | Budget: ' . $budget : ''), ' |');
$saved = false;
try {
    require __DIR__ . '/db.php'; // provides PDO $conn
    $stmt = $conn->prepare('INSERT INTO sentmail (`name`,`phone`,`email`,`message`,`event`,`datentime`,`service`,`eventdate`) VALUES (?,?,?,?,?,?,?,?)');
    $saved = $stmt->execute([$name, $phone, $email, $message, $event, date('Y-m-d H:i:s'), $serviceCol, $date]);
} catch (Throwable $ex) {
    error_log('Aaha enquiry DB insert failed: ' . $ex->getMessage());
}

// Email the team
$h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
$rows = [
    'Name' => $name, 'Phone' => $phone, 'Email' => $email, 'Event' => $event, 'Event date' => $date,
    'Venue / area' => $location, 'Budget' => $budget, 'Package' => $package, 'Message' => $message, 'Source page' => $page,
    'Submitted' => date('d M Y, h:i A') . ' IST', 'IP' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
];
$body  = '<div style="font-family:Arial,sans-serif;max-width:620px;margin:auto;border:1px solid #ece2d6;border-radius:12px;overflow:hidden">';
$body .= '<div style="background:#2b1331;color:#fff;padding:18px 22px"><div style="font-size:12px;letter-spacing:2px;color:#e9a320;text-transform:uppercase">New website enquiry</div><div style="font-size:20px;font-weight:bold;margin-top:4px">' . $h($event ?: 'Event enquiry') . ' – ' . $h($name) . '</div></div>';
$body .= '<table cellpadding="10" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px">';
foreach ($rows as $k => $v) {
    if ($v === '') continue;
    $body .= '<tr><td style="width:34%;background:#fdf9f4;border-top:1px solid #ece2d6;font-weight:bold;color:#3b2f3d">' . $h($k) . '</td><td style="border-top:1px solid #ece2d6">' . nl2br($h($v)) . '</td></tr>';
}
$body .= '</table><div style="padding:16px 22px;background:#fdf9f4"><a href="https://wa.me/91' . $digits . '" style="background:#15924d;color:#fff;padding:10px 16px;border-radius:20px;text-decoration:none;font-weight:bold">Reply on WhatsApp</a> &nbsp; <a href="tel:+91' . $digits . '" style="color:#c2185b;font-weight:bold">Call ' . $h($phone) . '</a></div></div>';

$clean = function ($s) { return trim(str_replace(["\r", "\n"], ' ', $s)); };
$subject = 'Enquiry: ' . $clean($event ?: 'Event') . ' – ' . $clean($name) . ($page !== '' ? ' (' . $clean($page) . ')' : '');
$headers  = "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n";
$headers .= 'From: Aaha Decor Events Website <' . $FROM . ">\r\n";
if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) $headers .= 'Reply-To: ' . $clean($name) . ' <' . $email . ">\r\n";

$sent = @mail($RECIPIENTS, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
if (!$sent) {
    error_log('Aaha enquiry mail() failed for ' . $phone);
    if (!$saved) respond(false, 'Sorry, we could not send your enquiry right now. Please call or WhatsApp us on +91 78974 44744.');
}
respond(true, 'Thank you', $first);
