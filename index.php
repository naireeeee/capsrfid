<?php
session_start();

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/app_settings.php";

if (isset($_SESSION["user_id"]) && isset($_SESSION["role"])) {
    redirectByRole($_SESSION["role"]);
}

$school_name = getSystemSetting($conn, "school_name", "Attendance Monitoring System");
$school_logo = getSystemSetting($conn, "school_logo", "assets/images/logo.png");

$portal_bg_start = getSystemSetting($conn, "portal_bg_start", "#173b7a");
$portal_bg_end = getSystemSetting($conn, "portal_bg_end", "#07152f");
$portal_bg_accent = getSystemSetting($conn, "portal_bg_accent", "#073d45");

function safeHexColorIndex($color, $default) {
    return preg_match('/^#[a-fA-F0-9]{6}$/', $color) ? $color : $default;
}

$portal_bg_start = safeHexColorIndex($portal_bg_start, "#173b7a");
$portal_bg_end = safeHexColorIndex($portal_bg_end, "#07152f");
$portal_bg_accent = safeHexColorIndex($portal_bg_accent, "#073d45");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($school_name); ?> | Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        :root {
            --bg-start: <?php echo htmlspecialchars($portal_bg_start); ?>;
            --bg-end: <?php echo htmlspecialchars($portal_bg_end); ?>;
            --bg-accent: <?php echo htmlspecialchars($portal_bg_accent); ?>;

            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --green: #16a34a;
            --green-dark: #15803d;
            --dark: #0f172a;
            --dark-hover: #1e293b;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.30), transparent 30%),
                radial-gradient(circle at bottom right, var(--bg-accent), transparent 32%),
                linear-gradient(135deg, var(--bg-start), var(--bg-end));
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 28px;
            color: var(--text);
            overflow-x: hidden;
        }

        .portal-shell {
            width: 100%;
            max-width: 1180px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 470px;
            gap: 44px;
            align-items: center;
        }

        .portal-intro {
            color: #ffffff;
            padding: 20px 10px;
        }

        .school-brand {
            display: grid;
            grid-template-columns: 92px minmax(0, 1fr);
            align-items: center;
            gap: 22px;
            margin-bottom: 24px;
        }

        .school-logo-large {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid rgba(255, 255, 255, 0.65);
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 7px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .school-logo-large img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }

        .portal-intro h1 {
            margin: 0;
            font-size: clamp(34px, 3.3vw, 48px);
            line-height: 1.08;
            font-weight: 900;
            letter-spacing: -0.8px;
            text-shadow: 0 10px 28px rgba(0, 0, 0, 0.22);
            max-width: 760px;
        }

        .portal-tagline {
            margin: 10px 0 0;
            color: #dbeafe;
            font-size: 20px;
            line-height: 1.4;
            font-weight: 800;
        }

        .portal-description {
            margin: 26px 0 0;
            max-width: 680px;
            color: #e0f2fe;
            font-size: 18px;
            line-height: 1.65;
            font-weight: 700;
        }

        .portal-features {
            margin-top: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            padding: 10px 15px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffffff;
            font-weight: 900;
            backdrop-filter: blur(12px);
        }

        .feature-pill i {
            color: #93c5fd;
        }

        .home-card {
            width: 100%;
            background: rgba(255, 255, 255, 0.97);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 30px;
            padding: 34px;
            box-shadow: 0 28px 90px rgba(0, 0, 0, 0.30);
            text-align: center;
        }

        .card-logo-wrap {
            width: 98px;
            height: 98px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #dbeafe;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            overflow: hidden;
        }

        .card-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }

        .home-card h2 {
            margin: 0;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 900;
            color: var(--text);
        }

        .home-card .subtitle {
            color: var(--muted);
            margin: 10px 0 26px;
            line-height: 1.5;
            font-size: 16px;
        }

        .btn-grid {
            display: grid;
            gap: 14px;
        }

        .portal-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            text-decoration: none;
            min-height: 60px;
            padding: 14px 18px;
            border-radius: 16px;
            font-weight: 900;
            color: #ffffff;
            font-size: 16px;
            transition: 0.18s ease;
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.12);
        }

        .portal-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.03);
        }

        .btn-left {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .btn-icon {
            width: 38px;
            height: 38px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .btn-arrow {
            opacity: 0.85;
            flex-shrink: 0;
        }

        .btn-admin {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }

        .btn-teacher {
            background: linear-gradient(135deg, #16a34a, #15803d);
        }

        .btn-kiosk {
            background: linear-gradient(135deg, #0f172a, #1e293b);
        }

        .portal-footer-note {
            margin-top: 22px;
            padding: 13px 14px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: #64748b;
            font-size: 13px;
            line-height: 1.45;
        }

        .portal-footer-note strong {
            color: #334155;
        }

        @media (max-width: 1050px) {
            body {
                align-items: flex-start;
            }

            .portal-shell {
                grid-template-columns: 1fr;
                max-width: 640px;
                gap: 26px;
            }

            .portal-intro {
                text-align: center;
                padding-top: 0;
            }

            .school-brand {
                grid-template-columns: 1fr;
                justify-items: center;
                gap: 14px;
            }

            .portal-intro h1 {
                margin-left: auto;
                margin-right: auto;
            }

            .portal-description {
                margin-left: auto;
                margin-right: auto;
            }

            .portal-features {
                justify-content: center;
            }
        }

        @media (max-width: 620px) {
            body {
                padding: 16px;
            }

            .portal-shell {
                gap: 20px;
            }

            .school-logo-large {
                width: 78px;
                height: 78px;
            }

            .portal-intro h1 {
                font-size: 29px;
                letter-spacing: -0.4px;
            }

            .portal-tagline {
                font-size: 16px;
            }

            .portal-description {
                font-size: 15px;
                line-height: 1.55;
                margin-top: 18px;
            }

            .portal-features {
                display: none;
            }

            .home-card {
                padding: 24px 18px;
                border-radius: 24px;
            }

            .card-logo-wrap {
                width: 88px;
                height: 88px;
            }

            .home-card h2 {
                font-size: 23px;
            }

            .portal-btn {
                min-height: 56px;
                font-size: 15px;
                padding: 12px 14px;
            }

            .btn-icon {
                width: 34px;
                height: 34px;
            }
        }
    </style>
</head>
<body>

<div class="portal-shell">

    <section class="portal-intro">
        <div class="school-brand">
            <div class="school-logo-large">
                <img
                    src="<?php echo htmlspecialchars($school_logo); ?>"
                    alt="School Logo"
                    onerror="this.src='assets/images/logo.png'"
                >
            </div>

            <div>
                <h1><?php echo htmlspecialchars($school_name); ?></h1>
                <div class="portal-tagline">Smart RFID Attendance Monitoring Portal</div>
            </div>
        </div>

        <div class="portal-description">
            Manage student and teacher attendance records, monitor RFID kiosk activity,
            and access the correct portal for your role.
        </div>

        <div class="portal-features">
            <div class="feature-pill">
                <i class="fa-solid fa-id-card"></i>
                RFID Ready
            </div>

            <div class="feature-pill">
                <i class="fa-solid fa-clock"></i>
                Philippine Time
            </div>

            <div class="feature-pill">
                <i class="fa-solid fa-shield-halved"></i>
                Role-Based Access
            </div>
        </div>
    </section>

    <main class="home-card">
        <div class="card-logo-wrap">
            <img
                src="<?php echo htmlspecialchars($school_logo); ?>"
                alt="School Logo"
                onerror="this.src='assets/images/logo.png'"
            >
        </div>

        <h2>Attendance Monitoring System</h2>
        <p class="subtitle">Select your portal to continue.</p>

        <div class="btn-grid">
            <a href="admin/login.php" class="portal-btn btn-admin">
                <span class="btn-left">
                    <span class="btn-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </span>
                    <span>Admin / Principal Login</span>
                </span>

                <i class="fa-solid fa-arrow-right btn-arrow"></i>
            </a>

            <a href="teacher/login.php" class="portal-btn btn-teacher">
                <span class="btn-left">
                    <span class="btn-icon">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </span>
                    <span>Teacher Login</span>
                </span>

                <i class="fa-solid fa-arrow-right btn-arrow"></i>
            </a>

            <a href="kiosk.php" class="portal-btn btn-kiosk">
                <span class="btn-left">
                    <span class="btn-icon">
                        <i class="fa-solid fa-id-card"></i>
                    </span>
                    <span>Open RFID Kiosk</span>
                </span>

                <i class="fa-solid fa-arrow-right btn-arrow"></i>
            </a>
        </div>

        <div class="portal-footer-note">
            <strong>Reminder:</strong> Use the RFID kiosk for student and teacher attendance scanning.
        </div>
    </main>

</div>

</body>
</html>