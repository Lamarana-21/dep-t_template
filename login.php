<?php
// login.php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !$password) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Données invalides']);
    exit;
}

$stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(['status'=>'not_found','message'=>'Email introuvable']);
    $stmt->close();
    exit;
}

$user = $res->fetch_assoc();
if (password_verify($password, $user['password'])) {
    // login OK -> session
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['fullname'];
    echo json_encode(['status'=>'success','message'=>'Connecté']);
} else {
    echo json_encode(['status'=>'wrong_password','message'=>'Mot de passe incorrect']);
}
$stmt->close();
$conn->close();
