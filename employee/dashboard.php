<?php
session_start();
require_once '../includes/auth.php';
require_once '../includes/database.php';

if (!Auth::isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$user = $_SESSION['user'];
$db = new Database();

// Get current payroll rate
$db->query("SELECT hourly_rate_pkr FROM payroll_settings WHERE user_id = :user_id ORDER BY effective_date DESC LIMIT 1");
$db->bind(':user_id', $user['id']);
$payrollSetting = $db->single();
$hourlyRate = $payrollSetting['hourly_rate_pkr'] ?? 0;

// Get weekly hours
$weekStart = date('Y-m-d', strtotime('monday this week'));
$weekEnd = date('Y-m-d', strtotime('sunday this week'));

$db->query("SELECT SUM(hours_worked) as total_hours FROM time_logs WHERE user_id = :user_id AND date BETWEEN :start AND :end");
$db->bind(':user_id', $user['id']);
$db->bind(':start', $weekStart);
$db->bind(':end', $weekEnd);
$weeklyHours = $db->single()['total_hours'] ?? 0;
$weeklyEarnings = $weeklyHours * $hourlyRate;

// Get recent time logs
$db->query("SELECT * FROM time_logs WHERE user_id = :user_id ORDER BY date DESC LIMIT 10");
$db->bind(':user_id', $user['id']);
$recentLogs = $db->resultSet();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - TeamFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">TeamFlow Employee</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Employee Dashboard</h2>
        
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>PKR <?php echo number_format($weeklyEarnings, 2); ?></h4>
                                <p>This Week's Earnings</p>
                            </div>
                            <i class="fas fa-money-bill fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo number_format($weeklyHours, 2); ?> hrs</h4>
                                <p>Hours This Week</p>
                            </div>
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>PKR <?php echo number_format($hourlyRate, 2); ?></h4>
                                <p>Hourly Rate</p>
                            </div>
                            <i class="fas fa-tachometer-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Time Logs -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Time Logs</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recentLogs): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Hours Worked</th>
                                            <th>Earnings (PKR)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentLogs as $log): ?>
                                            <tr>
                                                <td><?php echo date('M j, Y', strtotime($log['date'])); ?></td>
                                                <td><?php echo number_format($log['hours_worked'], 2); ?></td>
                                                <td>PKR <?php echo number_format($log['hours_worked'] * $hourlyRate, 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No time logs found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="profile.php" class="btn btn-outline-primary">
                                <i class="fas fa-user me-2"></i>Update Profile
                            </a>
                            <a href="timesheet.php" class="btn btn-outline-success">
                                <i class="fas fa-file-alt me-2"></i>View Timesheet
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>