<?php
declare(strict_types=1);

session_start();

// Check if user is logged in and is a student
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$displayName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
$academy = $user['academy'] ?? '';
$studentId = $user['student_id'] ?? '';

// Get active tab from URL, default to 'home'
$activeTab = $_GET['tab'] ?? 'home';
$allowedTabs = ['home', 'messages', 'events', 'news'];
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Student Dashboard - ECHOGUIDE</title>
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
        .top-nav, .stat-card, .card, .achievement-card, .event-card, .news-card, 
        .profile-header, .quick-action, .settings-item, .user-row, .report-card,
        .floating-bottom-bar, .safety-bot, .safety-chat-widget,
        .profile-stat, .progress-bar, .achievement-icon, .event-date {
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

        /* ===== Top Navigation ===== */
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
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: filter 0.3s ease;
        }

        .user-name:hover {
            filter: drop-shadow(0 0 12px rgba(0, 122, 255, 0.6)) drop-shadow(0 0 24px rgba(0, 122, 255, 0.3));
        }

        /* ===== Stats Cards ===== */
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
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.1);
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

        .stat-icon.purple {
            background: linear-gradient(135deg, rgba(175, 82, 222, 0.2), rgba(175, 82, 222, 0.1));
            color: var(--ios-purple);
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

        /* ===== iOS Profile Section ===== */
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
            background: linear-gradient(135deg, var(--ios-blue), #5856D6);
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
            padding: 14px;
            background: var(--ios-surface-soft);
            border-radius: var(--ios-radius-sm);
            backdrop-filter: blur(10px);
            border: 0.5px solid rgba(255, 255, 255, 0.05);
        }

        .profile-stat-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--ios-blue);
            letter-spacing: -0.02em;
        }

        .profile-stat-label {
            font-size: 0.75rem;
            color: var(--ios-secondary);
            margin-top: 2px;
        }

        /* ===== iOS Achievement Cards ===== */
        .achievement-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px;
            background: var(--ios-surface-soft);
            border-radius: var(--ios-radius-md);
            margin-bottom: 12px;
            transition: transform 0.2s var(--ios-spring), box-shadow 0.2s ease;
            cursor: pointer;
            border: 0.5px solid rgba(255, 255, 255, 0.05);
        }

        .achievement-card:hover {
            transform: translateX(6px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }

        .achievement-card:active {
            transform: scale(0.98);
        }

        .achievement-icon {
            width: 56px;
            height: 56px;
            border-radius: var(--ios-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .achievement-icon.gold {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: white;
        }

        .achievement-icon.silver {
            background: linear-gradient(135deg, #E8E8E8, #A0A0A0);
            color: white;
        }

        .achievement-icon.bronze {
            background: linear-gradient(135deg, #CD7F32, #A0522D);
            color: white;
        }

        .achievement-content h3 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0 0 4px;
            color: var(--ios-label);
        }

        .achievement-content p {
            margin: 0;
            font-size: 0.85rem;
            color: var(--ios-secondary);
        }

        .achievement-date {
            font-size: 0.75rem;
            color: var(--ios-secondary);
            margin-top: 4px;
        }

        /* ===== iOS Event Cards ===== */
        .event-card {
            display: flex;
            gap: 16px;
            padding: 18px;
            background: var(--ios-surface-soft);
            border-radius: var(--ios-radius-md);
            margin-bottom: 12px;
            border-left: 3px solid var(--ios-blue);
            transition: transform 0.2s var(--ios-spring), box-shadow 0.2s ease;
            cursor: pointer;
            border: 0.5px solid rgba(255, 255, 255, 0.05);
        }

        .event-card:hover {
            transform: translateX(6px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }

        .event-card:active {
            transform: scale(0.98);
        }

        .event-date {
            text-align: center;
            min-width: 64px;
            padding: 12px 8px;
            background: var(--ios-card);
            border-radius: var(--ios-radius-sm);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .event-day {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--ios-blue);
        }

        .event-month {
            font-size: 0.7rem;
            color: var(--ios-secondary);
            text-transform: uppercase;
            font-weight: 600;
        }

        .event-content h3 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0 0 6px;
            color: var(--ios-label);
        }

        .event-content p {
            margin: 0 0 8px;
            font-size: 0.85rem;
            color: var(--ios-secondary);
        }

        .event-meta {
            display: flex;
            gap: 16px;
            font-size: 0.75rem;
            color: var(--ios-secondary);
        }

        .event-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ===== iOS News Cards ===== */
        .news-card {
            background: var(--ios-surface-soft);
            border-radius: var(--ios-radius-md);
            overflow: hidden;
            margin-bottom: 16px;
            transition: transform 0.25s var(--ios-spring), box-shadow 0.2s ease;
            cursor: pointer;
            border: 0.5px solid rgba(255, 255, 255, 0.05);
        }

        .news-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .news-card:active {
            transform: scale(0.98);
        }

        .news-image {
            width: 100%;
            height: 160px;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: rgba(255, 255, 255, 0.3);
        }

        .news-content {
            padding: 16px;
        }

        .news-category {
            display: inline-block;
            padding: 4px 10px;
            background: rgba(99, 102, 241, 0.2);
            color: var(--ios-blue);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .news-card h3 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0 0 8px;
            color: var(--ios-label);
            line-height: 1.4;
        }

        .news-card p {
            margin: 0 0 12px;
            font-size: 0.85rem;
            color: var(--ios-secondary);
            line-height: 1.5;
        }

        .news-date {
            font-size: 0.75rem;
            color: var(--ios-secondary);
        }

        /* ===== Floating Bottom Navigation ===== */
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
            background: linear-gradient(135deg, var(--ios-blue), #5856D6);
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

        /* ===== Quick Actions ===== */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        /* ===== iOS Quick Actions ===== */
        .quick-action {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 18px 8px;
            background: var(--ios-card);
            border: 0.5px solid var(--ios-border);
            border-radius: var(--ios-radius-md);
            text-decoration: none;
            color: var(--ios-secondary);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 
                0 1px 3px rgba(0, 0, 0, 0.12),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.1);
            transition: transform 0.15s var(--ios-spring), box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .quick-action::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.1) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .quick-action:hover::before {
            opacity: 1;
        }

        .quick-action:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 4px 12px rgba(0, 0, 0, 0.15),
                inset 0 0.5px 0 0 rgba(255, 255, 255, 0.15);
            color: var(--ios-label);
        }

        .quick-action:active {
            transform: scale(0.92);
            transition: transform 0.1s ease;
        }

        .quick-action-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--ios-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            background: linear-gradient(135deg, rgba(0, 122, 255, 0.15), rgba(0, 122, 255, 0.05));
            color: var(--ios-blue);
            transition: all 0.25s var(--ios-spring);
        }

        .quick-action:hover .quick-action-icon {
            background: linear-gradient(135deg, var(--ios-blue), #5856D6);
            color: white;
            transform: scale(1.1) rotate(-5deg);
            box-shadow: 0 4px 12px rgba(0, 122, 255, 0.3);
        }

        .quick-action span {
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
        }

        /* ===== Progress Bar ===== */
        .progress-container {
            margin-top: 12px;
        }

        .progress-bar {
            height: 8px;
            background: var(--ios-surface);
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--ios-blue), var(--ios-accent));
            border-radius: 999px;
            transition: width 0.5s ease;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--ios-secondary);
            margin-top: 6px;
        }

        /* ===== Responsive ===== */
        @media (max-width: 480px) {
            .main-content {
                padding: 84px 12px 120px;
            }

            .top-nav {
                padding: 10px 12px;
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
                <span>ECHO<span style="color: var(--ios-blue);">GUIDE</span></span>
            </a>
            <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to light theme" title="Switch to light theme">
                <i class="fas fa-moon" aria-hidden="true"></i>
            </button>
        </div>
        <div class="top-nav-actions">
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

    <!-- Main Content -->
    <main class="main-content">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <p class="welcome-text">Welcome back,</p>
            <h1 class="user-name"><?php echo htmlspecialchars($displayName); ?></h1>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-value">12</div>
                <div class="stat-label">Achievements</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-value">8</div>
                <div class="stat-label">Events Joined</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="stat-value">15</div>
                <div class="stat-label">Day Streak</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-value">2.4k</div>
                <div class="stat-label">Points</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-book"></i>
                </div>
                <span>Resources</span>
            </a>
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-users"></i>
                </div>
                <span>Community</span>
            </a>
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <span>Progress</span>
            </a>
            <a href="#" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <span>Settings</span>
            </a>
        </div>

        <!-- Home Tab Content -->
        <div class="content-section <?php echo $activeTab === 'home' ? 'active' : ''; ?>" id="tab-home">
            <!-- Profile Section -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['firstname'] ?? 'S', 0, 1)); ?>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($displayName); ?></h2>
                    <p><i class="fas fa-graduation-cap" style="margin-right: 6px;"></i><?php echo htmlspecialchars($academy); ?></p>
                    <p style="margin-top: 4px;"><i class="fas fa-id-card" style="margin-right: 6px;"></i>ID: <?php echo htmlspecialchars($studentId); ?></p>
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-value">85%</div>
                            <div class="profile-stat-label">Completion</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-value">24</div>
                            <div class="profile-stat-label">Sessions</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-value">A</div>
                            <div class="profile-stat-label">Grade</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Card -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-chart-pie" style="color: var(--ios-blue);"></i>
                    Weekly Progress
                </div>
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 75%;"></div>
                    </div>
                    <div class="progress-label">
                        <span>75% Complete</span>
                        <span>3/4 tasks</span>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-clock" style="color: var(--ios-accent);"></i>
                    Recent Activity
                </div>
                <div class="achievement-card" style="margin-bottom: 0;">
                    <div class="achievement-icon silver" style="width: 44px; height: 44px; font-size: 1.1rem;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="achievement-content">
                        <h3>Completed Daily Check-in</h3>
                        <p>Maintained your 15-day streak</p>
                        <div class="achievement-date">2 hours ago</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Tab Content -->
        <div class="content-section <?php echo $activeTab === 'messages' ? 'active' : ''; ?>" id="tab-messages">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-comment-dots" style="color: var(--ios-blue);"></i>
                    Messages
                </div>

                <div class="message-row" style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--ios-surface-soft); border-radius: var(--ios-radius-md); margin-bottom: 10px; cursor: pointer; transition: transform 0.2s var(--ios-spring);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--ios-blue), #5856D6); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: white; flex-shrink: 0;">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--ios-label);">Dr. Sarah Chen</h4>
                            <span style="font-size: 0.75rem; color: var(--ios-secondary);">10:30 AM</span>
                        </div>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--ios-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Your appointment is confirmed for tomorrow at 2 PM.</p>
                    </div>
                    <div style="width: 8px; height: 8px; border-radius: 50%; background: var(--ios-blue); flex-shrink: 0; box-shadow: 0 0 8px var(--ios-blue);"></div>
                </div>

                <div class="message-row" style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--ios-surface-soft); border-radius: var(--ios-radius-md); margin-bottom: 10px; cursor: pointer; transition: transform 0.2s var(--ios-spring);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--ios-success), #30D158); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: white; flex-shrink: 0;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--ios-label);">Peer Support Group</h4>
                            <span style="font-size: 0.75rem; color: var(--ios-secondary);">Yesterday</span>
                        </div>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--ios-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Alex: Thanks everyone for the support today!</p>
                    </div>
                    <div style="min-width: 24px; height: 24px; border-radius: 12px; background: var(--ios-success); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; flex-shrink: 0;">3</div>
                </div>

                <div class="message-row" style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--ios-surface-soft); border-radius: var(--ios-radius-md); margin-bottom: 10px; cursor: pointer; transition: transform 0.2s var(--ios-spring);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--ios-purple), #BF5AF2); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: white; flex-shrink: 0;">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--ios-label);">ECHO GUIDE Team</h4>
                            <span style="font-size: 0.75rem; color: var(--ios-secondary);">2 days ago</span>
                        </div>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--ios-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">New resources are available in your dashboard.</p>
                    </div>
                </div>

                <div class="message-row" style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--ios-surface-soft); border-radius: var(--ios-radius-md); margin-bottom: 10px; cursor: pointer; transition: transform 0.2s var(--ios-spring);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--ios-warning), #FF9F0A); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: white; flex-shrink: 0;">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--ios-label);">Event Reminders</h4>
                            <span style="font-size: 0.75rem; color: var(--ios-secondary);">3 days ago</span>
                        </div>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--ios-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Don't forget: Mindfulness session starts in 1 hour.</p>
                    </div>
                </div>

                <div class="message-row" style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--ios-surface-soft); border-radius: var(--ios-radius-md); margin-bottom: 10px; cursor: pointer; transition: transform 0.2s var(--ios-spring);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--ios-teal), #64D2FF); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: white; flex-shrink: 0;">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--ios-label);">Achievement Unlocked</h4>
                            <span style="font-size: 0.75rem; color: var(--ios-secondary);">1 week ago</span>
                        </div>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--ios-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Congratulations! You've earned the 15-Day Streak badge.</p>
                    </div>
                </div>
            </div>

            <!-- Compose Button -->
            <button style="width: 100%; padding: 16px; background: linear-gradient(135deg, var(--ios-blue), #5856D6); color: white; border: none; border-radius: var(--ios-radius-md); font-size: 1rem; font-weight: 600; cursor: pointer; box-shadow: 0 4px 16px rgba(0, 122, 255, 0.3); transition: transform 0.2s var(--ios-spring);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''" onclick="showNotification('Compose message - Coming soon!')">
                <i class="fas fa-pen" style="margin-right: 8px;"></i> New Message
            </button>
        </div>

        <!-- Events Tab Content -->
        <div class="content-section <?php echo $activeTab === 'events' ? 'active' : ''; ?>" id="tab-events">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-calendar-alt" style="color: var(--ios-accent);"></i>
                    Upcoming Events
                </div>

                <div class="event-card">
                    <div class="event-date">
                        <div class="event-day">15</div>
                        <div class="event-month">MAR</div>
                    </div>
                    <div class="event-content">
                        <h3>Mental Health Awareness Workshop</h3>
                        <p>Join us for an interactive session on stress management techniques and coping strategies.</p>
                        <div class="event-meta">
                            <span><i class="fas fa-clock"></i> 2:00 PM</span>
                            <span><i class="fas fa-map-marker-alt"></i> Online</span>
                            <span><i class="fas fa-users"></i> 45 joined</span>
                        </div>
                    </div>
                </div>

                <div class="event-card">
                    <div class="event-date">
                        <div class="event-day">18</div>
                        <div class="event-month">MAR</div>
                    </div>
                    <div class="event-content">
                        <h3>Peer Support Group Meeting</h3>
                        <p>Weekly gathering for students to share experiences and support each other in a safe environment.</p>
                        <div class="event-meta">
                            <span><i class="fas fa-clock"></i> 4:00 PM</span>
                            <span><i class="fas fa-map-marker-alt"></i> Student Center</span>
                            <span><i class="fas fa-users"></i> 28 joined</span>
                        </div>
                    </div>
                </div>

                <div class="event-card">
                    <div class="event-date">
                        <div class="event-day">22</div>
                        <div class="event-month">MAR</div>
                    </div>
                    <div class="event-content">
                        <h3>Mindfulness Meditation Session</h3>
                        <p>Guided meditation practice to help reduce anxiety and improve focus during exam season.</p>
                        <div class="event-meta">
                            <span><i class="fas fa-clock"></i> 10:00 AM</span>
                            <span><i class="fas fa-map-marker-alt"></i> Wellness Room</span>
                            <span><i class="fas fa-users"></i> 32 joined</span>
                        </div>
                    </div>
                </div>

                <div class="event-card">
                    <div class="event-date">
                        <div class="event-day">25</div>
                        <div class="event-month">MAR</div>
                    </div>
                    <div class="event-content">
                        <h3>Study Skills & Time Management</h3>
                        <p>Learn effective study techniques and time management strategies to balance academics and wellness.</p>
                        <div class="event-meta">
                            <span><i class="fas fa-clock"></i> 3:00 PM</span>
                            <span><i class="fas fa-map-marker-alt"></i> Library Hall</span>
                            <span><i class="fas fa-users"></i> 56 joined</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Past Events -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-history" style="color: var(--ios-secondary);"></i>
                    Past Events
                </div>
                <div class="achievement-card" style="margin-bottom: 0;">
                    <div class="achievement-icon silver" style="width: 44px; height: 44px; font-size: 1.1rem;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="achievement-content">
                        <h3>Self-Care Strategies Seminar</h3>
                        <p>You attended this event on March 5, 2026</p>
                        <div class="achievement-date">+50 points earned</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- News Tab Content -->
        <div class="content-section <?php echo $activeTab === 'news' ? 'active' : ''; ?>" id="tab-news">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-newspaper" style="color: var(--ios-blue);"></i>
                    Latest News & Updates
                </div>

                <div class="news-card">
                    <div class="news-image">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="news-content">
                        <span class="news-category">Wellness</span>
                        <h3>New Mindfulness Resources Available</h3>
                        <p>We've added 15 new guided meditation tracks and breathing exercises to help you manage stress during exams.</p>
                        <div class="news-date"><i class="fas fa-clock" style="margin-right: 6px;"></i>Posted 2 hours ago</div>
                    </div>
                </div>

                <div class="news-card">
                    <div class="news-image" style="background: linear-gradient(135deg, #a855f7, #6366f1);">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="news-content">
                        <span class="news-category" style="background: rgba(168, 85, 247, 0.2); color: #a855f7;">Achievement</span>
                        <h3>March Wellness Challenge Launched</h3>
                        <p>Join our monthly challenge to earn bonus points and exclusive badges. Complete daily wellness activities to win!</p>
                        <div class="news-date"><i class="fas fa-clock" style="margin-right: 6px;"></i>Posted yesterday</div>
                    </div>
                </div>

                <div class="news-card">
                    <div class="news-image" style="background: linear-gradient(135deg, #22c55e, #06b6d4);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="news-content">
                        <span class="news-category" style="background: rgba(34, 197, 94, 0.2); color: #22c55e;">Community</span>
                        <h3>Peer Mentorship Program Now Open</h3>
                        <p>Applications are now open for the new peer mentorship program. Train to become a wellness ambassador.</p>
                        <div class="news-date"><i class="fas fa-clock" style="margin-right: 6px;"></i>Posted 3 days ago</div>
                    </div>
                </div>

                <div class="news-card">
                    <div class="news-image" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="news-content">
                        <span class="news-category" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b;">Announcement</span>
                        <h3>System Maintenance Scheduled</h3>
                        <p>ECHOGUIDE will undergo maintenance on March 20, 2026 from 2:00 AM to 4:00 AM. Services may be limited.</p>
                        <div class="news-date"><i class="fas fa-clock" style="margin-right: 6px;"></i>Posted 5 days ago</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Floating Bottom Navigation -->
    <div class="bottom-nav-container">
        <nav class="floating-bottom-bar">
            <a href="?tab=home" class="nav-item-bottom <?php echo $activeTab === 'home' ? 'active' : ''; ?>" data-tab="home">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-user"></i>
                </div>
                <span class="nav-label">Profile</span>
            </a>
            <a href="?tab=messages" class="nav-item-bottom <?php echo $activeTab === 'messages' ? 'active' : ''; ?>" data-tab="messages">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-comment-dots"></i>
                </div>
                <span class="nav-label">Messages</span>
            </a>
            <a href="?tab=events" class="nav-item-bottom <?php echo $activeTab === 'events' ? 'active' : ''; ?>" data-tab="events">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <span class="nav-label">Events</span>
            </a>
            <a href="?tab=news" class="nav-item-bottom <?php echo $activeTab === 'news' ? 'active' : ''; ?>" data-tab="news">
                <div class="nav-icon-wrapper">
                    <i class="fas fa-newspaper"></i>
                </div>
                <span class="nav-label">News</span>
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

        // iOS Bottom Navigation Animation with Haptic Feedback
        const navItems = document.querySelectorAll('.nav-item-bottom');
        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                hapticFeedback('light');
                // Add spring animation reset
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

        // iOS Stat Cards Haptic
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('click', () => {
                hapticFeedback('light');
            });
        });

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
