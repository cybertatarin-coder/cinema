<?php
session_start();
require_once 'config/db.php';

header('Content-Type: application/json');

$sessionId = isset($_GET['session_id']) ? (int)$_GET['session_id'] : 0;

if ($sessionId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Некорректный session_id.'
    ]);
    exit;
}

$stmt = $pdo->prepare("SELECT seat_number FROM bookings WHERE session_id = ?");
$stmt->execute([$sessionId]);
$bookedSeats = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode([
    'success' => true,
    'booked_seats' => $bookedSeats
]);