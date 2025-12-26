<?php
// request_reset.php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['status'=>'error']); exit;
}

$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400); echo json_encode(['status'=>'error','message'=>'Email invalide']); exit;
}

// check email exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param('s', $email);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    // don't reveal user existence — return success to avoid enumeration
    echo json_encode(['status'=>'success','message'=>'Si l\'email existe, un lien a été envoyé']);
    exit;
}
$check->close();

// create token
$token = bin2hex(random_bytes(24)); // token envoyé par email
$token_hash = hash('sha256', $token);
$expires_at = date('Y-m-d H:i:s', time() + 3600); // 1 heure

// delete previous tokens for this email
$del = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
$del->bind_param('s', $email);
$del->execute();
$del->close();

// insert token
$ins = $conn->prepare("INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?, ?, ?)");
$ins->bind_param('sss', $email, $token_hash, $expires_at);
if ($ins->execute()) {
    // send email (see notes below)
    $resetUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://")
                . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . "/reset_password.php?token=" . $token . "&email=" . urlencode($email);

    // ==== ENVOI D'EMAIL ====
    $subject = "Réinitialisation du mot de passe";
    $message = "Bonjour,\n\n";
    $message .= "Cliquez sur le lien suivant pour réinitialiser votre mot de passe (valable 1 heure):\n\n";
    $message .= $resetUrl . "\n\n";
    $message .= "Si vous n'avez pas demandé cette réinitialisation, ignorez ce message.\n\nFD";
    $headers = "From: no-reply@tondomaine.tld\r\n";

    // Option 1: mail() — à configurer sur le serveur
    // mail($email, $subject, $message, $headers);

    // Option 2: utiliser PHPMailer (recommandé) — sinon active mail() sur ton serveur
    // NOTE: dans cette démo on renvoie l'URL dans la réponse pour faciliter les tests en local
    echo json_encode(['status'=>'success','message'=>'Lien envoyé (en mode test)', 'reset_url' => $resetUrl]);
} else {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'Erreur serveur']);
}
$ins->close();
$conn->close();
