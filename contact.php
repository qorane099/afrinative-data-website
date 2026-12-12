<?php
/* ===== CONFIGURATION: edit these two lines ===== */
$RECIPIENT = 'REPLACE-ME@example.com';        // where inquiries arrive
$FROM      = 'website@YOUR-DOMAIN.example';   // a mailbox on your own domain
/* =============================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: contact.html'); exit; }

function field($k, $max = 200) {
    $v = isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : '';
    return substr(str_replace("\0", '', $v), 0, $max);
}
$d = [];
foreach (['name','organization','email','languages','service','volume','timeline'] as $k) {
    $d[$k] = preg_replace('/[\r\n]+/', ' ', field($k));   // blocks header injection
}
$d['details'] = field('details', 5000);

$valid = filter_var($d['email'], FILTER_VALIDATE_EMAIL) && field('consent') === 'yes';
foreach (['name','organization','languages','service','details'] as $k) {
    if ($d[$k] === '') { $valid = false; }
}

$sent = false;
$configured = strpos($RECIPIENT, 'REPLACE-ME') === false && strpos($FROM, 'YOUR-DOMAIN') === false;
if ($valid && $configured && field('website') === '') {
    $body = '';
    foreach ($d as $k => $v) { $body .= ucfirst($k) . ": $v\n"; }
    $body .= "Consent to be contacted: yes\n";
    $headers = "From: $FROM\r\nReply-To: {$d['email']}\r\nContent-Type: text/plain; charset=UTF-8";
    $sent = mail($RECIPIENT, 'New project inquiry', $body, $headers);
}
if (!$sent) { http_response_code($valid ? 500 : 422); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inquiry status | AfriNative Data</title>
<meta name="description" content="Inquiry status.">
<meta property="og:type" content="website">
<meta property="og:title" content="Inquiry status | AfriNative Data">
<meta property="og:description" content="Inquiry status.">
<meta property="og:url" content="https://YOUR-DOMAIN.example/contact.html">
<meta property="og:image" content="https://YOUR-DOMAIN.example/assets/og-image.png">
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Source+Sans+3:wght@400;600&display=swap">
<link rel="stylesheet" href="assets/style.css">
<script>document.documentElement.className="js"</script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header><div class="wrap">
<a class="logo" href="index.html">AfriNative <span>Data</span></a>
<button class="menu" type="button" aria-expanded="false">Menu</button>
<nav aria-label="Main"><a href="index.html">Home</a><a href="services.html">Services</a><a href="languages.html">Languages</a><a href="about.html">About</a><a href="how-we-work.html">How We Work</a><a href="contact.html" aria-current="page">Contact</a></nav>
</div></header>
<main id="main">
<section><div class="wrap">
<?php if ($sent): ?>
<h1>Inquiry submitted</h1><p>Our mail server accepted your inquiry for delivery. If you do not hear from us, please email us directly.</p>
<?php elseif (!$valid): ?>
<h1>Your inquiry was not sent</h1><p>Complete all required fields, use a valid email and tick the consent box. Use your browser’s Back button to return to the form.</p>
<?php else: ?>
<h1>Your inquiry was not sent</h1><p>The form could not send your message. Please email it to us instead.</p>
<?php endif; ?>
<p><a href="mailto:REPLACE-ME@example.com">Email REPLACE-ME@example.com</a></p><a class="btn" href="contact.html">Back to contact</a>
</div></section>
</main>
<footer><div class="wrap">
<a class="logo" href="index.html">AfriNative <span>Data</span></a>
<p>African-language AI data, with Somali as our priority.<br>Nairobi, Kenya</p>
<p><a href="mailto:REPLACE-ME@example.com">REPLACE-ME@example.com</a><br><a href="privacy.html">Privacy Policy</a></p>
</div></footer>
<script src="assets/site.js"></script>
</body>
</html>
