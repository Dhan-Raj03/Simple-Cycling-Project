<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { header("Location: ../frontend/admin_login.html"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
        .nav-user {
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--warm-gray);
        }

        .nav-logout {
            color: #DC2626 !important;
            font-weight: 600;
        }

        .nav-logout:hover {
            color: #B91C1C !important;
        }

        /* Soft cream welcome bar with burnt orange text */
        .welcome-bar {
            background: #FFF6EE;
            border: 1px solid rgba(232, 83, 14, 0.22);
            border-radius: 12px;
            padding: 0.95rem 1.35rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            color: var(--orange);
            font-size: 0.95rem;
            font-weight: 500;
        }

        .welcome-bar strong {
            color: var(--orange-dark);
            font-weight: 700;
        }

        .welcome-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--orange);
            box-shadow: 0 0 0 4px rgba(232, 83, 14, 0.16);
            flex-shrink: 0;
        }

        /* Clean white menu cards with orange lift on hover */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .menu-card {
            background: var(--bg-white);
            border: 1.5px solid #EFEAE2;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(232, 83, 14, 0.08);
            padding: 2.25rem 1.75rem;
            text-align: center;
            text-decoration: none;
            color: var(--charcoal);
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            border-color: var(--orange);
            box-shadow: 0 16px 36px rgba(232, 83, 14, 0.14);
        }

        .menu-card-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: var(--orange-tint);
            color: var(--orange);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.15rem;
            transition: background-color 0.22s ease, color 0.22s ease;
        }

        .menu-card:hover .menu-card-icon {
            background: var(--orange);
            color: #FFFFFF;
        }

        .menu-card-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--charcoal);
            margin-bottom: 0.45rem;
        }

        .menu-card-desc {
            font-size: 0.9rem;
            color: var(--warm-gray);
            line-height: 1.55;
        }

        .menu-card.danger .menu-card-icon {
            background: #FEF2F2;
            color: #DC2626;
        }

        .menu-card.danger:hover {
            border-color: #DC2626;
            box-shadow: 0 16px 36px rgba(220, 38, 38, 0.12);
        }

        .menu-card.danger:hover .menu-card-icon {
            background: #DC2626;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-lines"></div>

    <nav class="topnav">
        <a href="../frontend/index.html" class="nav-logo">Cit<span>-E</span> Cycling</a>
        <div class="nav-links">
            <span class="nav-user"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="nav-logout">Logout</a>
        </div>
    </nav>

    <div class="page-wrapper wide">
        <div class="welcome-bar">
            <div class="welcome-dot"></div>
            <span>Logged in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
        </div>

        <div class="page-title">Admin <span>Portal</span></div>
        <p class="page-subtitle">Manage competition participants, scores and search results.</p>

        <div class="menu-grid">
            <a href="search_form.php" class="menu-card">
                <div class="menu-card-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <div class="menu-card-title">Search</div>
                <div class="menu-card-desc">Find participants or clubs by name</div>
            </a>

            <a href="view_participants_edit_delete.php" class="menu-card">
                <div class="menu-card-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div class="menu-card-title">Participants</div>
                <div class="menu-card-desc">View, edit and delete participant records</div>
            </a>

            <a href="logout.php" class="menu-card danger">
                <div class="menu-card-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </div>
                <div class="menu-card-title">Logout</div>
                <div class="menu-card-desc">End your current admin session</div>
            </a>
        </div>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
