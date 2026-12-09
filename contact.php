<?php

declare(strict_types=1);

const RECIPIENT = 'info@promudi.com.ng';
const THANK_YOU_URL = 'https://promudi.com.ng/thank-you.html';
const MAX_REQUESTS_PER_HOUR = 5;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && !in_array($origin, ['https://promudi.com.ng', 'https://www.promudi.com.ng'], true)) {
    http_response_code(403);
    exit('The request origin is not allowed.');
}

if (($_POST['_honey'] ?? '') !== '') {
    header('Location: ' . THANK_YOU_URL, true, 303);
    exit;
}

function field(string $name): string
{
    return trim((string) ($_POST[$name] ?? ''));
}

function hasValidLength(string $value, int $minimum, int $maximum): bool
{
    $length = function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);

    return $length >= $minimum && $length <= $maximum;
}

$name = field('name');
$email = field('email');
$company = field('company');
$service = field('service');
$message = field('message');

$services = [
    'Software engineering',
    'DevOps and cloud',
    'Site reliability engineering',
    'IT solutions',
    'Not sure yet',
];

$errors = [];

if (!hasValidLength($name, 2, 100)) {
    $errors[] = 'Please enter a valid name.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    $errors[] = 'Please enter a valid email address.';
}

if ($company !== '' && !hasValidLength($company, 1, 120)) {
    $errors[] = 'Please shorten the company name.';
}

if (!in_array($service, $services, true)) {
    $errors[] = 'Please select one of the listed services.';
}

if (!hasValidLength($message, 20, 5000)) {
    $errors[] = 'Please enter between 20 and 5,000 characters in the project details.';
}

if ($errors !== []) {
    http_response_code(422);
    header('Content-Type: text/plain; charset=UTF-8');
    exit("The enquiry could not be sent.\n\n" . implode("\n", $errors));
}

$rateDirectory = sys_get_temp_dir() . '/promudi-contact-rate';
if (!is_dir($rateDirectory) && !mkdir($rateDirectory, 0700, true) && !is_dir($rateDirectory)) {
    error_log('Promudi contact form could not create its rate-limit directory.');
    http_response_code(500);
    exit('The enquiry could not be sent right now. Please email ' . RECIPIENT . ' directly.');
}

$address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = $rateDirectory . '/' . hash('sha256', $address) . '.json';
$now = time();
$recentRequests = [];

if (is_file($rateFile)) {
    $storedRequests = json_decode((string) file_get_contents($rateFile), true);
    if (!is_array($storedRequests)) {
        error_log('Promudi contact form found invalid rate-limit data.');
    } else {
        $recentRequests = array_values(array_filter(
            $storedRequests,
            static fn ($timestamp): bool => is_int($timestamp) && $timestamp > $now - 3600
        ));
    }
}

if (count($recentRequests) >= MAX_REQUESTS_PER_HOUR) {
    http_response_code(429);
    header('Retry-After: 3600');
    exit('Too many enquiries were sent recently. Please try again later or email us directly.');
}

$recentRequests[] = $now;
if (file_put_contents(
    $rateFile,
    json_encode($recentRequests, JSON_THROW_ON_ERROR),
    LOCK_EX
) === false) {
    error_log('Promudi contact form could not update its rate-limit data.');
    http_response_code(500);
    exit('The enquiry could not be sent right now. Please email ' . RECIPIENT . ' directly.');
}

chmod($rateFile, 0600);

$body = implode("\n", [
    'New enquiry from promudi.com.ng',
    '',
    'Name: ' . $name,
    'Email: ' . $email,
    'Company: ' . ($company !== '' ? $company : 'Not provided'),
    'Service: ' . $service,
    '',
    'Project details:',
    $message,
]);

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: Promudi Website <noreply@promudi.com.ng>',
    'Reply-To: ' . $email,
    'X-Mailer: Promudi contact form',
];

$subject = 'Promudi website enquiry: ' . $service;
$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

if (!mail(RECIPIENT, $encodedSubject, $body, implode("\r\n", $headers))) {
    error_log('Promudi contact form could not hand a message to the local mail transport.');
    http_response_code(500);
    exit('The enquiry could not be sent right now. Please email ' . RECIPIENT . ' directly.');
}

header('Location: ' . THANK_YOU_URL, true, 303);
exit;
