<?php
require_once __DIR__ . '/security.php';
requireRole('Admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
requireCSRF(); require_once __DIR__ . '/db.php';
$first = trim((string)($_POST['first_name'] ?? '')); $last = trim((string)($_POST['last_name'] ?? ''));
$name = $first . ' ' . $last; $email = trim((string)($_POST['email'] ?? ''));
$phone = (string)($_POST['phone'] ?? ''); $address = (string)($_POST['address'] ?? '');
$password = (string)($_POST['password'] ?? ''); $pay = filter_var($_POST['pay_rate'] ?? null, FILTER_VALIDATE_FLOAT);
if (!$first || !$last || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<12 || $pay === false || $pay<0) { http_response_code(422); exit('Invalid employee details.'); }
$hash = password_hash($password,PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO employees (first_name,last_name,name,email,phone,address,role,pay_rate,password_hash) VALUES (?,?,?,?,?,?,'Employee',?,?)");
$stmt->bind_param('ssssssds',$first,$last,$name,$email,$phone,$address,$pay,$hash); $stmt->execute();
header('Location: employee_management.php'); exit;
