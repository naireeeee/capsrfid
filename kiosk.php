<?php
require_once "config/db.php";
require_once "includes/functions.php";
require_once "includes/app_settings.php";

date_default_timezone_set("Asia/Manila");

$current_date = date("F d, Y");
$current_time = date("h:i A");

$school_name = getSystemSetting($conn, "school_name", "Attendance Monitoring System");
$school_logo = getSystemSetting($conn, "school_logo", "assets/images/logo.png");

$kiosk_bg_start = getSystemSetting($conn, "kiosk_bg_start", "#173b7a");
$kiosk_bg_end = getSystemSetting($conn, "kiosk_bg_end", "#07152f");
$kiosk_bg_accent = getSystemSetting($conn, "kiosk_bg_accent", "#073d45");

function safeHexColor($color, $default) {
    return preg_match('/^#[a-fA-F0-9]{6}$/', $color) ? $color : $default;
}

$kiosk_bg_start = safeHexColor($kiosk_bg_start, "#173b7a");
$kiosk_bg_end = safeHexColor($kiosk_bg_end, "#07152f");
$kiosk_bg_accent = safeHexColor($kiosk_bg_accent, "#073d45");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RFID Kiosk | <?php echo htmlspecialchars($school_name); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome 4.7 for fa fa-user -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Local Kiosk CSS -->
    <link rel="stylesheet" href="assets/css/kiosk.css">

    <style>
        :root {
            --kiosk-bg-start: <?php echo htmlspecialchars($kiosk_bg_start); ?>;
            --kiosk-bg-end: <?php echo htmlspecialchars($kiosk_bg_end); ?>;
            --kiosk-bg-accent: <?php echo htmlspecialchars($kiosk_bg_accent); ?>;
        }
    </style>
</head>
<body>

<div class="kiosk-page" id="kioskPage">

    <input
        type="text"
        id="rfidInput"
        autocomplete="off"
        inputmode="none"
        aria-hidden="true"
    >

    <header class="kiosk-header">
        <div class="kiosk-brand">
            <div class="brand-logo-wrap">
                <img
                    src="<?php echo htmlspecialchars($school_logo); ?>"
                    alt="School Logo"
                    onerror="this.src='assets/images/logo.png'"
                >
            </div>

            <div class="brand-text">
                <h1><?php echo htmlspecialchars($school_name); ?></h1>
                <p>Smart RFID Attendance Kiosk</p>

                <div class="brand-counts">
                    <div class="brand-count-item">
                        <span>Teachers</span>
                        <strong id="teachersInCount">0</strong>
                    </div>

                    <div class="brand-count-item">
                        <span>Students</span>
                        <strong id="studentsInCount">0</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="kiosk-top-right">
            <div class="kiosk-clock">
                <div id="currentTime"><?php echo htmlspecialchars($current_time); ?></div>
                <span id="currentDate"><?php echo htmlspecialchars($current_date); ?></span>
                <small>Philippine Time</small>
            </div>
        </div>
    </header>

    <main class="kiosk-main">

        <section class="scan-panel" id="scanPanel">
            <div class="scan-icon" id="scanIcon">
                <span class="scan-symbol">▣</span>
            </div>

            <div class="scan-copy">
                <h2 id="mainMessage">Tap Your RFID Card</h2>
                <p id="subMessage">Please tap your RFID card on the scanner to record attendance.</p>
            </div>

            <div class="scanner-status">
                <span class="pulse-dot"></span>
                <span id="scannerStatus">Scanner Ready</span>
            </div>
        </section>

        <section class="student-panel" id="studentPanel">
            <div class="student-photo-section">
                <div class="student-photo-wrap">
                    <div class="default-user-icon" id="defaultUserIcon">
                        <i class="fa fa-user"></i>
                    </div>

                    <img
                        id="studentPhoto"
                        class="student-photo-img"
                        src=""
                        alt=""
                        aria-hidden="true"
                    >
                </div>

                <div class="photo-label">
                    Student / Teacher Photo
                </div>
            </div>

            <div class="student-info">
                <div class="status-badge" id="attendanceBadge">
                    Waiting
                </div>

                <h3 id="studentName">Student / Teacher Name</h3>

                <div class="student-meta">
                    <div class="meta-pill">
                        <span class="meta-icon">◆</span>
                        <span id="studentGrade">Student or Teacher</span>
                    </div>

                    <div class="meta-pill">
                        <span class="meta-icon">▦</span>
                        <span id="studentSection">Section / Faculty</span>
                    </div>
                </div>

                <div class="attendance-result">
                    <div class="attendance-result-label">
                        Attendance Result
                    </div>

                    <h4 id="attendanceAction">No scan yet</h4>
                    <p id="attendanceTime">--:-- --</p>
                </div>
            </div>
        </section>

    </main>

</div>

<script src="assets/js/kiosk.js"></script>

</body>
</html>