<?php
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $role = $_POST['role'] ?? '';
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && in_array($role, ['Admin','Employee'], true)) {
        $stmt = $conn->prepare('SELECT id, email, role, password_hash FROM employees WHERE email=? AND role=? LIMIT 2');
        $stmt->bind_param('ss', $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->num_rows === 1 ? $result->fetch_assoc() : null;
        if ($user && !empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            unset($_SESSION['csrf']);
            header('Location: ' . ($user['role'] === 'Admin' ? 'dashboard.php' : 'attendance.php'));
            exit;
        }
    }
    $error = 'Invalid login credentials';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Punch In-Out</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 350px;">
        <h2 class="text-center">Login</h2>
        <form method="POST">
            <?php echo csrfField(); ?>
            <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" autocomplete="current-password" required></div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <select name="role" class="form-select" required>
                    <option value="" disabled selected>Choose Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Employee">Employee</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <?php if (isset($error)) echo "<p class='text-danger mt-3'>$error</p>"; ?>
        </form>
    </div>
</body>
</html>
