<?php
//  Configuration Email SMTP Gmail

 
define('SMTP_HOST', getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('SMTP_PORT', (int) (getenv('MAIL_PORT') ?: 587));
define('SMTP_USER', getenv('MAIL_USERNAME') ?: '');
define('SMTP_PASS', getenv('MAIL_PASSWORD') ?: '');
define('SMTP_FROM', getenv('MAIL_USERNAME') ?: '');
define('RECIPIENT', getenv('MAIL_RECEIVER') ?: '');
 
// CORS — autorise uniquement les origines locales du frontend.
$allowedOrigins = [
	'http://localhost:5013',
	'http://localhost:5173',
	'http://localhost:5175',
	'http://127.0.0.1:5175'
];
$requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
define(
	'ALLOWED_ORIGIN',
	in_array($requestOrigin, $allowedOrigins, true) ? $requestOrigin : 'http://localhost:5173'
);
