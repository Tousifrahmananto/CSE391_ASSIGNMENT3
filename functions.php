<?php
function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function mechanics($conn) {
    return $conn->query('SELECT id, name FROM mechanics ORDER BY name');
}

function mechanic_slots($conn, $mechanic_id, $date, $exclude_id = 0) {
    $sql = 'SELECT COUNT(*) AS total FROM appointments WHERE mechanic_id = ? AND appointment_date = ? AND id <> ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('isi', $mechanic_id, $date, $exclude_id);
    $stmt->execute();
    $count = (int) $stmt->get_result()->fetch_assoc()['total'];
    return 4 - $count;
}

function has_appointment_on_date($conn, $phone, $date, $exclude_id = 0) {
    $sql = 'SELECT id FROM appointments WHERE phone = ? AND appointment_date = ? AND id <> ? LIMIT 1';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssi', $phone, $date, $exclude_id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function validate_appointment($conn, $data, $exclude_id = 0) {
    $errors = [];

    foreach (['name', 'address', 'phone', 'car_license', 'engine_number', 'appointment_date', 'mechanic_id'] as $field) {
        if (empty(trim((string) ($data[$field] ?? '')))) {
            $errors[] = 'All fields are required.';
            break;
        }
    }

    if (!empty($data['phone']) && !preg_match('/^[0-9]{7,15}$/', $data['phone'])) {
        $errors[] = 'Phone must contain 7 to 15 digits.';
    }

    if (!empty($data['car_license']) && !preg_match('/^[A-Za-z0-9 -]+$/', $data['car_license'])) {
        $errors[] = 'Car license number can contain letters, numbers, spaces, and hyphens only.';
    }

    if (!empty($data['engine_number']) && !preg_match('/^[A-Za-z0-9 -]+$/', $data['engine_number'])) {
        $errors[] = 'Engine number can contain letters, numbers, spaces, and hyphens only.';
    }

    if (!empty($data['appointment_date']) && $data['appointment_date'] < date('Y-m-d')) {
        $errors[] = 'Appointment date cannot be in the past.';
    }

    if (!$errors && has_appointment_on_date($conn, $data['phone'], $data['appointment_date'], $exclude_id)) {
        $errors[] = 'This phone number already has an appointment on that date.';
    }

    if (!$errors && mechanic_slots($conn, (int) $data['mechanic_id'], $data['appointment_date'], $exclude_id) <= 0) {
        $errors[] = 'Selected mechanic is fully booked for that date.';
    }

    return $errors;
}
?>
