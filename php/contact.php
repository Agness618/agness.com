<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
  exit;
}

// Honeypot anti-spam
if (!empty($_POST['website'])) {
  echo json_encode(['ok' => true, 'message' => 'Thanks!']); // silently accept
  exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'message' => 'Please fill all fields correctly.']);
  exit;
}

try {
  $pdo = db();
  $stmt = $pdo->prepare('INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)');
  $stmt->execute([$name, $email, $message]);

  // Optional: send email (works if server mail() is enabled)
  $subject = "New Contact Message from $name";
  $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
  $headers = "From: $email\r\nReply-To: $email";
  @mail(MAIL_TO, $subject, $body, $headers);

  echo json_encode(['ok' => true, 'message' => 'Thanks! Your message has been received.']);
} catch (Exception $ex) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'message' => 'Server error. Please try again later.']);
}
