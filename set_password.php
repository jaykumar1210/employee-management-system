<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/db.php';
$email = $argv[1] ?? ''; $password = rtrim(stream_get_contents(STDIN), "\r\n");
if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<12) { fwrite(STDERR,"Valid email and password of at least 12 characters required.\n"); exit(1); }
$hash = password_hash($password,PASSWORD_DEFAULT);
$stmt = $conn->prepare('UPDATE employees SET password_hash=? WHERE email=?');
$stmt->bind_param('ss',$hash,$email); $stmt->execute();
if ($stmt->affected_rows !== 1) { fwrite(STDERR,"Expected exactly one employee.\n"); exit(1); }
echo "Password updated.\n";
