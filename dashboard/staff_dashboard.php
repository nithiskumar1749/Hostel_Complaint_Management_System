<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../classes/User.php";

$userObj = new User();
$staffId = (int)$_SESSION['user_id'];
$attendanceMsg = "";

// Handle Check-in / Leave submission
if (isset($_POST['mark_duty'])) {
    $dutyStatus = $_POST['status'] ?? 'Present';
    if ($userObj->markAttendance($staffId, $dutyStatus)) {
        if ($dutyStatus === 'Present') {
            require_once "../classes/Complaint.php";
            $complaintObj = new Complaint();
            $backlogCount = $complaintObj->assignBacklogToStaff($staffId, $_SESSION['department']);
            if ($backlogCount > 0) {
                $attendanceMsg = "Checked in as Present! " . $backlogCount . " pending complaint(s) in " . htmlspecialchars($_SESSION['department']) . " were automatically assigned to you.";
            } else {
                $attendanceMsg = "Checked in as Present! Your status is now On Duty.";
            }
        } else {
            $attendanceMsg = "Your attendance has been recorded as: " . htmlspecialchars($dutyStatus);
        }
    } else {
        $attendanceMsg = "Failed to update attendance status.";
    }
}

$todayAttendance = $userObj->getTodayAttendance($staffId);
$isPresent = ($todayAttendance && $todayAttendance['status'] === 'Present');
?>

<!DOCTYPE html>
<html>

<head>
    <title>Staff Dashboard | SSN HCMS</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/cards.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/forms.css">
    <link rel="stylesheet" href="../css/tables.css">
    <link rel="stylesheet" href="../css/auth.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>

<body>

    <div class="container">

        <div class="hero-dashboard">
            <div>
                <h1>🔧 Staff Dashboard</h1>
                <p>Manage complaints assigned to your department.</p>
            </div>
            <a href="../auth/logout.php" class="logout-btn">
                Logout
            </a>
        </div>

        <?php if (!empty($attendanceMsg)): ?>
            <div class="card" style="margin-bottom: 20px; padding: 14px 20px; background-color: #f0fdf4; border-left: 4px solid #22c55e; color: #15803d; font-weight: 500;">
                <?php echo htmlspecialchars($attendanceMsg); ?>
            </div>
        <?php endif; ?>

        <!-- ATTENDANCE & DUTY CARD -->
        <div class="card" style="margin-bottom: 24px; padding: 20px; border-left: 5px solid <?php echo $isPresent ? '#22c55e' : '#f59e0b'; ?>;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h3 style="margin: 0 0 6px 0; display: flex; align-items: center; gap: 8px;">
                        📅 Daily Duty & Attendance:
                        <?php if ($isPresent): ?>
                            <span style="color: #16a34a; font-size: 16px; font-weight: 600;">🟢 On Duty (Present)</span>
                        <?php else: ?>
                            <span style="color: #d97706; font-size: 16px; font-weight: 600;">⚠️ Not Checked In</span>
                        <?php endif; ?>
                    </h3>
                    <p style="margin: 0; color: #64748b; font-size: 14px;">
                        <?php if ($isPresent): ?>
                            Checked in today at <?php echo date('h:i A', strtotime($todayAttendance['check_in_time'])); ?>. New complaints in <strong><?php echo htmlspecialchars($_SESSION['department']); ?></strong> can be automatically assigned to you.
                        <?php else: ?>
                            Mark yourself present so the system knows you are on campus to receive auto-assigned tasks.
                        <?php endif; ?>
                    </p>
                </div>

                <div>
                    <?php if (!$isPresent): ?>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="status" value="Present">
                            <button type="submit" name="mark_duty" class="btn" style="background-color: #16a34a; color: white;">
                                ✅ Check-In for Duty (Mark Present)
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="status" value="On Leave">
                            <button type="submit" name="mark_duty" class="btn" style="background-color: #64748b; color: white;" onclick="return confirm('Mark yourself on leave for today? You will not be auto-assigned complaints.');">
                                Mark On Leave
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="stats">

            <div class="stat-card total">
                <h4>Staff Name</h4>
                <h2><?php echo htmlspecialchars($_SESSION['name']); ?></h2>
            </div>

            <div class="stat-card progress">
                <h4>Duty Status</h4>
                <h2><?php echo $isPresent ? 'On Duty' : 'Off Duty'; ?></h2>
            </div>

            <div class="stat-card resolved">
                <h4>
                    <?php
                    switch ($_SESSION['department']) {
                        case "Electrical":
                            echo "⚡ Electrical Department";
                            break;
                        case "Plumbing":
                            echo "🚰 Plumbing Department";
                            break;
                        case "Internet":
                            echo "🌐 Internet Department";
                            break;
                        default:
                            echo "🛠️ Maintenance Department";
                    }
                    ?>
                </h4>
                <h2><?php echo htmlspecialchars($_SESSION['department']); ?></h2>
            </div>

        </div>

        <div class="card">
            <div class="welcome-header">
                <div>
                    <h2>🔧 Assigned Complaints</h2>
                    <p>View complaints assigned to your department and update their status.</p>
                </div>
                <a href="../staff/my_complaints.php" class="btn">
                    Open Complaints
                </a>
            </div>
        </div>

    </div>

</body>
</html>
