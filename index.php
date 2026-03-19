<?php
/**
 * ClinicPro HIMS - Main Entry Point
 */

// Check if installed
if (!file_exists(__DIR__ . '/config/installed.lock') || !file_exists(__DIR__ . '/config/database.php')) {
    header('Location: install/index.php');
    exit;
}

// Redirect to login
header('Location: login.php');
exit;
