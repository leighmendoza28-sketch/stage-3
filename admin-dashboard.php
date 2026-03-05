<?php
declare(strict_types=1);

session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header('Location: login.php?role=admin');
    exit;
}

$user = $_SESSION['user'];
$displayName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));

// Get active tab from URL, default to 'overview'
$activeTab = $_GET['tab'] ?? 'overview';
$allowedTabs = ['overview', 'users', 'reports', 'settings'];
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'overview';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Dashboard - ECHOGUIDE</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            /* iOS Design System Colors */
            --ios-bg-top: #0a0a0f;
            --ios-bg-bottom: #101423;
            --ios-blue: #007AFF;
            --ios-blue-dark: #0051D5;
            --ios-accent: #34C759;
            --ios-label: #FFFFFF;
            --ios-secondary: #8E8E93;
            --ios-tertiary: #48484A;
            --ios-border: rgba(84, 84, 88, 0.6);
            --ios-card: rgba(28, 28, 30, 0.85);
            --ios-surface: #1C1C1E;
            --ios-surface-soft: rgba(44, 44, 46, 0.8);
            --ios-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            --ios-success: #34C759;
            --ios-warning: #FF9500;
            --ios-danger: #FF3B30;
            --ios-purple: #AF52DE;
            --ios-pink: #FF2D55;
            --ios-orange: #FF9500;
            --ios-yellow: #FFCC00;
            --ios-teal: #5AC8FA;
            --ios-indigo: #5856D6;
            --ios-overlay-1: rgba(0, 0, 0, 0.7);
            --ios-overlay-2: rgba(0, 0, 0, 0.5);
            --ios-tab-active: #007AFF;
            --ios-tab-inactive: #8E8E93;
            --bot-size: 64px;
            
            /* iOS Design System Spacing & Radius */
            --ios-radius-sm: 10px;
            --ios-radius-md: 16px;
            --ios-radius-lg: 24px;
            --ios-radius-xl: 34px;
            
            /* iOS Spring Animation Curves */
            --ios-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
            --ios-ease-out: cubic-bezier(0.32, 0.72, 0, 1);
            --ios-ease-in-out: cubic-bezier(0.65, 0, 0.35, 1);
        }

        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--ios-label);
            background: var(--ios-bg-top);
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        /* Smooth transitions for theme changes on key elements */
        .top-nav, .stat-card, .card, .user-row, .report-card, .settings-item,
        .floating-bottom-bar, .safety-bot, .safety-chat-widget,
        .profile-stat, .quick-action, .chart-placeholder {
            transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, color 0.3s ease;
        }

        body.light-theme {
            color-scheme: light;
            --ios-blue: #007AFF;
            --ios-blue-dark: #0051D5;
            --ios-accent: #34C759;
            --ios-label: #000000;
            --ios-secondary: #8E8E93;
            --ios-tertiary: #C7C7CC;
            --ios-border: rgba(60, 60, 67, 0.29);
            --ios-card: rgba(255, 255, 255, 0.82);
            --ios-surface: #F2F2F7;
            --ios-surface-soft: rgba(120, 120, 128, 0.16);
            --ios-shadow: 0 4px 24px rgba(0, 0, 0, 0.1);
            --ios-success: #34C759;
            --ios-warning: #FF9500;
            --ios-danger: #FF3B30;
            --ios-bg-top: #F2F2F7;
            --ios-bg-bottom: #FFFFFF;
        }

        /* ===== iOS Top Navigation ===== */
        .top-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 20px;
            background: var(--ios-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--ios-border);
            transition: background-color 0.3s ease;
            border-bottom: 1px solid var(--ios-border);
        }

        body.light-theme .top-nav {
            background: rgba(255, 255, 255, 0.92);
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

        .top-nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: linear-gradient(135deg, rgba(0, 122, 255, 0.2), rgba(88, 86, 214, 0.2));
            border: 1px solid rgba(0, 122, 255, 0.4);
            color: #007AFF;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 999px;
        }

        .notification-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--ios-border);
            background: var(--ios-surface-soft);
            color: var(--ios-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .notification-btn:hover {
            color: var(--ios-label);
            border-color: var(--ios-blue);
            background: rgba(99, 102, 241, 0.16);
        }

        .notification-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--ios-danger);
            box-shadow: 0 0 8px var(--ios-danger);
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-accent));
            color: white;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .logout-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
        }

        /* ===== Main Content ===== */
        .main-content {
            flex: 1;
            padding: 88px 16px 120px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        /* ===== Dashboard Header ===== */
        .dashboard-header {
            margin-bottom: 24px;
        }

        .welcome-text {
            font-size: 0.9rem;
            color: var(--ios-secondary);
            margin-bottom: 4px;
        }

        .user-name {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #007AFF, #5856D6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: filter 0.3s ease;
        }

        .user-name:hover {
            filter: drop-shadow(0 0 12px rgba(0, 122, 255, 0.6)) drop-shadow(0 0 24px rgba(0, 122, 255, 0.3));
        }

        /* ===== Stats Grid ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        /* ===== iOS Stat Cards ===== */
        .stat-card {
            background: var(--ios-card);
            border: 0.5px solid var(--ios-border);
            border-radius: var(--ios-radius-md);
            padding: 16px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 
                0 1px 3px rgba(0, 0, 0, 0.12),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.1);
            transition: transform 0.2s var(--ios-spring), box-shadow 0.2s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 4px 12px rgba(0, 0, 0, 0.15),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.15);
        }

        .stat-card:active {
            transform: scale(0.96);
            transition: transform 0.1s ease;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--ios-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, rgba(0, 122, 255, 0.2), rgba(0, 122, 255, 0.1));
            color: var(--ios-blue);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, rgba(52, 199, 89, 0.2), rgba(52, 199, 89, 0.1));
            color: var(--ios-success);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, rgba(255, 149, 0, 0.2), rgba(255, 149, 0, 0.1));
            color: var(--ios-warning);
        }

        .stat-icon.red {
            background: linear-gradient(135deg, rgba(255, 59, 48, 0.2), rgba(255, 59, 48, 0.1));
            color: var(--ios-danger);
        }

        .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--ios-label);
            margin-bottom: 2px;
            letter-spacing: -0.02em;
            transition: text-shadow 0.3s ease, color 0.3s ease;
        }

        .stat-card:hover .stat-value {
            text-shadow: 0 0 16px rgba(0, 122, 255, 0.5), 0 0 32px rgba(0, 122, 255, 0.3);
            color: #60A5FA;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--ios-secondary);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        /* ===== Content Sections ===== */
        .content-section {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== iOS Cards ===== */
        .card {
            background: var(--ios-card);
            border: 0.5px solid var(--ios-border);
            border-radius: var(--ios-radius-lg);
            padding: 20px;
            margin-bottom: 16px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 
                0 1px 3px rgba(0, 0, 0, 0.12),
                0 1px 2px rgba(0, 0, 0, 0.24),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.1);
            transition: transform 0.2s var(--ios-spring), box-shadow 0.2s ease;
        }

        .card:active {
            transform: scale(0.98);
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ios-label);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: text-shadow 0.3s ease;
        }

        .card:hover .card-title {
            text-shadow: 0 0 12px rgba(255, 255, 255, 0.3);
        }

        /* ===== iOS Admin Profile Section ===== */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
            padding: 28px;
            background: linear-gradient(135deg, rgba(0, 122, 255, 0.12), rgba(88, 86, 214, 0.08));
            border-radius: var(--ios-radius-lg);
            border: 0.5px solid rgba(0, 122, 255, 0.2);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 
                0 4px 24px rgba(0, 0, 0, 0.15),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.1);
        }

        .profile-avatar {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            background: linear-gradient(135deg, #007AFF, #5856D6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
            box-shadow: 
                0 4px 16px rgba(0, 122, 255, 0.4),
                inset 0 2px 4px rgba(255, 255, 255, 0.2);
        }

        .profile-info h2 {
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0 0 4px;
            color: var(--ios-label);
        }

        .profile-info p {
            margin: 0;
            color: var(--ios-secondary);
            font-size: 0.9rem;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 20px;
        }

        .profile-stat {
            text-align: center;
            padding: 12px;
            background: var(--ios-surface-soft);
            border-radius: 12px;
        }

        .profile-stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: #007AFF;
        }

        .profile-stat-label {
            font-size: 0.75rem;
            color: var(--ios-secondary);
            margin-top: 2px;
        }

        /* ===== User Management Cards ===== */
        .user-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            background: var(--ios-surface-soft);
            border-radius: 14px;
            margin-bottom: 10px;
            transition: transform 0.2s ease;
        }

        .user-row:hover {
            transform: translateX(4px);
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            flex-shrink: 0;
        }

        .user-info {
            flex: 1;
        }

        .user-info h4 {
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0 0 2px;
            color: var(--ios-label);
        }

        .user-info p {
            margin: 0;
            font-size: 0.8rem;
            color: var(--ios-secondary);
        }

        .user-status {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .user-status.active {
            background: rgba(34, 197, 94, 0.2);
            color: var(--ios-success);
        }

        .user-status.pending {
            background: rgba(245, 158, 11, 0.2);
            color: var(--ios-warning);
        }

        /* ===== Report Cards ===== */
        .report-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            background: var(--ios-surface-soft);
            border-radius: 16px;
            margin-bottom: 12px;
            border-left: 3px solid var(--ios-blue);
            transition: transform 0.2s ease;
        }

        .report-card:hover {
            transform: translateX(4px);
        }

        .report-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            background: rgba(99, 102, 241, 0.15);
            color: var(--ios-blue);
            flex-shrink: 0;
        }

        .report-content {
            flex: 1;
        }

        .report-content h3 {
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0 0 4px;
            color: var(--ios-label);
        }

        .report-content p {
            margin: 0;
            font-size: 0.8rem;
            color: var(--ios-secondary);
        }

        .report-meta {
            text-align: right;
        }

        .report-count {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--ios-blue);
        }

        .report-label {
            font-size: 0.7rem;
            color: var(--ios-secondary);
        }

        /* ===== Settings Items ===== */
        .settings-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            background: var(--ios-surface-soft);
            border-radius: 14px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .settings-item:hover {
            background: rgba(99, 102, 241, 0.1);
            transform: translateX(4px);
        }

        .settings-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            background: rgba(99, 102, 241, 0.15);
            color: var(--ios-blue);
        }

        .settings-content {
            flex: 1;
        }

        .settings-content h4 {
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0 0 2px;
            color: var(--ios-label);
        }

        .settings-content p {
            margin: 0;
            font-size: 0.8rem;
            color: var(--ios-secondary);
        }

        .settings-arrow {
            color: var(--ios-secondary);
        }

        /* ===== iOS Floating Bottom Navigation ===== */
        .bottom-nav-container {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            justify-content: center;
            padding: 16px 20px calc(16px + env(safe-area-inset-bottom));
            pointer-events: none;
        }

        .floating-bottom-bar {
            display: flex;
            align-items: center;
            justify-content: space-around;
            gap: 4px;
            padding: 10px 16px;
            background: rgba(28, 28, 30, 0.72);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            border: 0.5px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--ios-radius-xl);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.4),
                0 2px 8px rgba(0, 0, 0, 0.2),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.15);
            pointer-events: auto;
            animation: floatBar 6s ease-in-out infinite;
            max-width: 380px;
            width: 100%;
        }

        body.light-theme .floating-bottom-bar {
            background: rgba(255, 255, 255, 0.82);
            border: 0.5px solid rgba(0, 0, 0, 0.1);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.12),
                0 2px 8px rgba(0, 0, 0, 0.08),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.8);
        }

        @keyframes floatBar {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .nav-item-bottom {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: var(--ios-radius-md);
            text-decoration: none;
            color: var(--ios-tab-inactive);
            transition: all 0.3s var(--ios-spring);
            position: relative;
            overflow: hidden;
        }

        .nav-item-bottom::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #007AFF, #5856D6);
            opacity: 0;
            transition: opacity 0.25s ease;
            border-radius: var(--ios-radius-md);
        }

        .nav-item-bottom:hover {
            color: var(--ios-label);
            transform: translateY(-3px);
        }

        .nav-item-bottom.active {
            color: white;
            transform: scale(1.08) translateY(-2px);
        }

        .nav-item-bottom.active::before {
            opacity: 1;
        }

        .nav-icon-wrapper {
            position: relative;
            z-index: 1;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-icon-wrapper i {
            font-size: 1.25rem;
            transition: transform 0.3s var(--ios-spring);
        }

        .nav-item-bottom.active .nav-icon-wrapper i {
            transform: scale(1.15);
            animation: iconSpring 0.5s var(--ios-spring);
        }

        @keyframes iconSpring {
            0% { transform: scale(1) translateY(0); }
            40% { transform: scale(1.25) translateY(-4px); }
            100% { transform: scale(1.15) translateY(0); }
        }

        .nav-label {
            position: relative;
            z-index: 1;
            font-size: 0.6rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            transition: all 0.3s ease;
        }

        .nav-item-bottom.active .nav-label {
            font-weight: 700;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* ===== Floating Safety Bot ===== */
        .safety-bot-container {
            position: fixed;
            bottom: 100px;
            right: 20px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .safety-bot {
            width: var(--bot-size);
            height: var(--bot-size);
            border-radius: 50%;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: 3px solid rgba(34, 197, 94, 0.3);
            box-shadow: 
                0 8px 32px rgba(34, 197, 94, 0.4),
                0 0 0 4px rgba(34, 197, 94, 0.1),
                inset 0 2px 4px rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            animation: botFloat 3s ease-in-out infinite, botPulse 2s ease-in-out infinite;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .safety-bot:hover {
            transform: scale(1.1);
            box-shadow: 
                0 12px 40px rgba(34, 197, 94, 0.5),
                0 0 0 6px rgba(34, 197, 94, 0.15),
                inset 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        .safety-bot i {
            font-size: 1.5rem;
            color: white;
            animation: shieldPulse 2s ease-in-out infinite;
        }

        @keyframes botFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes botPulse {
            0%, 100% { box-shadow: 0 8px 32px rgba(34, 197, 94, 0.4), 0 0 0 4px rgba(34, 197, 94, 0.1), inset 0 2px 4px rgba(255, 255, 255, 0.2); }
            50% { box-shadow: 0 12px 40px rgba(34, 197, 94, 0.5), 0 0 0 8px rgba(34, 197, 94, 0.15), inset 0 2px 4px rgba(255, 255, 255, 0.3); }
        }

        @keyframes shieldPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .safety-bot-tooltip {
            position: absolute;
            right: calc(var(--bot-size) + 12px);
            top: 50%;
            transform: translateY(-50%);
            background: var(--ios-card);
            border: 1px solid var(--ios-border);
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--ios-label);
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            box-shadow: var(--ios-shadow);
        }

        .safety-bot-tooltip::after {
            content: '';
            position: absolute;
            right: -6px;
            top: 50%;
            transform: translateY(-50%);
            border-width: 6px 0 6px 6px;
            border-style: solid;
            border-color: transparent transparent transparent var(--ios-border);
        }

        .safety-bot:hover .safety-bot-tooltip {
            opacity: 1;
            visibility: visible;
            right: calc(var(--bot-size) + 16px);
        }

        .safety-bot-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--ios-danger);
            color: white;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--ios-bg-top);
            box-shadow: 0 2px 8px rgba(248, 113, 113, 0.5);
            animation: badgePulse 2s ease-in-out infinite;
        }

        @keyframes badgePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Safety Bot Chat Widget */
        .safety-chat-widget {
            position: absolute;
            bottom: calc(var(--bot-size) + 16px);
            right: 0;
            width: 320px;
            background: var(--ios-card);
            border: 1px solid var(--ios-border);
            border-radius: 20px;
            box-shadow: var(--ios-shadow);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px) scale(0.95);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .safety-chat-widget.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .safety-chat-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .safety-chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }

        .safety-chat-title {
            flex: 1;
        }

        .safety-chat-title h4 {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
            color: white;
        }

        .safety-chat-title p {
            margin: 0;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .safety-chat-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease;
        }

        .safety-chat-close:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .safety-chat-body {
            padding: 16px;
            max-height: 300px;
            overflow-y: auto;
        }

        .safety-chat-message {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }

        .safety-chat-message.bot {
            align-items: flex-start;
        }

        .safety-chat-bubble {
            background: var(--ios-surface-soft);
            padding: 12px 14px;
            border-radius: 14px;
            font-size: 0.85rem;
            color: var(--ios-label);
            line-height: 1.5;
            max-width: 220px;
        }

        .safety-chat-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0 16px 16px;
        }

        .safety-chat-btn {
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid var(--ios-border);
            background: var(--ios-surface-soft);
            color: var(--ios-label);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            text-align: left;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .safety-chat-btn:hover {
            background: rgba(34, 197, 94, 0.1);
            border-color: #22c55e;
        }

        .safety-chat-btn i {
            color: #22c55e;
        }

        /* ===== Quick Actions ===== */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .quick-action {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px 8px;
            background: var(--ios-card);
            border: 1px solid var(--ios-border);
            border-radius: 16px;
            text-decoration: none;
            color: var(--ios-secondary);
            transition: all 0.2s ease;
        }

        .quick-action:hover {
            transform: translateY(-2px);
            box-shadow: var(--ios-shadow);
            color: var(--ios-label);
            border-color: #007AFF;
        }

        .quick-action-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            background: rgba(0, 122, 255, 0.15);
            color: #007AFF;
            transition: all 0.2s ease;
        }

        .quick-action:hover .quick-action-icon {
            background: linear-gradient(135deg, #007AFF, #5856D6);
            color: white;
            transform: scale(1.1);
        }

        .quick-action span {
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
        }

        /* ===== Charts Placeholder ===== */
        .chart-placeholder {
            height: 200px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(6, 182, 212, 0.1));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
            color: var(--ios-secondary);
        }

        .chart-placeholder i {
            font-size: 3rem;
            opacity: 0.3;
        }

        /* ===== Responsive ===== */
        @media (max-width: 480px) {
            .main-content {
                padding: 84px 12px 120px;
            }

            .top-nav {
                padding: 10px 12px;
            }

            .admin-badge {
                display: none;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .floating-bottom-bar {
                padding: 6px;
            }

            .nav-item-bottom {
                padding: 8px 4px;
            }

            .nav-icon-wrapper {
                width: 24px;
                height: 24px;
            }

            .nav-icon-wrapper i {
                font-size: 1rem;
            }

            .nav-label {
                font-size: 0.6rem;
            }

            .safety-bot-container {
                bottom: 90px;
                right: 12px;
            }

            .safety-chat-widget {
                width: calc(100vw - 100px);
                right: -10px;
            }

            .safety-bot-tooltip {
                display: none;
            }
        }

        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="top-nav-brand-group">
            <a href="index.php" class="top-nav-brand">
                <img src="otter.jpg" alt="ECHOGUIDE Logo">
                <span>ECHO<span style="color: #007AFF;">GUIDE</span></span>
            </a>
            <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to light theme" title="Switch to light theme">
                <i class="fas fa-moon" aria-hidden="true"></i>
            </button>
        </div>
        <div class="top-nav-actions">
            <span class="admin-badge">
                <i class="fas fa-shield-alt"></i>
                Admin
            </span>
            <button class="notification-btn" aria-label="Notifications">
                <i class="fas fa-bell"></i>
                <span class="notification-badge"></span>
            </button>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>

    <!-- Floating Safety Bot -->
    <div class="safety-bot-container">
        <div class="safety-chat-widget" id="safetyChatWidget">
            <div class="safety-chat-header">
                <div class="safety-chat-avatar">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="safety-chat-title">
                    <h4>Safety Bot</h4>
                    <p>System Monitoring Active</p>
                </div>
                <button class="safety-chat-close" onclick="toggleSafetyChat()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="safety-chat-body">
                <div class="safety-chat-message bot">
                    <div class="safety-chat-bubble">
                        Hello Admin! I'm monitoring system safety. Everything looks good. How can I help you today?
                    </div>
                </div>
            </div>
            <div class="safety-chat-actions">
                <button class="safety-chat-btn" onclick="showSafetyResponse('security')">
                    <i class="fas fa-lock"></i>
                    Check Security Status
                </button>
                <button class="safety-chat-btn" onclick="showSafetyResponse('backup')">
                    <i class="fas fa-database"></i>
                    Run System Backup
                </button>
                <button class="safety-chat-btn" onclick="showSafetyResponse('alert')">
                    <i class="fas fa-exclamation-triangle"></i>
                    View Safety Alerts
                </button>
                <button class="safety-chat-btn" onclick="showSafetyResponse('emergency')">
                    <i class="fas fa-phone-alt"></i>
                    Emergency Contacts
                </button>
            </div>
        </div>

        <div class="safety-bot" onclick="toggleSafetyChat()" title="Safety Bot - Click for assistance">
            <i class="fas fa-shield-alt"></i>
            <span class="safety-bot-tooltip">Safety Bot</span>
            <span class="safety-bot-badge">!</span>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <p class="welcome-text">Welcome back, Administrator</p>
            <h1 class="user-name"><?php echo htmlspecialchars($displayName); ?></h1>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value">1,284</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-value">1,156</div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-value">24</div>
                <div class="stat-label">This Week Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-value">3</div>
                <div class="stat-label">Pending Issues</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <span>Add User</span>
            </a>
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-file-export"></i>
                </div>
                <span>Export Data</span>
            </a>
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <span>Announcement</span>
            </a>
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <span>Settings</span>
            </a>
        </div>

        <!-- Overview Tab Content -->
        <div class="content-section <?php echo $activeTab === 'overview' ? 'active' : ''; ?>" id="tab-overview">
            <!-- Admin Profile Section -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['firstname'] ?? 'A', 0, 1)); ?>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($displayName); ?></h2>
                    <p><i class="fas fa-shield-alt" style="margin-right: 6px;"></i>System Administrator</p>
                    <p style="margin-top: 4px;"><i class="fas fa-envelope" style="margin-right: 6px;"></i>admin@echoguide.edu</p>
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-value">156</div>
                            <div class="profile-stat-label">Managed Users</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-value">42</div>
                            <div class="profile-stat-label">Events Created</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-value">98%</div>
                            <div class="profile-stat-label">Uptime</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Health Chart -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-chart-line" style="color: var(--ios-success);"></i>
                    System Activity
                </div>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-area"></i>
                    <span>Activity chart visualization</span>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-history" style="color: var(--ios-accent);"></i>
                    Recent Admin Activity
                </div>
                <div class="report-card" style="margin-bottom: 0;">
                    <div class="report-icon" style="width: 40px; height: 40px; font-size: 1rem;">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="report-content">
                        <h3>Approved New User Registration</h3>
                        <p>Approved student account for John Doe (ID: 2025001)</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-count" style="font-size: 0.75rem; color: var(--ios-secondary);">10m ago</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Tab Content -->
        <div class="content-section <?php echo $activeTab === 'users' ? 'active' : ''; ?>" id="tab-users">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-users" style="color: var(--ios-blue);"></i>
                    User Management
                </div>

                <div class="user-row">
                    <div class="user-avatar">JD</div>
                    <div class="user-info">
                        <h4>John Doe</h4>
                        <p>Student • ID: 2025001 • Academy of Engineering</p>
                    </div>
                    <span class="user-status active">Active</span>
                </div>

                <div class="user-row">
                    <div class="user-avatar">SM</div>
                    <div class="user-info">
                        <h4>Sarah Miller</h4>
                        <p>Student • ID: 2025002 • College of Arts</p>
                    </div>
                    <span class="user-status active">Active</span>
                </div>

                <div class="user-row">
                    <div class="user-avatar">MC</div>
                    <div class="user-info">
                        <h4>Michael Chen</h4>
                        <p>Student • ID: 2025003 • Business School</p>
                    </div>
                    <span class="user-status pending">Pending</span>
                </div>

                <div class="user-row">
                    <div class="user-avatar">EW</div>
                    <div class="user-info">
                        <h4>Emily Watson</h4>
                        <p>Student • ID: 2025004 • Medical School</p>
                    </div>
                    <span class="user-status active">Active</span>
                </div>

                <div class="user-row">
                    <div class="user-avatar">AJ</div>
                    <div class="user-info">
                        <h4>Alex Johnson</h4>
                        <p>Student • ID: 2025005 • Academy of Engineering</p>
                    </div>
                    <span class="user-status active">Active</span>
                </div>
            </div>

            <!-- User Stats -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-chart-pie" style="color: #a855f7;"></i>
                    User Statistics
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                    <div style="padding: 16px; background: var(--ios-surface-soft); border-radius: 14px; text-align: center;">
                        <div style="font-size: 1.8rem; font-weight: 800; color: var(--ios-blue);">892</div>
                        <div style="font-size: 0.8rem; color: var(--ios-secondary);">Engineering Students</div>
                    </div>
                    <div style="padding: 16px; background: var(--ios-surface-soft); border-radius: 14px; text-align: center;">
                        <div style="font-size: 1.8rem; font-weight: 800; color: var(--ios-success);">234</div>
                        <div style="font-size: 0.8rem; color: var(--ios-secondary);">Arts Students</div>
                    </div>
                    <div style="padding: 16px; background: var(--ios-surface-soft); border-radius: 14px; text-align: center;">
                        <div style="font-size: 1.8rem; font-weight: 800; color: var(--ios-warning);">98</div>
                        <div style="font-size: 0.8rem; color: var(--ios-secondary);">Business Students</div>
                    </div>
                    <div style="padding: 16px; background: var(--ios-surface-soft); border-radius: 14px; text-align: center;">
                        <div style="font-size: 1.8rem; font-weight: 800; color: #a855f7;">60</div>
                        <div style="font-size: 0.8rem; color: var(--ios-secondary);">Medical Students</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reports Tab Content -->
        <div class="content-section <?php echo $activeTab === 'reports' ? 'active' : ''; ?>" id="tab-reports">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-file-alt" style="color: var(--ios-accent);"></i>
                    System Reports
                </div>

                <div class="report-card">
                    <div class="report-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="report-content">
                        <h3>Weekly User Registrations</h3>
                        <p>New student signups and account activations</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-count">48</div>
                        <div class="report-label">This Week</div>
                    </div>
                </div>

                <div class="report-card">
                    <div class="report-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="report-content">
                        <h3>Event Participation</h3>
                        <p>Student attendance and engagement metrics</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-count">324</div>
                        <div class="report-label">Attendees</div>
                    </div>
                </div>

                <div class="report-card">
                    <div class="report-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="report-content">
                        <h3>Achievement Distribution</h3>
                        <p>Badges and awards earned by students</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-count">156</div>
                        <div class="report-label">Awards</div>
                    </div>
                </div>

                <div class="report-card">
                    <div class="report-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="report-content">
                        <h3>Security Incidents</h3>
                        <p>Login attempts and security alerts</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-count" style="color: var(--ios-success);">0</div>
                        <div class="report-label">Issues</div>
                    </div>
                </div>
            </div>

            <!-- Monthly Summary -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-chart-bar" style="color: #007AFF;"></i>
                    Monthly Summary
                </div>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-bar"></i>
                    <span>Monthly analytics visualization</span>
                </div>
            </div>
        </div>

        <!-- Settings Tab Content -->
        <div class="content-section <?php echo $activeTab === 'settings' ? 'active' : ''; ?>" id="tab-settings">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-cog" style="color: var(--ios-secondary);"></i>
                    System Settings
                </div>

                <div class="settings-item">
                    <div class="settings-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="settings-content">
                        <h4>User Permissions</h4>
                        <p>Manage role-based access control</p>
                    </div>
                    <i class="fas fa-chevron-right settings-arrow"></i>
                </div>

                <div class="settings-item">
                    <div class="settings-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="settings-content">
                        <h4>Notifications</h4>
                        <p>Configure alert and email settings</p>
                    </div>
                    <i class="fas fa-chevron-right settings-arrow"></i>
                </div>

                <div class="settings-item">
                    <div class="settings-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="settings-content">
                        <h4>Backup & Recovery</h4>
                        <p>Schedule automatic backups</p>
                    </div>
                    <i class="fas fa-chevron-right settings-arrow"></i>
                </div>

                <div class="settings-item">
                    <div class="settings-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <div class="settings-content">
                        <h4>Appearance</h4>
                        <p>Customize dashboard theme</p>
                    </div>
                    <i class="fas fa-chevron-right settings-arrow"></i>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-lock" style="color: var(--ios-danger);"></i>
                    Security Settings
                </div>

                <div class="settings-item">
                    <div class="settings-icon" style="background: rgba(248, 113, 113, 0.15); color: var(--ios-danger);">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="settings-content">
                        <h4>Change Password</h4>
                        <p>Update your admin account password</p>
                    </div>
                    <i class="fas fa-chevron-right settings-arrow"></i>
                </div>

                <div class="settings-item">
                    <div class="settings-icon" style="background: rgba(34, 197, 94, 0.15); color: var(--ios-success);">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="settings-content">
                        <h4>Two-Factor Authentication</h4>
                        <p>Enable 2FA for enhanced security</p>
                    </div>
                    <i class="fas fa-chevron-right settings-arrow"></i>
                </div>

                <div class="settings-item">
                    <div class="settings-icon" style="background: rgba(245, 158, 11, 0.15); color: var(--ios-warning);">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="settings-content">
                        <h4>Login History</h4>
                        <p>View recent account activity</p>
                    </div>
                    <i class="fas fa-chevron-right settings-arrow"></i>
                </div>
            </div>
        </div>
    </main>

    <!-- Floating Bottom Navigation -->
    <div class="bottom-nav-container">
        <nav class="floating-bottom-bar">
            <a href="?tab=overview" class="nav-item-bottom <?php echo $activeTab === 'overview' ? 'active' : ''; ?>" data-tab="overview">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-home"></i>
                </div>
                <span class="nav-label">Overview</span>
            </a>
            <a href="?tab=users" class="nav-item-bottom <?php echo $activeTab === 'users' ? 'active' : ''; ?>" data-tab="users">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-users"></i>
                </div>
                <span class="nav-label">Users</span>
            </a>
            <a href="?tab=reports" class="nav-item-bottom <?php echo $activeTab === 'reports' ? 'active' : ''; ?>" data-tab="reports">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <span class="nav-label">Reports</span>
            </a>
            <a href="?tab=settings" class="nav-item-bottom <?php echo $activeTab === 'settings' ? 'active' : ''; ?>" data-tab="settings">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-cog"></i>
                </div>
                <span class="nav-label">Settings</span>
            </a>
        </nav>
    </div>

    <script>
        // Theme Toggle Functionality
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const icon = themeToggle.querySelector('i');
        const THEME_STORAGE_KEY = 'echoguide-theme';

        const updateThemeToggle = (isLight) => {
            themeToggle.setAttribute('data-theme', isLight ? 'light' : 'dark');
            themeToggle.setAttribute('aria-label', isLight ? 'Switch to dark theme' : 'Switch to light theme');
            themeToggle.setAttribute('title', isLight ? 'Switch to dark theme' : 'Switch to light theme');
            icon.className = isLight ? 'fas fa-sun' : 'fas fa-moon';
        };

        // Check for saved theme preference
        const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
        const hasLightTheme = savedTheme === 'light';
        body.classList.toggle('light-theme', hasLightTheme);
        updateThemeToggle(hasLightTheme);

        // iOS Haptic Feedback Simulation
        function hapticFeedback(type = 'light') {
            if (navigator.vibrate) {
                const patterns = {
                    light: 10,
                    medium: 20,
                    heavy: 30,
                    success: [10, 50, 10],
                    error: [30, 50, 30]
                };
                navigator.vibrate(patterns[type] || 10);
            }
        }

        themeToggle.addEventListener('click', () => {
            hapticFeedback('light');
            body.classList.toggle('light-theme');
            const isLight = body.classList.contains('light-theme');

            updateThemeToggle(isLight);
            localStorage.setItem(THEME_STORAGE_KEY, isLight ? 'light' : 'dark');
        });

        window.addEventListener('storage', (event) => {
            if (event.key !== THEME_STORAGE_KEY) {
                return;
            }

            const isLight = event.newValue === 'light';
            body.classList.toggle('light-theme', isLight);
            updateThemeToggle(isLight);
        });

        // iOS Bottom Navigation with Haptic Feedback
        const navItems = document.querySelectorAll('.nav-item-bottom');
        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                hapticFeedback('light');
                this.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 100);
            });
        });

        // iOS Notification Button with Haptic
        const notificationBtn = document.querySelector('.notification-btn');
        notificationBtn.addEventListener('click', () => {
            hapticFeedback('medium');
            showNotification('Notifications feature coming soon!');
        });

        // iOS Quick Actions with Haptic Feedback
        document.querySelectorAll('.quick-action').forEach(action => {
            action.addEventListener('click', (e) => {
                e.preventDefault();
                hapticFeedback('medium');
                const text = action.querySelector('span').textContent;
                showNotification(`${text} - Coming soon!`);
            });
        });

        // iOS Settings Items with Haptic
        document.querySelectorAll('.settings-item').forEach(item => {
            item.addEventListener('click', () => {
                hapticFeedback('medium');
                const title = item.querySelector('h4').textContent;
                showNotification(`${title} settings - Coming soon!`);
            });
        });

        // iOS Stat Cards Haptic
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('click', () => {
                hapticFeedback('light');
            });
        });

        // Safety Bot Chat Toggle
        function toggleSafetyChat() {
            const chatWidget = document.getElementById('safetyChatWidget');
            chatWidget.classList.toggle('open');
        }

        // Safety Bot Response Handler
        function showSafetyResponse(type) {
            const responses = {
                security: '✅ All systems secure. No vulnerabilities detected. Last scan: 2 minutes ago.',
                backup: '💾 Backup initiated. Estimated completion: 5 minutes.',
                alert: '⚠️ 3 pending items: 2 password reset requests, 1 account verification.',
                emergency: '📞 Emergency Contacts:\n• IT Support: ext. 911\n• Security: ext. 555\n• Admin: ext. 100'
            };
            
            showNotification(responses[type] || 'Processing your request...');
        }

        // iOS-style Notification Function
        function showNotification(message) {
            hapticFeedback('light');
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 90px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(28, 28, 30, 0.92);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 0.5px solid rgba(255, 255, 255, 0.1);
                padding: 14px 24px;
                border-radius: 100px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
                z-index: 10000;
                font-size: 0.9rem;
                font-weight: 500;
                color: white;
                animation: iosSlideDown 0.4s var(--ios-spring);
                white-space: nowrap;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'iosSlideUp 0.3s var(--ios-ease-out)';
                setTimeout(() => notification.remove(), 300);
            }, 2800);
        }

        // iOS Animation Keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes iosSlideDown {
                0% { opacity: 0; transform: translateX(-50%) translateY(-30px) scale(0.9); }
                60% { transform: translateX(-50%) translateY(5px) scale(1.02); }
                100% { opacity: 1; transform: translateX(-50%) translateY(0) scale(1); }
            }
            @keyframes iosSlideUp {
                from { opacity: 1; transform: translateX(-50%) translateY(0) scale(1); }
                to { opacity: 0; transform: translateX(-50%) translateY(-20px) scale(0.95); }
            }
            @keyframes iosBounce {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.05); }
            }
        `;
        document.head.appendChild(style);

        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';
    </script>
</body>
</html>
