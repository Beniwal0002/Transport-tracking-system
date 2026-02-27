<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Track Your Shipment';
require_once __DIR__ . '/partials/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-3">Track Consignment</h1>
                    <p class="text-muted">Enter your tracking ID to view current shipment details.</p>
                    <form action="/track.php" method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                        <div class="col-12">
                            <label for="tracking_id" class="form-label">Tracking ID</label>
                            <input type="text" class="form-control form-control-lg" id="tracking_id" name="tracking_id" required placeholder="e.g. TRK240701ABC123">
                        </div>
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Track Now</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
