<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/db.php';

const ALLOWED_ROLES = ['student', 'admin'];

function isHashedPassword(string $value): bool
{
    $info = password_get_info($value);
    return isset($info['algo']) && $info['algo'] !== 0;
}

function passwordMatches(string $input, string $stored): bool
{
    if (isHashedPassword($stored)) {
        return password_verify($input, $stored);
    }

    return hash_equals($stored, $input);
}

function normalizeRole(string $role): string
{
    $normalized = strtolower(trim($role));
    return in_array($normalized, ALLOWED_ROLES, true) ? $normalized : 'student';
}

$currentRole = normalizeRole((string)($_GET['role'] ?? 'student'));
$allowedTabs = ['login', 'signup'];

$tab = $_GET['tab'] ?? 'login';
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'login';
}

$errors = [];
$notice = '';
$loginData = [
    'student_id' => '',
    'role' => $currentRole,
];
$signupData = [
    'firstname' => '',
    'lastname' => '',
    'academy' => '',
    'student_id' => '',
    'role' => $currentRole,
];
$subscriptionData = [
    'payment_method' => 'debit',
];
$hasAdminSubscription = !empty($_SESSION['admin_subscription_demo']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $tab = 'login';
        $loginData['student_id'] = trim((string)($_POST['student_id'] ?? ''));
        $loginData['role'] = normalizeRole((string)($_POST['role'] ?? 'student'));
        $signupData['role'] = $loginData['role'];
        $currentRole = $loginData['role'];
        $password = (string)($_POST['password'] ?? '');

        if ($loginData['student_id'] === '' || $password === '') {
            $errors[] = 'Student ID and password are required.';
        }

        if (empty($errors)) {
            try {
                $conn = db();
                $stmt = $conn->prepare(
                    'SELECT firstname, lastname, academy, `student Id` AS student_id, password, role
                     FROM ram
                     WHERE `student Id` = ? AND role = ?
                     LIMIT 1'
                );
                $stmt->bind_param('ss', $loginData['student_id'], $loginData['role']);
                $stmt->execute();
                $row = $stmt->get_result()?->fetch_assoc();
                $stmt->close();

                if (!$row || !passwordMatches($password, (string)$row['password'])) {
                    $errors[] = 'Invalid student ID, role, or password.';
                } else {
                    if (!isHashedPassword((string)$row['password'])) {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $oldPassword = (string)$row['password'];
                        $update = $conn->prepare(
                            'UPDATE ram
                             SET password = ?
                             WHERE `student Id` = ? AND role = ? AND password = ?
                             LIMIT 1'
                        );
                        $update->bind_param('ssss', $newHash, $loginData['student_id'], $loginData['role'], $oldPassword);
                        $update->execute();
                        $update->close();
                    }

                    $_SESSION['user'] = [
                        'firstname' => (string)$row['firstname'],
                        'lastname' => (string)$row['lastname'],
                        'academy' => (string)$row['academy'],
                        'student_id' => (string)$row['student_id'],
                        'role' => (string)$row['role'],
                    ];

                    // Redirect based on role
                    if ($row['role'] === 'student') {
                        header('Location: student-dashboard.php');
                    } else {
                        header('Location: admin-dashboard.php');
                    }
                    exit;
                }
            } catch (Throwable $exception) {
                $errors[] = 'Unable to log in right now. Please check your database connection.';
            }
        }
    } elseif ($action === 'signup') {
        $tab = 'signup';
        $signupData['firstname'] = trim((string)($_POST['firstname'] ?? ''));
        $signupData['lastname'] = trim((string)($_POST['lastname'] ?? ''));
        $signupData['academy'] = trim((string)($_POST['academy'] ?? ''));
        $signupData['student_id'] = trim((string)($_POST['student_id'] ?? ''));
        $signupData['role'] = normalizeRole((string)($_POST['role'] ?? 'student'));
        $loginData['role'] = $signupData['role'];
        $currentRole = $signupData['role'];
        $password = (string)($_POST['password'] ?? '');

        if (
            $signupData['firstname'] === '' ||
            $signupData['lastname'] === '' ||
            $signupData['academy'] === '' ||
            $signupData['student_id'] === '' ||
            $password === ''
        ) {
            $errors[] = 'All sign up fields are required.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }

        if (empty($errors)) {
            try {
                $conn = db();

                $check = $conn->prepare(
                    'SELECT COUNT(*) AS total
                     FROM ram
                     WHERE `student Id` = ? AND role = ?'
                );
                $check->bind_param('ss', $signupData['student_id'], $signupData['role']);
                $check->execute();
                $existing = $check->get_result()?->fetch_assoc();
                $check->close();

                if (($existing['total'] ?? 0) > 0) {
                    $errors[] = 'An account with that Student ID and role already exists.';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $insert = $conn->prepare(
                        'INSERT INTO ram (firstname, lastname, academy, `student Id`, password, role)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $insert->bind_param(
                        'ssssss',
                        $signupData['firstname'],
                        $signupData['lastname'],
                        $signupData['academy'],
                        $signupData['student_id'],
                        $hashedPassword,
                        $signupData['role']
                    );
                    $insert->execute();
                    $insert->close();

                    $_SESSION['user'] = [
                        'firstname' => $signupData['firstname'],
                        'lastname' => $signupData['lastname'],
                        'academy' => $signupData['academy'],
                        'student_id' => $signupData['student_id'],
                        'role' => $signupData['role'],
                    ];
                    $notice = 'Account created successfully. Redirecting...';
                    // Redirect based on role
                    $redirectUrl = ($signupData['role'] === 'student') ? 'student-dashboard.php' : 'admin-dashboard.php';
                    header('Refresh: 1; url=' . $redirectUrl);
                }
            } catch (Throwable $exception) {
                $errors[] = 'Unable to create account right now. Please check your database connection.';
            }
        }
    } elseif ($action === 'subscribe') {
        $tab = 'login';
        $currentRole = 'admin';
        $loginData['role'] = 'admin';
        $signupData['role'] = 'admin';

        $method = strtolower(trim((string)($_POST['payment_method'] ?? 'debit')));
        $subscriptionData['payment_method'] = in_array($method, ['debit', 'gcash'], true) ? $method : 'debit';

        if (empty($errors)) {
            $_SESSION['admin_subscription_demo'] = true;
            header('Location: login.php?tab=login&role=admin&paid=1');
            exit;
        }
    }
}

