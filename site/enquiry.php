<?php
// Emails each enquiry to Joy. Change these two lines if the addresses change.
$to   = 'jvacations2023@gmail.com';
$from = 'enquiries@jvacations.in';

function go($page) { header('Location: ' . $page, true, 303); exit; }
function field($key, $max) {
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) return '';
    return mb_substr(trim(preg_replace('/[\r\n\t]+/', ' ', $v)), 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.html');
// Only accept the form from our own website
$origin = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
if ($origin && !in_array($origin, ['jvacations.in', 'www.jvacations.in'], true)) go('not-sent.html');
// Hidden box that only spam robots fill in. The enquiry is still sent, just marked, so a real one is never lost.
$mark = field('jv_check', 80) !== '' ? '[Possible spam] ' : '';

$name  = field('name', 80);
$phone = field('phone', 20);
$need  = field('service', 40);
$email = field('email', 120);
$services = ['Tour package', 'Flight', 'Hotel', 'Visa', 'Cruise', 'Travel insurance', 'Something else'];
if ($name === '' || !in_array($need, $services, true) || !preg_match('/^[0-9+() \-]{7,20}$/', $phone)) go('not-sent.html');

// No more than 20 emails an hour, so nobody can flood the inbox. After that, visitors are sent to WhatsApp.
function too_many() {
    $file = @fopen(sys_get_temp_dir() . '/jvacations-enquiries.json', 'c+');
    if (!$file || !flock($file, LOCK_EX)) return false;
    $old  = json_decode(stream_get_contents($file), true);
    $sent = array_values(array_filter(is_array($old) ? $old : [], fn($t) => is_int($t) && $t > time() - 3600));
    $full = count($sent) >= 20;
    if (!$full) $sent[] = time();
    ftruncate($file, 0); rewind($file); fwrite($file, json_encode($sent)); fclose($file);
    return $full;
}
if (too_many()) go('not-sent.html');

$adults   = min(99, abs((int) field('adults', 2)));
$children = min(99, abs((int) field('children', 2)));
$infants  = min(99, abs((int) field('infants', 2)));
$people   = $adults + $children + $infants;
$who = $people
    ? "$people in total\n  Adults (12 and over): $adults\n  Children (2 to 11): $children\n  Infants (under 2): $infants"
    : '-';

$body = "New enquiry from jvacations.in\n\n"
      . "Name: $name\nPhone: $phone\nEmail: " . ($email ?: '-') . "\nNeeds: $need\n"
      . 'Destination: ' . (field('destination', 80) ?: '-') . "\n"
      . 'When: ' . (field('when', 60) ?: '-') . "\n"
      . "Travellers: $who\n"
      . 'Notes: ' . (field('message', 1000) ?: '-') . "\n";

$headers = ['From' => "J Vacations website <$from>", 'Content-Type' => 'text/plain; charset=UTF-8'];
if (filter_var($email, FILTER_VALIDATE_EMAIL)) $headers['Reply-To'] = $email;

$subject = '=?UTF-8?B?' . base64_encode("{$mark}Website enquiry: $need, $name") . '?=';
go(mail($to, $subject, $body, $headers, '-f' . $from) ? 'thank-you.html' : 'not-sent.html');
