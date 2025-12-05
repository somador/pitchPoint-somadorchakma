<?php
declare(strict_types=1);

/**
 * PHPUnit bootstrap file
 * Loads database connection + Project model for all tests.
 */

// DB connection (you already confirmed this path)
require_once __DIR__ . '/../pitchpoint_staff/config/db.php';

// Project model – ADJUSTED PATH
require_once __DIR__ . '/../pitchpoint_staff/app/models/Project.php';

