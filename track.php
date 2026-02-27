<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$consignment = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request token. Please try again.';
    } else {
        $trackingId = strtoupper(trim($_POST['tracking_id'] ?? ''));

        $stmt = $pdo->prepare(
            'SELECT tracking_id, sender_name, receiver_name, origin, destination, current_status, expected_delivery_date, show_expected_delivery, payment_status, is_closed
             FROM consignments WHERE tracking_id = :tracking_id LIMIT 1'
        );
        $stmt->execute(['tracking_id' => $trackingId]);
        $consignment = $stmt->fetch();

        if (!$consignment) {
            $error = 'No consignment found for this tracking ID.';
        }
    }
}

$pageTitle = 'Tracking Result';
require_once __DIR__ . '/partials/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Tracking Details</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= esc($error); ?></div>
                    <?php elseif ($consignment): ?>
                        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="badge text-bg-primary px-3 py-2">ID: <?= esc($consignment['tracking_id']); ?></span>
                            <span class="badge text-bg-<?= payment_badge_class($consignment['payment_status']); ?> px-3 py-2">Payment: <?= esc($consignment['payment_status']); ?></span>
                            <span class="badge text-bg-<?= (int) $consignment['is_closed'] === 1 ? 'success' : 'info'; ?> px-3 py-2">
                                <?= (int) $consignment['is_closed'] === 1 ? 'Closed' : 'In Transit'; ?>
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6"><strong>Sender:</strong> <?= esc($consignment['sender_name']); ?></div>
                            <div class="col-md-6"><strong>Receiver:</strong> <?= esc($consignment['receiver_name']); ?></div>
                            <div class="col-md-6"><strong>Origin:</strong> <?= esc($consignment['origin']); ?></div>
                            <div class="col-md-6"><strong>Destination:</strong> <?= esc($consignment['destination']); ?></div>
                            <div class="col-12"><strong>Current Status:</strong> <?= esc($consignment['current_status']); ?></div>

                            <?php if ((int) $consignment['show_expected_delivery'] === 1 && $consignment['expected_delivery_date']): ?>
                                <div class="col-12"><strong>Expected Delivery:</strong> <?= esc($consignment['expected_delivery_date']); ?></div>
                            <?php endif; ?>
                        </div>

                        <p class="small text-muted mt-3 mb-0">
                            Note: For security, location details and status timestamp are hidden from client view.
                        </p>
                    <?php else: ?>
                        <div class="alert alert-info">Submit a tracking ID to view consignment details.</div>
                    <?php endif; ?>

                    <a href="/" class="btn btn-outline-secondary mt-3">Track Another</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
