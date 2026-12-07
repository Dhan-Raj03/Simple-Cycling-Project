<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
        .nav-logout {
            color: #DC2626 !important;
            font-weight: 600;
        }

        .search-wrapper {
            max-width: 960px;
        }

        .search-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.75rem;
            align-items: stretch;
        }

        .search-card {
            background: var(--bg-white);
            border: 1px solid rgba(232, 83, 14, 0.10);
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(232, 83, 14, 0.08), 0 4px 12px rgba(26, 26, 26, 0.03);
            padding: 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            margin-bottom: 0;
        }

        .search-card h3 {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 1.25rem;
            margin-bottom: 1.4rem;
            padding-bottom: 0.9rem;
            border-bottom: 1px solid var(--border-warm);
        }

        .card-badge-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--orange-tint);
            color: var(--orange);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }

        @media (max-width: 720px) {
            .search-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-lines"></div>

    <nav class="topnav">
        <a href="../frontend/index.html" class="nav-logo">Cit<span>-E</span> Cycling</a>
        <div class="nav-links">
            <a href="admin_menu.php">Admin</a>
            <a href="logout.php" class="nav-logout">Logout</a>
        </div>
    </nav>

    <div class="page-wrapper wide search-wrapper">
        <div class="breadcrumb">
            <a href="admin_menu.php">Admin</a>
            <span class="breadcrumb-sep">/</span>
            <span class="breadcrumb-current">Search</span>
        </div>

        <div class="page-title">Search <span>Records</span></div>
        <p class="page-subtitle">Find participants by name or look up club statistics.</p>

        <div class="search-grid">
            <div class="card-box search-card">
                <div>
                    <h3><span class="card-badge-icon">👤</span> Search Participants</h3>
                    <form action="search_result.php" method="POST">
                        <div class="form-group">
                            <label class="form-label">First Name or Surname</label>
                            <input type="text" class="form-control" name="firstname" placeholder="e.g. Ken or Gammidge" required>
                        </div>
                        <input type="hidden" name="participant" value="1">
                        <button type="submit" class="btn btn-primary btn-full" style="margin-top:0.5rem">Search →</button>
                    </form>
                </div>
            </div>

            <div class="card-box search-card">
                <div>
                    <h3><span class="card-badge-icon">🏆</span> Search Clubs</h3>
                    <form action="search_result.php" method="POST">
                        <div class="form-group">
                            <label class="form-label">Club Name</label>
                            <input type="text" class="form-control" name="club" placeholder="e.g. Roker Rollers" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full" style="margin-top:0.5rem">Search →</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