$hasAdminSubscription = !empty($_SESSION['admin_subscription_demo']);
$requiresAdminSubscription = $currentRole === 'admin' && !$hasAdminSubscription;

if (($_GET['paid'] ?? '') === '1' && $currentRole === 'admin') {
    $notice = 'Payment processed. Continue with your admin sign in or sign up.';
}

$roleQuery = urlencode($currentRole);
$tabTitle = $tab === 'signup'
    ? ($currentRole === 'admin' ? 'Admin Sign Up' : 'Sign Up')
    : ($currentRole === 'admin' ? 'Admin Sign In' : 'Sign In');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECHOGUIDE Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --ios-bg-top: #0a0a0f;
            --ios-bg-bottom: #101423;
            --ios-blue: #6366f1;
            --ios-blue-dark: #4f46e5;
            --ios-accent: #06b6d4;
            --ios-label: #f1f5f9;
            --ios-secondary: #94a3b8;
            --ios-border: #1e293b;
            --ios-card: rgba(17, 17, 24, 0.9);
            --ios-surface: #1a1a24;
            --ios-surface-soft: rgba(26, 26, 36, 0.84);
            --ios-shadow: 0 20px 44px rgba(0, 0, 0, 0.45);
            --ios-success: #22c55e;
            --ios-danger: #f87171;
            --ios-overlay-1: rgba(5, 10, 24, 0.72);
            --ios-overlay-2: rgba(5, 10, 24, 0.54);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--ios-label);
            background:
                linear-gradient(125deg, var(--ios-overlay-1), var(--ios-overlay-2)),
                url('ottp.jpg');
            background-size: cover;
            background-position: left center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 18px;
        }

        body.light-theme {
            color-scheme: light;
            --ios-blue: #4f46e5;
            --ios-blue-dark: #3730a3;
            --ios-accent: #0891b2;
            --ios-label: #0f172a;
            --ios-secondary: #475569;
            --ios-border: rgba(15, 23, 42, 0.16);
            --ios-card: rgba(255, 255, 255, 0.85);
            --ios-surface: #ffffff;
            --ios-surface-soft: rgba(241, 245, 249, 0.92);
            --ios-shadow: 0 18px 36px rgba(15, 23, 42, 0.16);
            --ios-success: #166534;
            --ios-danger: #b91c1c;
        }

        .page-shell {
            width: min(1080px, 100%);
            display: grid;
            gap: 16px;
        }

        .top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 16px;
            border-radius: 18px;
            border: 1px solid var(--ios-border);
            background: rgba(10, 10, 15, 0.84);
            backdrop-filter: blur(18px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
        }

        body.light-theme .top-nav {
            background: rgba(248, 250, 252, 0.84);
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
        }

        .top-nav-brand-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-nav-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--ios-label);
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .top-nav-brand img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(99, 102, 241, 0.45);
        }

        .theme-toggle {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 1px solid var(--ios-border);
            background: var(--ios-surface-soft);
            color: var(--ios-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .theme-toggle:hover {
            transform: translateY(-1px);
            color: var(--ios-label);
            border-color: var(--ios-blue);
            background: rgba(99, 102, 241, 0.16);
        }

        .theme-toggle:active {
            transform: translateY(0) scale(0.96);
        }

        .theme-toggle i {
            font-size: 0.95rem;
            transition: transform 0.25s ease;
        }

        .theme-toggle[data-theme="light"] i {
            transform: rotate(16deg);
        }

        body.light-theme .theme-toggle {
            background: rgba(79, 70, 229, 0.08);
        }

        body.light-theme .theme-toggle:hover {
            background: rgba(79, 70, 229, 0.16);
        }

        .top-nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .top-nav-links a {
            text-decoration: none;
            color: var(--ios-secondary);
            font-size: 0.86rem;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 999px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .top-nav-links a:hover {
            background: rgba(99, 102, 241, 0.14);
            color: var(--ios-label);
        }

        body.light-theme .top-nav-links a:hover {
            background: rgba(79, 70, 229, 0.1);
        }

        .top-nav-cta {
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-accent));
            border-radius: 999px;
            padding: 9px 14px;
            box-shadow: 0 10px 18px rgba(99, 102, 241, 0.32);
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background-size: 180% 180%;
            transition: transform 0.24s ease, box-shadow 0.24s ease, filter 0.24s ease;
            animation: gradient-flow 4.2s ease-in-out infinite;
        }

        .auth-shell {
            width: min(430px, 100%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--ios-border);
            box-shadow: var(--ios-shadow);
            backdrop-filter: blur(24px);
            background: var(--ios-card);
        }

        .auth-main {
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 10px;
        }

        .auth-header {
            margin-bottom: 6px;
        }

        .auth-header h1 {
            margin: 0 0 8px;
            font-size: 1.28rem;
            letter-spacing: -0.015em;
        }

        .auth-header p {
            margin: 0;
            color: var(--ios-secondary);
            font-size: 0.94rem;
        }

        .segment {
            border: 1px solid var(--ios-border);
            border-radius: 999px;
            padding: 4px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            background: var(--ios-surface-soft);
        }

        .segment a {
            text-decoration: none;
            text-align: center;
            border-radius: 999px;
            padding: 9px 12px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--ios-secondary);
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        .segment a.active {
            background: rgba(99, 102, 241, 0.18);
            color: var(--ios-label);
            box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.5);
            animation: tab-glow 2.6s ease-in-out infinite;
        }

        body.light-theme .segment a.active {
            background: rgba(79, 70, 229, 0.14);
            box-shadow: inset 0 0 0 1px rgba(79, 70, 229, 0.45);
        }

        .alert {
            border-radius: 14px;
            padding: 12px 14px;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .alert.error {
            color: #fecaca;
            background: rgba(127, 29, 29, 0.32);
            border: 1px solid rgba(248, 113, 113, 0.4);
        }

        body.light-theme .alert.error {
            color: #b91c1c;
            background: rgba(254, 226, 226, 0.95);
        }

        .alert.success {
            color: #bbf7d0;
            background: rgba(20, 83, 45, 0.3);
            border: 1px solid rgba(34, 197, 94, 0.4);
        }

        body.light-theme .alert.success {
            color: #166534;
            background: rgba(220, 252, 231, 0.95);
        }

        form {
            display: grid;
            gap: 12px;
        }

        .subscription-panel {
            display: grid;
            gap: 12px;
        }

        .subscription-card {
            border: 1px solid var(--ios-border);
            border-radius: 16px;
            padding: 14px 12px;
            background: linear-gradient(160deg, rgba(99, 102, 241, 0.14), rgba(6, 182, 212, 0.08));
            box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.22);
        }

        .trial-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 0.74rem;
            font-weight: 700;
            color: #e0e7ff;
            background: rgba(79, 70, 229, 0.34);
            border: 1px solid rgba(129, 140, 248, 0.42);
            margin-bottom: 8px;
        }

        body.light-theme .trial-badge {
            color: #3730a3;
            background: rgba(79, 70, 229, 0.14);
            border-color: rgba(79, 70, 229, 0.28);
        }

        .subscription-price {
            margin: 0;
            font-size: 1.38rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ios-label);
        }

        .subscription-price span {
            font-size: 0.78rem;
            color: var(--ios-secondary);
            font-weight: 600;
            margin-left: 4px;
        }

        .subscription-copy {
            margin: 6px 0 0;
            color: var(--ios-secondary);
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .payment-block {
            border: 1px solid var(--ios-border);
            border-radius: 14px;
            padding: 12px;
            background: var(--ios-surface-soft);
            display: grid;
            gap: 10px;
        }

        .payment-label {
            margin: 0;
            font-size: 0.82rem;
            color: var(--ios-secondary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .payment-method-option {
            position: relative;
        }

        .payment-method-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .payment-method-option label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            min-height: 38px;
            border-radius: 999px;
            border: 1px solid var(--ios-border);
            background: var(--ios-surface);
            color: var(--ios-secondary);
            font-size: 0.83rem;
            font-weight: 700;
            cursor: pointer;
            transition: border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .payment-method-option input:checked + label {
            color: var(--ios-label);
            border-color: rgba(99, 102, 241, 0.62);
            background: rgba(99, 102, 241, 0.2);
            box-shadow: 0 0 0 1px rgba(99, 102, 241, 0.3) inset;
        }

        body.light-theme .payment-method-option input:checked + label {
            border-color: rgba(79, 70, 229, 0.58);
            background: rgba(79, 70, 229, 0.14);
        }

        .subscription-note {
            margin: 2px 0 0;
            font-size: 0.78rem;
            color: var(--ios-secondary);
            line-height: 1.4;
        }

        .subscription-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(2, 6, 23, 0.58);
            backdrop-filter: blur(4px);
            z-index: 2200;
        }

        .subscription-modal.is-visible {
            display: flex;
        }

        .subscription-dialog {
            width: min(440px, 100%);
            border: 1px solid var(--ios-border);
            border-radius: 18px;
            padding: 14px;
            background: var(--ios-card);
            box-shadow: var(--ios-shadow);
            backdrop-filter: blur(24px);
        }

        .subscription-notice-title {
            margin: 0 0 6px;
            font-size: 1rem;
            color: var(--ios-label);
            letter-spacing: -0.01em;
        }

        .subscription-notice-copy {
            margin: 0 0 10px;
            color: var(--ios-secondary);
            font-size: 0.84rem;
            line-height: 1.42;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .name-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .name-grid label {
            font-size: 0.78rem;
        }

        .name-grid input {
            padding: 9px 10px;
            font-size: 0.9rem;
        }

        .input-wrap {
            display: grid;
            gap: 6px;
        }

        label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #cbd5e1;
        }

        body.light-theme label {
            color: #334155;
        }

        input,
        select {
            width: 100%;
            border: 1px solid var(--ios-border);
            background: var(--ios-surface);
            border-radius: 12px;
            padding: 11px 12px;
            font-size: 0.95rem;
            color: var(--ios-label);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus,
        select:focus {
            border-color: var(--ios-blue);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
        }

        .btn-submit {
            margin-top: 6px;
            border: none;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-accent));
            transition: transform 0.24s ease, box-shadow 0.24s ease, filter 0.24s ease;
            box-shadow: 0 10px 18px rgba(99, 102, 241, 0.34);
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background-size: 180% 180%;
            animation: gradient-flow 4.2s ease-in-out infinite;
        }

        .btn-submit:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 14px 24px rgba(79, 70, 229, 0.38);
            background: linear-gradient(135deg, var(--ios-blue-dark), #0891b2);
            filter: brightness(1.06);
        }

        .btn-submit.is-processing,
        .btn-submit.is-processing:hover {
            transform: none;
            filter: none;
            cursor: progress;
            box-shadow: 0 10px 18px rgba(79, 70, 229, 0.34);
            background: linear-gradient(135deg, var(--ios-blue-dark), #0891b2);
        }

        .top-nav-cta::after,
        .segment a::after,
        .btn-submit::after {
            content: "";
            position: absolute;
            inset: -35%;
            background: linear-gradient(120deg, transparent 38%, rgba(255, 255, 255, 0.3) 50%, transparent 62%);
            transform: translateX(-140%) rotate(10deg);
            transition: transform 0.65s cubic-bezier(0.22, 0.61, 0.36, 1);
            pointer-events: none;
        }

        .top-nav-cta:hover::after,
        .segment a:hover::after,
        .btn-submit:hover::after {
            transform: translateX(140%) rotate(10deg);
        }

        .top-nav-cta:hover,
        .segment a:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(79, 70, 229, 0.34);
            color: var(--ios-label);
        }

        .top-nav-cta:active,
        .segment a:active,
        .btn-submit:active {
            transform: translateY(0) scale(0.98);
        }

        @keyframes gradient-flow {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes tab-glow {
            0%,
            100% {
                box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.5);
            }
            50% {
                box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.78), 0 0 14px rgba(99, 102, 241, 0.22);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .top-nav-cta,
            .segment a.active,
            .btn-submit {
                animation: none;
            }

            .top-nav-cta::after,
            .segment a::after,
            .btn-submit::after {
                transition: none;
            }

            .top-nav-cta,
            .segment a,
            .btn-submit {
                transition: none;
            }
        }

        @media (max-width: 860px) {
            body {
                padding: 14px;
            }

            .top-nav {
                padding: 10px 12px;
            }

            .top-nav-links {
                display: none;
            }

            .auth-shell {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 560px) {
            body {
                padding: 10px;
            }

            .auth-main {
                padding: 22px 16px;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .name-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
</head>
<body>
    <script>
        (function () {
            try {
                if (localStorage.getItem('echoguide-theme') === 'light') {
                    document.body.classList.add('light-theme');
                }
            } catch (error) {
                // Ignore storage access issues and keep default dark theme.
            }
        })();
    </script>
    <div class="page-shell">
        <header class="top-nav">
            <div class="top-nav-brand-group">
                <a class="top-nav-brand" href="index.php">
                    <img src="otter.jpg" alt="ECHOGUIDE logo">
                    <span>ECHOGUIDE</span>
                </a>
                <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to light theme" title="Switch to light theme">
                    <i class="fas fa-moon" aria-hidden="true"></i>
                </button>
            </div>
            <nav class="top-nav-links" aria-label="Top navigation">
                <a href="index.php#home">Home</a>
                <a href="index.php#features">Features</a>
                <a href="index.php#about">About</a>
                <a href="index.php#contact">Contact</a>
            </nav>
            <a class="top-nav-cta" href="index.php">
                <i class="fa-solid fa-arrow-left"></i> Main Site
            </a>
        </header>

	        <div class="auth-shell">
	            <main class="auth-main">
                <div class="auth-header">
                    <h1><?php echo $tabTitle; ?></h1>
                </div>

                <nav class="segment role-segment" aria-label="Role tabs">
                    <a href="login.php?tab=login&role=student" class="<?php echo $currentRole === 'student' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-user-graduate"></i> Student
                    </a>
                    <a href="login.php?tab=login&role=admin" class="<?php echo $currentRole === 'admin' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-user-shield"></i> Admin
                    </a>
                </nav>

                <nav class="segment" aria-label="Authentication tabs">
                    <a href="login.php?tab=login&role=<?php echo $roleQuery; ?>" class="<?php echo $tab === 'login' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-right-to-bracket"></i> Sign In
                    </a>
                    <a href="login.php?tab=signup&role=<?php echo $roleQuery; ?>" class="<?php echo $tab === 'signup' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-user-plus"></i> Sign Up
                    </a>
                </nav>

                <?php if (!empty($errors)): ?>
                    <div class="alert error">
                        <?php echo htmlspecialchars(implode(' ', $errors)); ?>
                    </div>
                <?php endif; ?>

                <?php if ($notice !== ''): ?>
                    <div class="alert success">
                        <?php echo htmlspecialchars($notice); ?>
                    </div>
                <?php endif; ?>

                <?php if ($tab === 'login'): ?>
                    <form method="post" action="login.php?tab=login&role=<?php echo $roleQuery; ?>" novalidate>
                        <input type="hidden" name="action" value="login">
                        <input type="hidden" name="role" value="<?php echo htmlspecialchars($currentRole); ?>">
                        <div class="input-wrap">
                            <label for="loginStudentId">Student ID</label>
                            <input
                                id="loginStudentId"
                                name="student_id"
                                type="text"
                                value="<?php echo htmlspecialchars($loginData['student_id']); ?>"
                                autocomplete="username"
                                required
                            >
                        </div>

                        <div class="grid-2">
                            <div class="input-wrap">
                                <label for="loginPassword">Password</label>
                                <input
                                    id="loginPassword"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>
                        </div>

                        <button class="btn-submit" type="submit">Sign In</button>
                    </form>
                <?php else: ?>
                    <form method="post" action="login.php?tab=signup&role=<?php echo $roleQuery; ?>" novalidate>
                        <input type="hidden" name="action" value="signup">
                        <input type="hidden" name="role" value="<?php echo htmlspecialchars($currentRole); ?>">
                        <div class="grid-2 name-grid">
                            <div class="input-wrap">
                                <label for="signupFirstname">First Name</label>
                                <input
                                    id="signupFirstname"
                                    name="firstname"
                                    type="text"
                                    value="<?php echo htmlspecialchars($signupData['firstname']); ?>"
                                    required
                                >
                            </div>
                            <div class="input-wrap">
                                <label for="signupLastname">Last Name</label>
                                <input
                                    id="signupLastname"
                                    name="lastname"
                                    type="text"
                                    value="<?php echo htmlspecialchars($signupData['lastname']); ?>"
                                    required
                                >
                            </div>
                        </div>

                        <div class="input-wrap">
                            <label for="signupAcademy">Academy</label>
                            <input
                                id="signupAcademy"
                                name="academy"
                                type="text"
                                value="<?php echo htmlspecialchars($signupData['academy']); ?>"
                                required
                            >
                        </div>

                        <div class="grid-2">
                            <div class="input-wrap">
                                <label for="signupStudentId">Student ID</label>
                                <input
                                    id="signupStudentId"
                                    name="student_id"
                                    type="text"
                                    value="<?php echo htmlspecialchars($signupData['student_id']); ?>"
                                    autocomplete="username"
                                    required
                                >
                            </div>
                        </div>

                        <div class="input-wrap">
                            <label for="signupPassword">Password</label>
                            <input
                                id="signupPassword"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                minlength="6"
                                required
                            >
                        </div>

                        <button class="btn-submit" type="submit">Create Account</button>
                    </form>
                <?php endif; ?>

            </main>
        </div>
    </div>
    <?php if ($requiresAdminSubscription): ?>
        <div class="subscription-modal is-visible" id="admin-subscription-modal" role="dialog" aria-modal="true" aria-labelledby="subscriptionNoticeTitle">
            <form method="post" action="login.php?tab=login&role=admin" class="subscription-dialog subscription-panel" novalidate>
                <input type="hidden" name="action" value="subscribe">
                <input type="hidden" name="role" value="admin">

                <h2 id="subscriptionNoticeTitle" class="subscription-notice-title">
                    Admin Subscription Notice (Demo)
                </h2>
                <p class="subscription-notice-copy">
                    To continue as admin, please confirm this fake subscription. You get 1 month free trial, then PHP 200 monthly.
                </p>

                <section class="subscription-card">
                    <span class="trial-badge">
                        <i class="fa-solid fa-gift"></i> 1 Month Free Trial
                    </span>
                    <p class="subscription-price">PHP 200<span>/month</span></p>
                    <p class="subscription-copy">
                        This is a mock payment step for UI testing only.
                    </p>
                </section>

                <section class="payment-block">
                    <p class="payment-label">Payment Method</p>
                    <div class="payment-methods">
                        <div class="payment-method-option">
                            <input
                                id="paymentDebit"
                                type="radio"
                                name="payment_method"
                                value="debit"
                                <?php echo $subscriptionData['payment_method'] === 'debit' ? 'checked' : ''; ?>
                            >
                            <label for="paymentDebit"><i class="fa-solid fa-credit-card"></i> Debit Card</label>
                        </div>
                        <div class="payment-method-option">
                            <input
                                id="paymentGcash"
                                type="radio"
                                name="payment_method"
                                value="gcash"
                                <?php echo $subscriptionData['payment_method'] === 'gcash' ? 'checked' : ''; ?>
                            >
                            <label for="paymentGcash"><i class="fa-solid fa-wallet"></i> GCash</label>
                        </div>
                    </div>

                    <p class="subscription-note">
                        Fake payment only. After agreeing, you will be redirected to admin sign in or sign up.
                    </p>
                </section>

                <button class="btn-submit" type="submit">
                    <i class="fa-solid fa-check-circle"></i> Agree and Pay
                </button>
            </form>
        </div>
    <?php endif; ?>
    <script>
        (function () {
            const themeToggle = document.getElementById('theme-toggle');
            if (!themeToggle) {
                return;
            }

            const THEME_STORAGE_KEY = 'echoguide-theme';
            const icon = themeToggle.querySelector('i');
            const updateThemeToggle = (isLight) => {
                themeToggle.dataset.theme = isLight ? 'light' : 'dark';
                themeToggle.setAttribute('aria-label', isLight ? 'Switch to dark theme' : 'Switch to light theme');
                themeToggle.setAttribute('title', isLight ? 'Switch to dark theme' : 'Switch to light theme');

                if (icon) {
                    icon.classList.toggle('fa-sun', isLight);
                    icon.classList.toggle('fa-moon', !isLight);
                }
            };

            updateThemeToggle(document.body.classList.contains('light-theme'));

            themeToggle.addEventListener('click', () => {
                const nextIsLight = !document.body.classList.contains('light-theme');
                document.body.classList.toggle('light-theme', nextIsLight);
                updateThemeToggle(nextIsLight);

                try {
                    localStorage.setItem(THEME_STORAGE_KEY, nextIsLight ? 'light' : 'dark');
                } catch (error) {
                    // Ignore storage access issues and still apply theme.
                }
            });

            window.addEventListener('storage', (event) => {
                if (event.key !== THEME_STORAGE_KEY) {
                    return;
                }

                const nextIsLight = event.newValue === 'light';
                document.body.classList.toggle('light-theme', nextIsLight);
                updateThemeToggle(nextIsLight);
            });
        })();

        (function () {
            const subscriptionForm = document.querySelector('form.subscription-panel');
            if (!subscriptionForm) {
                return;
            }

            const submitButton = subscriptionForm.querySelector('.btn-submit');
            if (!submitButton) {
                return;
            }

            let processing = false;
            subscriptionForm.addEventListener('submit', (event) => {
                if (processing) {
                    event.preventDefault();
                    return;
                }

                processing = true;
                event.preventDefault();

                submitButton.classList.add('is-processing');
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing payment...';

                setTimeout(() => {
                    subscriptionForm.submit();
                }, 1250);
            });
        })();
    </script>
</body>
</html>
