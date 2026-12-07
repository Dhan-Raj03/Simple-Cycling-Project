<?php
session_start();
include 'dbconnect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uname = isset($_POST['username']) ? trim($_POST['username']) : '';
    $pword = isset($_POST['password']) ? trim($_POST['password']) : '';
    $loginError = '';
    if (empty($uname) || empty($pword)) {
        $loginError = "Please enter both username and password.";
    } else {
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $conn->prepare("SELECT * FROM user WHERE username = :username AND password = :password");
            $stmt->bindParam(':username', $uname); $stmt->bindParam(':password', $pword);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user) { $_SESSION['loggedin'] = true; $_SESSION['username'] = $uname; header("Location: admin_menu.php"); exit(); }
            else { $loginError = "Invalid username or password."; }
        } catch(PDOException $e) { $loginError = "Database error: " . $e->getMessage(); }
    }
} else { header("Location: ../frontend/admin_login.html"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Failed — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
        .login-error-wrapper {
            max-width: 480px;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-lines"></div>

    <nav class="topnav">
        <a href="../frontend/index.html" class="nav-logo">Cit<span>-E</span> Cycling</a>
        <div class="nav-links">
            <a href="../frontend/index.html">← Back to Home</a>
        </div>
    </nav>

    <div class="page-wrapper login-error-wrapper">
        <div class="card-box">
            <div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($loginError); ?></div>
            <a href="../frontend/admin_login.html" class="btn btn-outline-orange btn-full">← Try Again</a>
        </div>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
