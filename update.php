<?php
require 'auth.php';
require_admin();
require 'db.php';
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM appointments WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();

if (!$appointment) {
    header('Location: admin.php?error=' . urlencode('Appointment not found.'));
    exit;
}

$data = [
    'name' => $appointment['client_name'],
    'address' => $appointment['address'],
    'phone' => $appointment['phone'],
    'car_license' => $appointment['car_license'],
    'engine_number' => $appointment['engine_number'],
    'appointment_date' => trim($_POST['appointment_date'] ?? ''),
    'mechanic_id' => (int) ($_POST['mechanic_id'] ?? 0),
];

$errors = validate_appointment($conn, $data, $id);
if ($errors) {
    header('Location: admin.php?error=' . urlencode($errors[0]));
    exit;
}

$stmt = $conn->prepare('UPDATE appointments SET appointment_date = ?, mechanic_id = ? WHERE id = ?');
$stmt->bind_param('sii', $data['appointment_date'], $data['mechanic_id'], $id);
$stmt->execute();

header('Location: admin.php?updated=1');
exit;
?>
