<?php
require 'auth.php';
require_admin();
require 'db.php';
require 'functions.php';

$appointments = $conn->query(
    'SELECT a.*, m.name AS mechanic_name
     FROM appointments a
     JOIN mechanics m ON m.id = a.mechanic_id
     ORDER BY a.appointment_date DESC, a.id DESC'
);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="wrap">
    <header>
        <h1>Admin Panel</h1>
        <nav>
            <a href="index.php">User Panel</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <?php if (isset($_GET['updated'])): ?><p class="success">Appointment updated.</p><?php endif; ?>
    <?php if (isset($_GET['error'])): ?><p class="error"><?= h($_GET['error']) ?></p><?php endif; ?>

    <section class="panel">
        <h2>Appointment List</h2>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Phone</th>
                        <th>Car Registration</th>
                        <th>Date</th>
                        <th>Mechanic</th>
                        <th>Change</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?= h($row['client_name']) ?></td>
                        <td><?= h($row['phone']) ?></td>
                        <td><?= h($row['car_license']) ?></td>
                        <td>
                            <form method="post" action="update.php" class="inline-form">
                                <input type="hidden" name="id" value="<?= h($row['id']) ?>">
                                <input type="date" name="appointment_date" value="<?= h($row['appointment_date']) ?>" min="<?= date('Y-m-d') ?>" required>
                        </td>
                        <td>
                                <select name="mechanic_id" required>
                                    <?php $list = mechanics($conn); while ($m = $list->fetch_assoc()): ?>
                                        <?php
                                            $slots = mechanic_slots($conn, (int) $m['id'], $row['appointment_date']);
                                            $can_select = ((int) $row['mechanic_id'] === (int) $m['id']) || mechanic_slots($conn, (int) $m['id'], $row['appointment_date'], (int) $row['id']) > 0;
                                        ?>
                                        <option value="<?= h($m['id']) ?>" <?= ((int) $row['mechanic_id'] === (int) $m['id']) ? 'selected' : '' ?> <?= $can_select ? '' : 'disabled' ?>>
                                            <?= h($m['name']) ?> - <?= h($slots) ?> free
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                        </td>
                        <td>
                                <button type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
