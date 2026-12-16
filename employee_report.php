<?php
require_once __DIR__ . '/security.php';
requireRole('Admin');
require_once __DIR__ . '/db.php';
$emp_id = (int)($_GET['id'] ?? 0);
if (!$emp_id) { http_response_code(400); exit('Invalid employee.'); }
$stmt = $conn->prepare('SELECT e.name, a.punch_in_time, a.punch_out_time FROM attendance a JOIN employees e ON a.emp_id=e.id WHERE a.emp_id=? ORDER BY a.punch_in_time DESC');
$stmt->bind_param('i', $emp_id); $stmt->execute();
$result = $stmt->get_result();
function calculateHoursWorked($in, $out) {
    if (!$out) return 'In progress';
    $minutes = max(0, (int)floor((strtotime($out)-strtotime($in))/60));
    return intdiv($minutes,60) . ' hours ' . ($minutes%60) . ' minutes';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light">
    <?php include 'admin_menu.php'; ?>

    <!-- Sidebar Navigation (Same as before) -->
    <!-- ... -->

    <!-- Main Content -->
    <div class="Emp_reports" style="margin-left: 250px;">
        <div class="container my-5">
            <h2 class="mb-4">Attendance Report</h2>
            
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Punch In</th>
                        <th>Punch Out</th>
                        <th>Total Hours Worked</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) {
                        // Get date
                        $date = new DateTime($row['punch_in_time']);
                        $total_hours = calculateHoursWorked($row['punch_in_time'], $row['punch_out_time']);
                    ?>
                    <tr>
                        <td><?php echo $date->format('Y-m-d'); ?></td>
                        <td><?php echo $date->format('H:i'); ?></td>
                        <td><?php echo $row['punch_out_time'] ? (new DateTime($row['punch_out_time']))->format('H:i') : '—'; ?></td>
                        <td><?php echo $total_hours; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
