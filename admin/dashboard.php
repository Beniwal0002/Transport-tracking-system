<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_consignment'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request token.';
    } else {
        $senderName = trim($_POST['sender_name'] ?? '');
        $receiverName = trim($_POST['receiver_name'] ?? '');
        $origin = trim($_POST['origin'] ?? '');
        $destination = trim($_POST['destination'] ?? '');
        $currentStatus = trim($_POST['current_status'] ?? 'Booked');
        $currentLocation = trim($_POST['current_location'] ?? '');
        $expectedDate = $_POST['expected_delivery_date'] ?: null;
        $showExpected = isset($_POST['show_expected_delivery']) ? 1 : 0;
        $paymentStatus = $_POST['payment_status'] ?? 'Unpaid';

        if ($senderName === '' || $receiverName === '' || $origin === '' || $destination === '') {
            $error = 'Please fill all required fields.';
        } else {
            $trackingId = generate_tracking_id($pdo);
            $stmt = $pdo->prepare(
                'INSERT INTO consignments (
                    tracking_id, sender_name, receiver_name, origin, destination, current_status,
                    current_location, status_updated_at, expected_delivery_date, show_expected_delivery,
                    payment_status, is_closed
                ) VALUES (
                    :tracking_id, :sender_name, :receiver_name, :origin, :destination, :current_status,
                    :current_location, NOW(), :expected_delivery_date, :show_expected_delivery,
                    :payment_status, 0
                )'
            );
            $stmt->execute([
                'tracking_id' => $trackingId,
                'sender_name' => $senderName,
                'receiver_name' => $receiverName,
                'origin' => $origin,
                'destination' => $destination,
                'current_status' => $currentStatus,
                'current_location' => $currentLocation,
                'expected_delivery_date' => $expectedDate,
                'show_expected_delivery' => $showExpected,
                'payment_status' => in_array($paymentStatus, ['Paid', 'Unpaid', 'Partial'], true) ? $paymentStatus : 'Unpaid',
            ]);
            $success = "Consignment created successfully. Tracking ID: {$trackingId}";
        }
    }
}

$consignments = $pdo->query('SELECT id, tracking_id, receiver_name, current_status, payment_status, status_updated_at, is_closed FROM consignments ORDER BY id DESC')->fetchAll();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../partials/header.php';
?>
<div class="container-fluid px-lg-5">
    <div class="row g-4">
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Create Consignment</h2>
                    <?php if ($success): ?><div class="alert alert-success"><?= esc($success); ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-danger"><?= esc($error); ?></div><?php endif; ?>

                    <form method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                        <input type="hidden" name="create_consignment" value="1">

                        <div class="col-12"><input name="sender_name" class="form-control" placeholder="Sender Name" required></div>
                        <div class="col-12"><input name="receiver_name" class="form-control" placeholder="Receiver Name" required></div>
                        <div class="col-6"><input name="origin" class="form-control" placeholder="Origin" required></div>
                        <div class="col-6"><input name="destination" class="form-control" placeholder="Destination" required></div>
                        <div class="col-12"><input name="current_status" class="form-control" placeholder="Current Status" value="Booked"></div>
                        <div class="col-12"><input name="current_location" class="form-control" placeholder="Last Known Location (admin only)"></div>
                        <div class="col-12"><input type="date" name="expected_delivery_date" class="form-control"></div>
                        <div class="col-12 form-check ms-2">
                            <input class="form-check-input" type="checkbox" id="show_expected_delivery" name="show_expected_delivery" checked>
                            <label class="form-check-label" for="show_expected_delivery">Show expected delivery to client</label>
                        </div>
                        <div class="col-12">
                            <select class="form-select" name="payment_status">
                                <option value="Unpaid">Unpaid</option>
                                <option value="Partial">Partial</option>
                                <option value="Paid">Paid</option>
                            </select>
                        </div>
                        <div class="col-12 d-grid"><button class="btn btn-primary" type="submit">Create</button></div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h5 mb-3">Consignments</h2>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                            <tr>
                                <th>Tracking ID</th>
                                <th>Receiver</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Updated At</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($consignments as $row): ?>
                                <tr>
                                    <td><?= esc($row['tracking_id']); ?></td>
                                    <td><?= esc($row['receiver_name']); ?></td>
                                    <td>
                                        <?= esc($row['current_status']); ?>
                                        <?php if ((int) $row['is_closed'] === 1): ?>
                                            <span class="badge text-bg-success">Closed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge text-bg-<?= payment_badge_class($row['payment_status']); ?>"><?= esc($row['payment_status']); ?></span></td>
                                    <td><?= esc($row['status_updated_at']); ?></td>
                                    <td>
                                        <a href="/admin/update-status.php?id=<?= (int) $row['id']; ?>" class="btn btn-sm btn-outline-primary">Update</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
