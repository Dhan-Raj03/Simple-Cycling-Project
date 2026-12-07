<?php
session_start();
include 'dbconnect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results — Cit-E Cycling</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/_shared.css">
    <style>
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
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-lines"></div>

    <nav class="topnav">
        <a href="../frontend/index.html" class="nav-logo">Cit<span>-E</span> Cycling</a>
        <div class="nav-links">
            <a href="search_form.php">← New Search</a>
            <a href="admin_menu.php">Admin</a>
        </div>
    </nav>

    <div class="page-wrapper wide">
        <div class="breadcrumb">
            <a href="admin_menu.php">Admin</a>
            <span class="breadcrumb-sep">/</span>
            <a href="search_form.php">Search</a>
            <span class="breadcrumb-sep">/</span>
            <span class="breadcrumb-current">Results</span>
        </div>

        <?php
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                $search = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
                $searchWild = '%' . $search . '%';
                echo '<div class="page-title">Participant <span>Results</span></div>';
                echo '<p class="page-subtitle">Showing results for: <strong style="color:var(--orange)">' . htmlspecialchars($search) . '</strong></p>';
                $stmt = $conn->prepare("SELECT p.*, c.name AS club_name FROM participant p LEFT JOIN club c ON p.club_id = c.id WHERE p.firstname LIKE :s OR p.surname LIKE :s2");
                $stmt->bindParam(':s', $searchWild); $stmt->bindParam(':s2', $searchWild); $stmt->execute();
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if (count($results) === 0) {
                    echo '<div class="alert alert-warning">No participants found matching "' . htmlspecialchars($search) . '".</div>';
                } else {
                    echo '<div class="table-card"><div class="table-wrap"><table>';
                    echo '<thead><tr><th>#</th><th>Name</th><th>Email</th><th>Power (W)</th><th>Distance (km)</th><th>Club</th></tr></thead><tbody>';
                    foreach ($results as $r) {
                        echo '<tr>';
                        echo '<td class="cell-id">' . $r['id'] . '</td>';
                        echo '<td><strong>' . htmlspecialchars($r['firstname'] . ' ' . $r['surname']) . '</strong></td>';
                        echo '<td class="cell-email">' . htmlspecialchars($r['email']) . '</td>';
                        echo '<td class="cell-metric">' . $r['power_output'] . '</td>';
                        echo '<td class="cell-metric">' . $r['distance'] . '</td>';
                        echo '<td>' . htmlspecialchars($r['club_name'] ?? 'No club') . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div></div>';
                }
            } else {
                $search = isset($_POST['club']) ? trim($_POST['club']) : '';
                $searchWild = '%' . $search . '%';
                echo '<div class="page-title">Club <span>Results</span></div>';
                echo '<p class="page-subtitle">Showing results for: <strong style="color:var(--orange)">' . htmlspecialchars($search) . '</strong></p>';
                $stmt = $conn->prepare("SELECT c.id, c.name, c.location, COUNT(p.id) AS total_members, SUM(p.distance) AS total_distance, AVG(p.distance) AS avg_distance, SUM(p.power_output) AS total_power, AVG(p.power_output) AS avg_power FROM club c LEFT JOIN participant p ON p.club_id = c.id WHERE c.name LIKE :s GROUP BY c.id");
                $stmt->bindParam(':s', $searchWild); $stmt->execute();
                $clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if (count($clubs) === 0) {
                    echo '<div class="alert alert-warning">No clubs found matching "' . htmlspecialchars($search) . '".</div>';
                } else {
                    foreach ($clubs as $club) {
                        echo '<div class="card-box">';
                        echo '<h3>🏆 ' . htmlspecialchars($club['name']) . ' <span style="font-weight:500;color:var(--muted)">— ' . htmlspecialchars($club['location']) . '</span></h3>';
                        echo '<div class="stat-grid">';
                        echo '<div class="stat-box"><div class="stat-box-number">' . $club['total_members'] . '</div><div class="stat-box-label">Members</div></div>';
                        echo '<div class="stat-box"><div class="stat-box-number">' . number_format($club['total_distance'], 1) . '</div><div class="stat-box-label">Total km</div></div>';
                        echo '<div class="stat-box"><div class="stat-box-number">' . number_format($club['avg_distance'], 1) . '</div><div class="stat-box-label">Avg km</div></div>';
                        echo '<div class="stat-box"><div class="stat-box-number">' . number_format($club['avg_power'], 0) . '</div><div class="stat-box-label">Avg Watts</div></div>';
                        echo '</div>';
                        $stmt2 = $conn->prepare("SELECT * FROM participant WHERE club_id = :cid ORDER BY surname ASC");
                        $stmt2->bindParam(':cid', $club['id']); $stmt2->execute();
                        $members = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                        echo '<div class="table-wrap" style="border:1px solid #F3F4F6;border-radius:12px;overflow:hidden"><table><thead><tr><th>Name</th><th>Email</th><th>Power (W)</th><th>Distance (km)</th></tr></thead><tbody>';
                        foreach ($members as $m) {
                            echo '<tr><td><strong>' . htmlspecialchars($m['firstname'] . ' ' . $m['surname']) . '</strong></td><td class="cell-email">' . htmlspecialchars($m['email']) . '</td><td class="cell-metric">' . $m['power_output'] . '</td><td class="cell-metric">' . $m['distance'] . '</td></tr>';
                        }
                        echo '</tbody></table></div></div>';
                    }
                }
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-danger">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>

        <a href="search_form.php" class="btn btn-outline-orange" style="margin-top:0.5rem">← New Search</a>
    </div>

    <footer class="page-footer">© 2026 Cit-E Cycling</footer>
</body>
</html>
