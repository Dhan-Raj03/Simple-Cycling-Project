<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { header("Location: ../frontend/admin_login.html"); exit(); }
include 'dbconnect.php';
$id   = isset($_GET['id'])   ? (int)$_GET['id']        : 0;
$name = isset($_GET['name']) ? urldecode($_GET['name']) : 'this participant';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Participant — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
        .delete-wrapper {
            max-width: 580px;
        }

        .danger-card {
            background: var(--bg-white);
            border: 1px solid #FECACA;
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(220, 38, 38, 0.08);
        }

        .danger-card h3 {
            color: #DC2626;
            border-bottom-color: #FEE2E2;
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
        </div>
    </nav>

    <div class="page-wrapper delete-wrapper">
        <?php if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes' && $id > 0): ?>
            <?php try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
                $stmt->bindParam(':id', $id); $stmt->execute();
            ?>
                <div class="card-box">
                    <div class="alert alert-success">✅ <strong><?php echo htmlspecialchars($name); ?></strong> has been removed.</div>
                    <a href="view_participants_edit_delete.php" class="btn btn-primary">← Back to Participants</a>
                </div>
            <?php } catch(PDOException $e) { echo '<div class="alert alert-danger">Error: '.htmlspecialchars($e->getMessage()).'</div>'; } ?>
        <?php else: ?>
            <div class="breadcrumb">
                <a href="admin_menu.php">Admin</a>
                <span class="breadcrumb-sep">/</span>
                <a href="view_participants_edit_delete.php">Participants</a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current">Delete</span>
            </div>

            <div class="page-title" style="color:#DC2626">⚠️ Confirm <span style="color:var(--charcoal)">Delete</span></div>
            <p class="page-subtitle">This action cannot be undone.</p>

            <div class="card-box danger-card">
                <h3>🗑️ Delete Participant</h3>
                <p style="margin-bottom:1.5rem;color:var(--warm-gray)">
                    Are you sure you want to permanently delete <strong style="color:var(--charcoal)"><?php echo htmlspecialchars($name); ?></strong>?
                </p>
                <form method="POST" action="delete.php?id=<?php echo $id; ?>&name=<?php echo urlencode($name); ?>" style="display:flex;gap:1rem;flex-wrap:wrap">
                    <input type="hidden" name="confirm" value="yes">
                    <button type="submit" class="btn btn-danger-custom">Yes, Delete</button>
                    <a href="view_participants_edit_delete.php" class="btn btn-outline-orange">Cancel</a>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
