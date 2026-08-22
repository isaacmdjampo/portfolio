<?php


require_once __DIR__ . '/config.php';
require_once __DIR__ . '/RateLimiter.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

// ── CORS ───────────
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: ' . ALLOWED_ORIGIN);
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Preflight CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Méthode autorisée
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// ── Rate Limiting ───────────
$limiter = new RateLimiter(3, 60);
if ($limiter->isLimited()) {
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'message' => 'Trop de tentatives. Attendez 1 minute.'
    ]);
    exit;
}

// ── Récupération JSON ─
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Données invalides.']);
    exit;
}

// ── Sanitisation ─
$name    = htmlspecialchars(strip_tags(trim($data['name']    ?? '')));
$surname = htmlspecialchars(strip_tags(trim($data['surname'] ?? '')));
$email   = filter_var(trim($data['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars(strip_tags(trim($data['message'] ?? '')));

// ── Validation ────────────────────────────────────────────
if (strlen($name) < 2) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nom trop court (min. 2 caractères).']);
    exit;
}
if (strlen($surname) < 2) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Prénom trop court (min. 2 caractères).']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Adresse email invalide.']);
    exit;
}
if (strlen($message) < 10) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Message trop court (min. 10 caractères).']);
    exit;
}

// ── Templates email ───────────────────────────────────────
$date = (new DateTime())->format('d/m/Y à H:i');

$htmlToMe = "
<div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;'>
  <div style='background:linear-gradient(135deg,#2563eb,#1e40af);padding:24px;text-align:center;'>
    <h1 style='color:white;margin:0;font-size:22px;'>📩 Nouveau message — Portfolio</h1>
  </div>
  <div style='padding:24px;background:#f9fafb;'>
    <table style='width:100%;border-collapse:collapse;'>
      <tr>
        <td style='padding:10px 0;font-weight:bold;color:#374151;width:120px;'>👤 Nom :</td>
        <td style='padding:10px 0;color:#111827;'>{$name} {$surname}</td>
      </tr>
      <tr>
        <td style='padding:10px 0;font-weight:bold;color:#374151;'>✉️ Email :</td>
        <td style='padding:10px 0;'>
          <a href='mailto:{$email}' style='color:#2563eb;'>{$email}</a>
        </td>
      </tr>
    </table>
    <div style='margin-top:20px;padding:16px;background:white;border-left:4px solid #2563eb;border-radius:4px;'>
      <p style='font-weight:bold;color:#374151;margin:0 0 8px 0;'>💬 Message :</p>
      <p style='color:#111827;margin:0;white-space:pre-wrap;'>{$message}</p>
    </div>
  </div>
  <div style='padding:16px;text-align:center;background:#f3f4f6;'>
    <p style='color:#6b7280;font-size:13px;margin:0;'>
      Envoyé depuis ton portfolio le <strong>{$date}</strong>
    </p>
  </div>
</div>";

$htmlToSender = "
<div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;'>
  <div style='background:linear-gradient(135deg,#2563eb,#1e40af);padding:24px;text-align:center;'>
    <h1 style='color:white;margin:0;font-size:22px;'>Merci pour votre message !</h1>
  </div>
  <div style='padding:24px;'>
    <p style='color:#374151;'>Bonjour <strong>{$name}</strong>,</p>
    <p style='color:#374151;'>J'ai bien reçu votre message et je vous répondrai dans les plus brefs délais.</p>
    <div style='margin:20px 0;padding:16px;background:#f3f4f6;border-radius:8px;'>
      <p style='font-weight:bold;color:#374151;margin:0 0 8px 0;'>Votre message :</p>
      <p style='color:#6b7280;margin:0;font-style:italic;white-space:pre-wrap;'>{$message}</p>
    </div>
    <p style='color:#374151;'>Cordialement,</p>
    <p style='color:#2563eb;font-weight:bold;margin:0;'>Isaac Schamir M'Djampo</p>
    <p style='color:#6b7280;font-size:13px;'>Développeur Web Frontend &amp; Fullstack</p>
  </div>
</div>";

// ── Fonction d'envoi d'email ─────
function sendMail(string $to, string $toName, string $subject, string $html, string $replyTo = ''): void {
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom(SMTP_FROM, "Portfolio Isaac Schamir");
    $mail->addAddress($to, $toName);
    if ($replyTo) $mail->addReplyTo($replyTo);

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $html;

    $mail->send();
}

// ── Envoi 

error_log(print_r($data, true));

try {

    // Email pour toi
    sendMail(RECIPIENT, 'Isaac Schamir', "📩 Nouveau message de {$name} {$surname}", $htmlToMe, $email);

    // Confirmation à l'expéditeur
    sendMail($email, "{$name} {$surname}", "✅ Message bien reçu — Je vous réponds bientôt !", $htmlToSender);

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Message envoyé ! Vous recevrez une confirmation par email.'
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur. Contactez-moi directement par email.'
    ]);
}