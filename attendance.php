<?php
require_once __DIR__ . '/security.php';
requireRole('Employee'); require_once __DIR__ . '/db.php';
$emp_id = (int)$_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    $action = $_POST['action'] ?? '';
    if (!in_array($action,['punch_in','punch_out'],true)) { http_response_code(400); exit('Invalid action.'); }
    $conn->begin_transaction();
    try {
        $lock = $conn->prepare("SELECT id FROM employees WHERE id=? AND role='Employee' FOR UPDATE");
        $lock->bind_param('i',$emp_id); $lock->execute();
        if (!$lock->get_result()->fetch_assoc()) throw new RuntimeException('Employee not found.');
        $stmt = $conn->prepare("SELECT id FROM attendance WHERE emp_id=? AND punch_out_time IS NULL LIMIT 1");
        $stmt->bind_param('i',$emp_id); $stmt->execute(); $open = $stmt->get_result()->fetch_assoc();
        if ($action === 'punch_in' && !$open) {
            $stmt = $conn->prepare('INSERT INTO attendance(emp_id,punch_in_time) VALUES (?,NOW())');
            $stmt->bind_param('i',$emp_id); $stmt->execute();
        } elseif ($action === 'punch_out' && $open) {
            $stmt = $conn->prepare('UPDATE attendance SET punch_out_time=NOW() WHERE emp_id=? AND punch_out_time IS NULL');
            $stmt->bind_param('i',$emp_id); $stmt->execute();
        }
        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback(); error_log($e->getMessage()); http_response_code(500); exit('Unable to save attendance.');
    }
    session_unset(); session_destroy(); header('Location: index.php'); exit;
}
$stmt = $conn->prepare('SELECT * FROM attendance WHERE emp_id=? ORDER BY punch_in_time DESC');
$stmt->bind_param('i',$emp_id); $stmt->execute(); $result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            max-width: 600px;
            margin: 50px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-punch {
            width: 48%;
        }
        .attendance-table {
            margin-top: 20px;
        }
        .attendance-table th, .attendance-table td {
            text-align: center;
        }
        .table-container {
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Punch In/Out Section -->
        <div class="card">
            <div class="card-header text-center bg-primary text-white">
                <h4>Attendance System</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <form method="POST" class="d-inline">
                        <?php echo csrfField(); ?>
                        <button type="submit" name="action" value="punch_in" class="btn btn-success btn-punch me-2">
                            <i class="bi bi-play-circle"></i> Punch In
                        </button>
                    </form>
                    <form method="POST" class="d-inline">
                        <?php echo csrfField(); ?>
                        <button type="submit" name="action" value="punch_out" class="btn btn-danger btn-punch">
                            <i class="bi bi-stop-circle"></i> Punch Out
                        </button>
                    </form>
                </div>
                <p class="text-muted text-center">
                    Use the buttons above to log your attendance.
                </p>
            </div>
        </div>

        <!-- Attendance History Section -->
        <div class="card">
            <div class="card-header text-center bg-secondary text-white">
                <h4>Attendance History</h4>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered attendance-table">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Punch In</th>
                                <th>Punch Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0) {
                                $count = 1;
                                while ($row = $result->fetch_assoc()) {
                                    $status = empty($row['punch_out_time']) ? 'In Progress' : 'Completed';
                                    $statusClass = empty($row['punch_out_time']) ? 'warning' : 'success';
                                    echo "
                                        <tr>
                                            <td>{$count}</td>
                                            <td>{$row['punch_in_time']}</td>
                                            <td>" . ($row['punch_out_time'] ?? 'N/A') . "</td>
                                            <td><span class='badge bg-$statusClass'>$status</span></td>
                                        </tr>";
                                    $count++;
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted'>No attendance records found.</td></tr>";
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
