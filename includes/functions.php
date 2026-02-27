<?php

declare(strict_types=1);

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function esc(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function generate_tracking_id(PDO $pdo): string
{
    do {
        $trackingId = 'TRK' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM consignments WHERE tracking_id = :tracking_id');
        $stmt->execute(['tracking_id' => $trackingId]);
    } while ((int) $stmt->fetchColumn() > 0);

    return $trackingId;
}

function payment_badge_class(string $status): string
{
    return match ($status) {
        'Paid' => 'success',
        'Partial' => 'warning',
        default => 'danger',
    };
}
