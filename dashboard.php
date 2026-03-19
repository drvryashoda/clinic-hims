<?php
/**
 * ClinicPro HIMS - Dashboard Router
 */
session_start();
require_once __DIR__ . '/includes/auth.php';
auth()->requireLogin();

$role = auth()->getRole();
$redirects = [
    'superadmin'     => 'modules/superadmin/dashboard.php',
    'doctor'         => 'modules/doctor/dashboard.php',
    'receptionist'   => 'modules/receptionist/dashboard.php',
    'pharmacist'     => 'modules/pharmacy/dashboard.php',
    'lab_technician' => 'modules/lab/dashboard.php',
];

$target = $redirects[$role] ?? 'login.php';
header("Location: $target");
exit;
