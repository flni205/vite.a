<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$filename = '../txt/messages.json';
$data = json_decode(file_get_contents('php://input'), true);
$message = trim($data['message'] ?? '');

if ($message === '') {
    echo json_encode(['success' => false, 'error' => 'Message vide']);
    exit;
}

// Lire messages existants
$messages = [];
if (file_exists($filename)) {
    $messages = json_decode(file_get_contents($filename), true) ?? [];
}

// Ajouter le nouveau message
$new_id = empty($messages) ? 1 : max(array_column($messages, 'id')) + 1;
$messages[] = [
    'id' => $new_id,
    'username' => $_SESSION['username'],
    'message' => $message,
    'created_at' => date('H:i:s')
];

// Sauvegarder
file_put_contents($filename, json_encode($messages, JSON_PRETTY_PRINT));

echo json_encode(['success' => true]);
