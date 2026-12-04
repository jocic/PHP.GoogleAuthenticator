<?php
/**
 * Google Authenticator - Demo Login Form
 *
 * A small, self-contained demo showing how to integrate the library into a
 * typical two-factor authentication flow:
 *
 *   1. Enrollment  - generate a secret, show a QR code, verify the first code.
 *   2. Verification - validate the code the user enters.
 *   3. Authenticated - welcome screen with logout.
 *
 * Run with the PHP built-in server:
 *
 *   php -S localhost:8080 -t other/demo
 *
 * Then open http://localhost:8080 in your browser.
 */

session_start();

// Autoload the library and its dependencies.
require_once __DIR__ . '/../../source/Autoload.php';

$encodersAutoload = __DIR__ . '/../../dependencies/jocic/encoders/source/Autoload.php';
if (file_exists($encodersAutoload)) {
    require_once $encodersAutoload;
}

use Jocic\GoogleAuthenticator\Account;
use Jocic\GoogleAuthenticator\Secret;
use Jocic\GoogleAuthenticator\Validator;

// Initialize state.
if (!isset($_SESSION['state'])) {
    $_SESSION['state'] = 'enroll';
}

$message = '';
$error   = '';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Handle logout / reset.
if ($action === 'reset' || $action === 'logout') {
    session_destroy();
    session_start();
    $_SESSION['state'] = 'enroll';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Handle code verification.
if ($action === 'verify' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $code   = trim($_POST['code'] ?? '');
    $secret = $_SESSION['secret'] ?? '';

    if (strlen($code) !== 6 || !preg_match('/^\d{6}$/', $code)) {
        $error = 'Please enter a valid 6-digit code.';
    } else {
        $account   = new Account('Demo App', 'user@demo.com', $secret);
        $validator = new Validator();

        if ($validator->isValid($code, $account)) {
            $_SESSION['state'] = 'authenticated';
            $message = 'Authentication successful!';
        } else {
            $error = 'Invalid code. Please try again.';
        }
    }
}

// Enrollment: generate a secret if we don't have one yet.
if ($_SESSION['state'] === 'enroll' && !isset($_SESSION['secret'])) {
    $secret = new Secret();
    $_SESSION['secret'] = $secret->getValue();
}

// Generate a QR code for the enrollment screen.
$qrBase64 = '';
$secret    = $_SESSION['secret'] ?? '';

if ($_SESSION['state'] === 'enroll' && $secret !== '') {
    $otpUri = 'otpauth://totp/Demo%20App:user@demo.com?secret=' . $secret . '&issuer=Demo%20App';
    $qrUrl  = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . rawurlencode($otpUri);
    $qrData = @file_get_contents($qrUrl);

    if ($qrData !== false) {
        $qrBase64 = base64_encode($qrData);
    }
}

$state = $_SESSION['state'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Authenticator - Demo</title>
    <style>
        :root {
            --bg: #0f1117;
            --card: #1a1d27;
            --border: #2a2e3a;
            --text: #e6e8ec;
            --muted: #8a8f9c;
            --accent: #6c5ce7;
            --accent-hover: #5a4bd6;
            --success: #00b894;
            --danger: #ff6b6b;
            --input-bg: #252836;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(ellipse at top, #1a1d2e 0%, var(--bg) 70%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent), #a29bfe);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .logo h1 {
            font-size: 20px;
            font-weight: 600;
        }

        .logo p {
            font-size: 13px;
            color: var(--muted);
        }

        h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert.success {
            background: rgba(0, 184, 148, 0.12);
            border: 1px solid rgba(0, 184, 148, 0.3);
            color: var(--success);
        }

        .alert.error {
            background: rgba(255, 107, 107, 0.12);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: var(--danger);
        }

        .qr-wrap {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }

        .qr-wrap img {
            border-radius: 12px;
            background: #fff;
            padding: 8px;
        }

        .secret-box {
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            font-family: 'JetBrains Mono', 'Fira Code', monospace;
            font-size: 14px;
            text-align: center;
            letter-spacing: 2px;
            margin: 16px 0;
            word-break: break-all;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .field input {
            width: 100%;
            padding: 12px 16px;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 16px;
            letter-spacing: 4px;
            text-align: center;
            outline: none;
            transition: border-color 0.2s;
        }

        .field input:focus {
            border-color: var(--accent);
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-ghost {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            margin-top: 12px;
        }

        .btn-ghost:hover {
            color: var(--text);
            border-color: var(--text);
        }

        .steps {
            list-style: none;
            margin: 16px 0 24px;
            counter-reset: step;
        }

        .steps li {
            counter-increment: step;
            position: relative;
            padding-left: 32px;
            margin-bottom: 12px;
            font-size: 14px;
            color: var(--muted);
            line-height: 1.5;
        }

        .steps li::before {
            content: counter(step);
            position: absolute;
            left: 0;
            top: 0;
            width: 22px;
            height: 22px;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
        }

        .success-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            background: rgba(0, 184, 148, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: var(--success);
        }

        .muted {
            color: var(--muted);
            font-size: 13px;
            text-align: center;
            margin-top: 16px;
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <div class="logo-icon">🔐</div>
            <div>
                <h1>Google Authenticator</h1>
                <p>Two-factor authentication demo</p>
            </div>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($state === 'authenticated'): ?>
            <!-- Authenticated state -->
            <div class="success-icon">✓</div>
            <h2 style="text-align:center;">Welcome back!</h2>
            <p class="subtitle" style="text-align:center;">
                You've successfully authenticated with two-factor authentication.
            </p>
            <form method="post" action="?action=logout">
                <button type="submit" class="btn btn-ghost">Log out</button>
            </form>

        <?php elseif ($state === 'enroll'): ?>
            <!-- Enrollment state -->
            <h2>Set up two-factor authentication</h2>
            <p class="subtitle">
                Scan the QR code below with your authenticator app
                (Google Authenticator, Authy, 1Password, …).
            </p>

            <ol class="steps">
                <li>Open your authenticator app and tap "Add account".</li>
                <li>Scan the QR code below (or enter the key manually).</li>
                <li>Enter the 6-digit code the app shows you.</li>
            </ol>

            <?php if ($qrBase64 !== ''): ?>
                <div class="qr-wrap">
                    <img src="data:image/png;base64,<?php echo $qrBase64; ?>"
                         alt="QR Code" width="200" height="200">
                </div>
            <?php else: ?>
                <div class="qr-wrap">
                    <p class="muted">QR code unavailable (no network). Use the manual key below.</p>
                </div>
            <?php endif; ?>

            <p class="muted">Manual entry key</p>
            <div class="secret-box"><?php echo htmlspecialchars($secret); ?></div>

            <form method="post" action="?action=verify">
                <div class="field">
                    <label for="code">Enter the 6-digit code</label>
                    <input type="text" id="code" name="code" maxlength="6"
                           pattern="[0-9]{6}" inputmode="numeric" autofocus
                           placeholder="000000" autocomplete="one-time-code">
                </div>
                <button type="submit" class="btn btn-primary">Verify</button>
            </form>

            <form method="post" action="?action=reset">
                <button type="submit" class="btn btn-ghost">Generate new secret</button>
            </form>

        <?php endif; ?>

        <div class="footer">
            Powered by <strong>jocic/google-authenticator</strong>
        </div>
    </div>
</body>
</html>
