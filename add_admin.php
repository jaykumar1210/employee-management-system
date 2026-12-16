<?php
require_once __DIR__ . '/security.php';
requireRole('Admin');
// Admin accounts are employee records, not the legacy admins table.
header('Location: employee_management.php');
exit;
