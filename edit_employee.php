<?php
require_once __DIR__ . '/security.php';
requireRole('Admin');
require_once __DIR__ . '/db.php';


$emp_id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM employees WHERE id=?');
$stmt->bind_param('i', $emp_id); $stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
if (!$employee) { http_response_code(404); exit('Employee not found.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    $first = trim((string)($_POST['first_name'] ?? '')); $last = trim((string)($_POST['last_name'] ?? ''));
    $name = $first . ' ' . $last;
    $email = trim((string)($_POST['email'] ?? ''));
    $address = (string)($_POST['address'] ?? ''); $phone = (string)($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? ''; $pay = filter_var($_POST['pay_rate'] ?? null, FILTER_VALIDATE_FLOAT);
    if (!$first || !$last || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role,['Admin','Employee'],true) || $pay === false || $pay < 0) { http_response_code(422); exit('Invalid employee details.'); }
    $stmt = $conn->prepare('UPDATE employees SET first_name=?,last_name=?,name=?,email=?,address=?,phone=?,role=?,pay_rate=? WHERE id=?');
    $stmt->bind_param('sssssssdi',$first,$last,$name,$email,$address,$phone,$role,$pay,$emp_id);
    $stmt->execute();
    header('Location: employee_management.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'admin_menu.php'; ?>
<div class="edit_emp" style="margin-left: 250px;">
    <div class="container my-5">
        <h2>Edit Employee</h2>
        <form method="POST">
            <?php echo csrfField(); ?>
            <div class="mb-4">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" name="first_name" value="<?php echo h($employee['first_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" name="last_name" value="<?php echo h($employee['last_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo h($employee['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" name="address" value="<?php echo h($employee['address']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" value="<?php echo h($employee['phone']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-control" name="role">
                    <option value="Employee" <?php echo ($employee['role'] == 'Employee') ? 'selected' : ''; ?>>Employee</option>
                    <option value="Admin" <?php echo ($employee['role'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="pay_rate" class="form-label">Hourly Pay Rate</label>
                <input type="number" step="0.01" class="form-control" name="pay_rate" value="<?php echo h($employee['pay_rate']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
</body>
</html>
