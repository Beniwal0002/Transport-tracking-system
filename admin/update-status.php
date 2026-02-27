<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM consignments WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$consignment = $stmt->fetch();

if (!$consignment) {
    redirect('/admin/dashboard.php');
}

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $message = ['type' => 'danger', 'text' => 'Invalid request token.'];
    } else {
        $status = trim($_POST['current_status'] ?? $consignment['current_status']);
        $location = trim($_POST['current_location'] ?? $consignment['current_location']);
        $paymentStatus = $_POST['payment_status'] ?? $consignment['payment_status'];
        $expectedDate = $_POST['expected_delivery_date'] ?: null;
        $showExpected = isset($_POST['show_expected_delivery']) ? 1 : 0;

        $isDelivered = strcasecmp($status, 'Delivered') === 0;

        $update = $pdo->prepare(
            'UPDATE consignments
             SET current_status = :current_status,
                 current_location = :current_location,
                 payment_status = :payment_status,
                 expected_delivery_date = :expected_delivery_date,
                 show_expected_delivery = :show_expected_delivery,
                 status_updated_at = NOW(),
                 delivered_at = CASE WHEN :is_delivered = 1 THEN NOW() ELSE delivered_at END,
                 is_closed = CASE WHEN :is_delivered = 1 THEN 1 ELSE is_closed END
             WHERE id = :id'
        );
        $update->execute([
            'current_status' => $status,
            'current_location' => $location,
            'payment_status' => in_array($paymentStatus, ['Paid', 'Unpaid', 'Partial'], true) ? $paymentStatus : 'Unpaid',
            'expected_delivery_date' => $expectedDate,
            'show_expected_delivery' => $showExpected,
            'is_delivered' => $isDelivered ? 1 : 0,
            'id' => $id,
        ]);

        $message = ['type' => 'success', 'text' => 'Consignment updated successfully.'];
        $stmt->execute(['id' => $id]);
        $consignment = $stmt->fetch();
    }
}

$pageTitle = 'Update Consignment';
require_once __DIR__ . '/../partials/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Update <?= esc($consignment['tracking_id']); ?></h1>

                    <?php if ($message): ?>
                        <div class="alert alert-<?= esc($message['type']); ?>"><?= esc($message['text']); ?></div>
                    <?php endif; ?>

                    <form method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                        <div class="col-md-6">
                            <label class="form-label">Current Status</label>
                            <input name="current_status" class="form-control" value="<?= esc($consignment['current_status']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Current Location (Admin only)</label>
                            <input name="current_location" class="form-control" value="<?= esc($consignment['current_location']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <?php foreach (['Unpaid', 'Partial', 'Paid'] as $status): ?>
                                    <option value="<?= esc($status); ?>" <?= $consignment['payment_status'] === $status ? 'selected' : ''; ?>><?= esc($status); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Expected Delivery</label>
                            <input type="date" name="expected_delivery_date" class="form-control" value="<?= esc((string) $consignment['expected_delivery_date']); ?>">
                        </div>
                        <div class="col-12 form-check ms-2">
                            <input class="form-check-input" type="checkbox" id="show_expected_delivery" name="show_expected_delivery" <?= (int) $consignment['show_expected_delivery'] === 1 ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="show_expected_delivery">Show expected delivery date to client</label>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Save Changes</button>
                            <a class="btn btn-outline-secondary" href="/admin/dashboard.php">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
