<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { header("Location: ../frontend/admin_login.html"); exit(); }
include 'dbconnect.php';
try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = (int)$_POST['id'];
        $power_output = (float)$_POST['power_output'];
        $distance = (float)$_POST['distance_travelled'];
        if ($power_output < 0 || $distance < 0) { $error = "Values cannot be negative."; }
        else {
            $stmt = $conn->prepare("UPDATE participant SET power_output = :power_output, distance = :distance WHERE id = :id");
            $stmt->bindParam(':power_output', $power_output); $stmt->bindParam(':distance', $distance); $stmt->bindParam(':id', $id);
            $stmt->execute(); $success = true;
        }
    } else {
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id); $stmt->execute();
        $participant = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} catch(PDOException $e) { $dbError = $e->getMessage(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Participant — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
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

    <div class="page-wrapper">
    <?php if (isset($dbError)): ?>
        <div class="card-box">
            <div class="alert alert-danger">Database error: <?php echo htmlspecialchars($dbError); ?></div>
            <a href="view_participants_edit_delete.php" class="btn btn-outline-orange">← Back</a>
        </div>
    <?php elseif (isset($success)): ?>
        <div class="card-box">
            <div class="alert alert-success">✅ Scores updated successfully!</div>
            <a href="view_participants_edit_delete.php" class="btn btn-primary">← Back to Participants</a>
        </div>
    <?php elseif (isset($error)): ?>
        <div class="card-box">
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <a href="view_participants_edit_delete.php" class="btn btn-outline-orange">← Back</a>
        </div>
    <?php elseif (isset($participant) && $participant): ?>
        <?php include '../frontend/edit_participant_form.php'; ?>
    <?php else: ?>
        <div class="card-box">
            <div class="alert alert-warning">Participant not found.</div>
            <a href="view_participants_edit_delete.php" class="btn btn-outline-orange">← Back</a>
        </div>
    <?php endif; ?>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
