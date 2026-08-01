<?php
declare(strict_types=1);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$lang = ($_POST['lang'] ?? 'el') === 'en' ? 'en' : 'el';
$successPage = $lang === 'en' ? 'en/thank-you.html' : 'thank-you.html';
$errorPage = $lang === 'en' ? 'en/form-error.html' : 'form-error.html';

// Honeypot: bots commonly fill hidden fields.
if (!empty($_POST['website'] ?? '')) {
    header('Location: ' . $successPage);
    exit;
}

if (($_POST['privacy'] ?? '') !== '1') {
    header('Location: ' . $errorPage);
    exit;
}

function clean_line(string $value, int $max = 180): string {
    $value = trim(strip_tags($value));
    $value = preg_replace('/[\r\n]+/', ' ', $value) ?? '';
    return mb_substr($value, 0, $max);
}

function clean_message(string $value, int $max = 4000): string {
    $value = trim(strip_tags($value));
    return mb_substr($value, 0, $max);
}

$name = clean_line((string)($_POST['name'] ?? ''));
$phone = clean_line((string)($_POST['phone'] ?? ''));
$email = clean_line((string)($_POST['email'] ?? ''));
$service = clean_line((string)($_POST['service'] ?? ''));
$message = clean_message((string)($_POST['message'] ?? ''));

if ($name === '' || $phone === '') {
    header('Location: ' . $errorPage);
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . $errorPage);
    exit;
}

$to = 'apl@apl.gr';
$subject = 'Νέο αίτημα αξιολόγησης από το apl.gr';

$body =
    "Νέο αίτημα μέσω της ιστοσελίδας\n\n" .
    "Όνομα: {$name}\n" .
    "Τηλέφωνο: {$phone}\n" .
    "Email: {$email}\n" .
    "Υπηρεσία: {$service}\n" .
    "Γλώσσα: {$lang}\n\n" .
    "Μήνυμα:\n{$message}\n";

$host = $_SERVER['HTTP_HOST'] ?? 'apl.gr';
$host = preg_replace('/[^a-zA-Z0-9.-]/', '', $host) ?: 'apl.gr';

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: APL GROUP Website <website@' . $host . '>',
];

if ($email !== '') {
    $headers[] = 'Reply-To: ' . $email;
}

$sent = mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));

header('Location: ' . ($sent ? $successPage : $errorPage));
exit;
