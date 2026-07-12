<?php
require 'db.php';
require 'functions.php';

$message = '';
$errors = [];
$date = $_POST['appointment_date'] ?? $_GET['date'] ?? date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'car_license' => trim($_POST['car_license'] ?? ''),
        'engine_number' => trim($_POST['engine_number'] ?? ''),
        'appointment_date' => trim($_POST['appointment_date'] ?? ''),
        'mechanic_id' => (int) ($_POST['mechanic_id'] ?? 0),
    ];

    $errors = validate_appointment($conn, $data);

    if (!$errors) {
        $sql = 'INSERT INTO appointments (client_name, address, phone, car_license, engine_number, appointment_date, mechanic_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'ssssssi',
            $data['name'],
            $data['address'],
            $data['phone'],
            $data['car_license'],
            $data['engine_number'],
            $data['appointment_date'],
            $data['mechanic_id']
        );
        $stmt->execute();
        $message = 'Appointment approved.';
        $_POST = [];
        $date = $data['appointment_date'];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Workshop Appointment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="wrap">
    <header>
        <h1>Car Workshop Appointment</h1>
    </header>

    <?php if ($message): ?><p class="success"><?= h($message) ?></p><?php endif; ?>
    <?php foreach ($errors as $error): ?><p class="error"><?= h($error) ?></p><?php endforeach; ?>

    <section class="panel">
        <h2>Book an Appointment</h2>
        <form method="post">
            <label>Name <input name="name" placeholder="Example: Rahim Ahmed" value="<?= h($_POST['name'] ?? '') ?>" required></label>
            <label>Address <textarea name="address" placeholder="Example: House 12, Road 4, Dhaka" required><?= h($_POST['address'] ?? '') ?></textarea></label>
            <label>Phone <input name="phone" pattern="[0-9]{7,15}" placeholder="Digits only, 7 to 15 numbers" value="<?= h($_POST['phone'] ?? '') ?>" required></label>
            <label>Car License Number <input name="car_license" pattern="[A-Za-z0-9 -]+" placeholder="Example: DHAKA METRO GA 12-3456" value="<?= h($_POST['car_license'] ?? '') ?>" required></label>
            <label>Car Engine Number <input name="engine_number" pattern="[A-Za-z0-9 -]+" placeholder="Example: ENG-A12345" value="<?= h($_POST['engine_number'] ?? '') ?>" required></label>
            <label>Appointment Date <input type="date" name="appointment_date" value="<?= h($date) ?>" min="<?= date('Y-m-d') ?>" onchange="location.href='?date=' + this.value" required></label>
            <label>Mechanic
                <select name="mechanic_id" required>
                    <option value="">Select mechanic</option>
                    <?php $list = mechanics($conn); while ($m = $list->fetch_assoc()): ?>
                        <?php $slots = mechanic_slots($conn, (int) $m['id'], $date); ?>
                        <option value="<?= h($m['id']) ?>" <?= ((int) ($_POST['mechanic_id'] ?? 0) === (int) $m['id']) ? 'selected' : '' ?> <?= $slots <= 0 ? 'disabled' : '' ?>>
                            <?= h($m['name']) ?> - <?= h($slots) ?> free place<?= $slots === 1 ? '' : 's' ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </label>
            <button type="submit">Submit Appointment</button>
        </form>
    </section>

    <section class="help">
        <h2>Help</h2>
        <p>Fill all fields before submitting. Phone must use digits only. License and engine numbers can use A-Z, a-z, 0-9, spaces, and hyphens.</p>
        <p>Each mechanic can take 4 appointments per date. One phone number can book only one appointment on the same date.</p>
    </section>
</main>
</body>
</html>
