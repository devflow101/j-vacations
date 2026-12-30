<?php
// Emails each enquiry to Joy. Change these two lines if the addresses change.
$to   = 'jvacations2023@gmail.com';
$from = 'enquiries@jvacations.in';   // this mailbox must exist in Hostinger

function go($page) { header('Location: ' . $page, true, 303); exit; }
function field($key, $max) {
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) return '';
    return mb_substr(trim(preg_replace('/[\r\n\t]+/', ' ', $v)), 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.html');
if (!empty($_POST['website'])) go('thank-you.html');   // hidden box: only spam robots fill it in

$name  = field('name', 80);
$phone = field('phone', 20);
$need  = field('service', 40);
$email = field('email', 120);
if ($name === '' || $need === '' || !preg_match('/^[0-9+() \-]{7,20}$/', $phone)) go('not-sent.html');

$body = "New enquiry from jvacations.in\n\n"
      . "Name: $name\nPhone: $phone\nEmail: " . ($email ?: '-') . "\nNeeds: $need\n"
      . 'Destination: ' . (field('destination', 80) ?: '-') . "\n"
      . 'When: ' . (field('when', 60) ?: '-') . "\n"
      . 'Notes: ' . (field('message', 1000) ?: '-') . "\n";

$headers = ['From' => "J Vacations website <$from>", 'Content-Type' => 'text/plain; charset=UTF-8'];
if (filter_var($email, FILTER_VALIDATE_EMAIL)) $headers['Reply-To'] = $email;

$subject = '=?UTF-8?B?' . base64_encode("Website enquiry: $need, $name") . '?=';
go(mail($to, $subject, $body, $headers, '-f' . $from) ? 'thank-you.html' : 'not-sent.html');
