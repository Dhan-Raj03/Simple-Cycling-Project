<?php
include 'dbconnect.php';
$firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
$surname   = isset($_POST['surname'])   ? trim($_POST['surname'])   : '';
$email     = isset($_POST['email'])     ? trim($_POST['email'])     : '';
$terms     = isset($_POST['terms'])     ? 1 : 0;
$errors = [];
if (empty($firstname)) $errors[] = "First name is required.";
if (empty($surname))   $errors[] = "Surname is required.";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
if (!$terms)           $errors[] = "You must accept the terms and conditions.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
        .status-wrapper {
            max-width: 580px;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-lines"></div>

    <nav class="topnav">
        <a href="../frontend/index.html" class="nav-logo">Cit<span>-E</span> Cycling</a>
        <div class="nav-links">
            <a href="../frontend/index.html">← Home</a>
        </div>
    </nav>

    <div class="page-wrapper status-wrapper">
        <?php if (!empty($errors)): ?>
            <div class="card-box">
                <div class="alert alert-danger"><strong>Please fix the following:</strong><br>
                    <?php foreach ($errors as $e) echo '• ' . htmlspecialchars($e) . '<br>'; ?>
                </div>
                <a href="../frontend/register_form.html" class="btn btn-outline-orange">← Go Back</a>
            </div>
        <?php else: ?>
            <?php try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $stmt = $conn->prepare("INSERT INTO interest (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)");
                $stmt->bindParam(':firstname', $firstname); $stmt->bindParam(':surname', $surname);
                $stmt->bindParam(':email', $email); $stmt->bindParam(':terms', $terms);
                $stmt->execute();
            ?>
                <div class="card-box" style="text-align:center">
                    <div class="alert alert-success" style="text-align:left">✅ Your registration has been received!</div>
                    <div class="page-title" style="color:#059669">Registered!</div>
                    <p class="page-subtitle" style="margin-bottom:1.75rem">
                        Thanks <strong style="color:var(--charcoal)"><?php echo htmlspecialchars($firstname . ' ' . $surname); ?></strong>! We'll be in touch at <strong style="color:var(--orange)"><?php echo htmlspecialchars($email); ?></strong>.
                    </p>
                    <a href="../frontend/index.html" class="btn btn-primary">← Back to Home</a>
                </div>
            <?php } catch(PDOException $e) {
                echo '<div class="card-box"><div class="alert alert-danger">Database error: ' . htmlspecialchars($e->getMessage()) . '</div><a href="../frontend/register_form.html" class="btn btn-outline-orange">← Go Back</a></div>';
            } ?>
        <?php endif; ?>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
