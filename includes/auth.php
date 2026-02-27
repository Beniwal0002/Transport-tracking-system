<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

if (!is_admin_logged_in()) {
    redirect('/admin/login.php');
}
