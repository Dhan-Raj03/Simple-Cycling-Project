<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Participant — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
        .nav-logout {
            color: #DC2626 !important;
            font-weight: 600;
        }

        .edit-wrapper {
            max-width: 580px;
        }

        .edit-card {
            background: var(--bg-white);
            border: 1px solid rgba(232, 83, 14, 0.10);
            border-radius: 20px;
            box-shadow: 0 14px 36px rgba(232, 83, 14, 0.09), 0 4px 16px rgba(26, 26, 26, 0.04);
            padding: 2.5rem 2.25rem;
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

    <div class="page-wrapper edit-wrapper">
        <div class="breadcrumb">
            <a href="admin_menu.php">Admin</a>
            <span class="breadcrumb-sep">/</span>
            <a href="view_participants_edit_delete.php">Participants</a>
            <span class="breadcrumb-sep">/</span>
            <span class="breadcrumb-current">Edit</span>
        </div>

        <div class="page-title">Edit <span>Scores</span></div>
        <p class="page-subtitle">Update power output and distance for this participant.</p>

        <div class="card-box edit-card">
            <h3>✏️ <?php echo htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']); ?></h3>
            <form action="edit_participant.php" method="POST" id="editForm" novalidate>
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" disabled value="<?php echo htmlspecialchars($participant['firstname']); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Surname</label>
                    <input type="text" class="form-control" disabled value="<?php echo htmlspecialchars($participant['surname']); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Power Output (Watts)</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="power_output" value="<?php echo $participant['power_output']; ?>" required>
                    <div class="invalid-feedback">Please enter a valid power output.</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Distance Travelled (km)</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="distance_travelled" value="<?php echo $participant['distance']; ?>" required>
                    <div class="invalid-feedback">Please enter a valid distance.</div>
                </div>
                <input type="hidden" name="id" value="<?php echo $participant['id']; ?>">
                <div style="display:flex;gap:1rem;margin-top:1.5rem;flex-wrap:wrap">
                    <button type="submit" class="btn btn-primary">Update Scores →</button>
                    <a href="view_participants_edit_delete.php" class="btn btn-outline-orange">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>

    <script>
        document.getElementById('editForm').addEventListener('submit', function(e) {
            if (!this.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
            this.classList.add('was-validated');
        });
    </script>
</body>
</html>
