<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { header("Location: ../frontend/admin_login.html"); exit(); }
include 'dbconnect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
        .nav-logout {
            color: #DC2626 !important;
            font-weight: 600;
        }

        .table-card {
            background: var(--bg-white);
            border: 1px solid #EDE6DD;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(232, 83, 14, 0.08);
            padding: 0;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .cell-id {
            color: #9CA3AF !important;
            font-weight: 500;
        }

        .cell-email {
            color: var(--warm-gray) !important;
        }

        .cell-metric {
            color: var(--orange) !important;
            font-weight: 600;
        }

        .actions-cell {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-lines"></div>

    <nav class="topnav">
        <a href="../frontend/index.html" class="nav-logo">Cit<span>-E</span> Cycling</a>
        <div class="nav-links">
            <a href="admin_menu.php">Admin Menu</a>
            <a href="logout.php" class="nav-logout">Logout</a>
        </div>
    </nav>

    <div class="page-wrapper wide">
        <div class="breadcrumb">
            <a href="admin_menu.php">Admin</a>
            <span class="breadcrumb-sep">/</span>
            <span class="breadcrumb-current">All Participants</span>
        </div>

        <div class="page-title">All <span>Participants</span></div>
        <p class="page-subtitle">View, edit or remove participants from the competition.</p>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">✅ Participant successfully deleted.</div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Power (W)</th>
                            <th>Distance (km)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        $stmt = $conn->query("SELECT * FROM participant ORDER BY surname ASC");
                        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($participants as $p):
                    ?>
                        <tr>
                            <td class="cell-id"><?php echo $p['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($p['firstname'] . ' ' . $p['surname']); ?></strong></td>
                            <td class="cell-email"><?php echo htmlspecialchars($p['email']); ?></td>
                            <td class="cell-metric"><?php echo $p['power_output']; ?></td>
                            <td class="cell-metric"><?php echo $p['distance']; ?></td>
                            <td>
                                <div class="actions-cell">
                                    <a href="edit_participant.php?id=<?php echo $p['id']; ?>" class="btn btn-warn btn-sm">✏️ Edit</a>
                                    <a href="delete.php?id=<?php echo $p['id']; ?>&name=<?php echo urlencode($p['firstname'].' '.$p['surname']); ?>" class="btn btn-danger-custom btn-sm">🗑️ Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php } catch(PDOException $e) { echo '<tr><td colspan="6" style="color:#DC2626;padding:1rem">Error: '.htmlspecialchars($e->getMessage()).'</td></tr>'; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
