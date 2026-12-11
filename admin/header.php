<?php
// 1. Security Check (Gatekeeper) - Runs on every page that includes header
require_once 'admin_check.php'; 

// 2. Config
require_once '../config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CEMS - Staff Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* === EMERALD GREEN THEME === */
        :root {
            --emerald-dark: #022c22;
            --emerald-main: #064e3b;
            --emerald-light: #10b981;
            --gold: #D4AF37;
            --sidebar-width: 260px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, var(--emerald-main) 0%, var(--emerald-dark) 100%);
            color: white;
            min-height: 100vh;
            display: flex;
        }

        /* === SIDEBAR === */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(0, 40, 30, 0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--gold);
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            padding: 20px;
            box-shadow: 4px 0 15px rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .brand {
            font-size: 1.8rem;
            color: var(--gold);
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 40px;
            letter-spacing: 2px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 20px;
        }

        .nav-menu { list-style: none; flex: 1; }
        .nav-item { margin-bottom: 10px; }

        .nav-link {
            display: flex; align-items: center; padding: 15px 20px;
            color: #ccc; text-decoration: none; font-size: 1rem;
            border-left: 4px solid transparent; transition: all 0.3s;
        }
        .nav-link i { width: 30px; font-size: 1.2rem; text-align: center; }

        .nav-link:hover, .nav-link.active {
            background: rgba(16, 185, 129, 0.1); 
            color: white; border-left: 4px solid var(--emerald-light);
        }

        .user-info {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px; text-align: center;
            font-size: 0.9rem; color: #888;
        }

        /* === MAIN CONTENT === */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1; padding: 40px; width: 100%;
        }

        .page-header {
            margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 15px; display: flex;
            justify-content: space-between; align-items: center;
        }
        .page-title { font-size: 2rem; color: white; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand">CEMS Staff</div>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="events.php" class="nav-link">
                    <i class="fas fa-calendar-alt"></i> Manage Events
                </a>
            </li>
            <li class="nav-item">
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
            <li class="nav-item">
                <a href="participants.php" class="nav-link">
                    <i class="fas fa-clipboard-list"></i> Registrations
                </a>
            </li>
            <li class="nav-item">
                <a href="../index.php" class="nav-link">
                    <i class="fas fa-home"></i> Visit Website
                </a>
            </li>
        </ul>

        <div class="user-info">
            Logged in as Staff<br>
            <a href="../auth/logout.php" style="color: #ff9999; text-decoration: none; font-weight:bold;">Logout</a>
        </div>
    </nav>

    <div class="main-content">