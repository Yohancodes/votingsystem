<?php
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

// Stats
$total_voters = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM voters"))['cnt'];
$votes_cast = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM voters WHERE has_voted=1"))['cnt'];
$total_positions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM positions"))['cnt'];
$total_candidates = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM candidates"))['cnt'];

// Candidates list
$candidates = mysqli_query($conn, "
    SELECT candidates.*, positions.name AS position_name 
    FROM candidates 
    JOIN positions ON candidates.position_id = positions.id 
    ORDER BY positions.id, candidates.name
");

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM candidates WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Voting System</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <a href="../index.php" class="logo">
        <div class="icon"><i class="fas fa-check-to-slot"></i></div>
        Voting<span>System</span>
    </a>
    <nav>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="../voter/results.php">Results</a>
        <a href="../logout.php" class="admin-link"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </nav>
</div>

<div class="dashboard">
    <div class="dashboard-header">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Manage elections, candidates, and monitor voting</p>
        </div>
        <div class="actions">
            <a href="../voter/results.php" class="btn btn-outline"><i class="fas fa-chart-bar"></i> View Results</a>
            <a href="../logout.php" class="btn btn-destructive"><i class="fas fa-right-from-bracket"></i> Logout</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-label">Total Voters</div>
                <div class="stat-value"><?= number_format($total_voters) ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon secondary"><i class="fas fa-check-to-slot"></i></div>
            <div>
                <div class="stat-label">Votes Cast</div>
                <div class="stat-value"><?= number_format($votes_cast) ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon accent"><i class="fas fa-award"></i></div>
            <div>
                <div class="stat-label">Positions</div>
                <div class="stat-value"><?= $total_positions ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon destructive"><i class="fas fa-user-plus"></i></div>
            <div>
                <div class="stat-label">Candidates</div>
                <div class="stat-value"><?= $total_candidates ?></div>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Add Candidate Form -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-plus" style="color:var(--secondary);margin-right:8px;"></i>Add Candidate</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="add_candidate.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Candidate Name</label>
                        <input type="text" name="name" class="form-input no-icon" placeholder="Enter candidate name" required>
                    </div>
                    <div class="form-group">
                        <label>Position</label>
                        <select name="position" class="form-input no-icon" required>
                            <option value="">Select position</option>
                            <?php
                            $pos = mysqli_query($conn, "SELECT * FROM positions ORDER BY id");
                            while ($p = mysqli_fetch_assoc($pos)) {
                                echo '<option value="' . $p['id'] . '">' . htmlspecialchars($p['name']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Candidate Photo</label>
                        <div class="file-upload" onclick="document.getElementById('photo').click();">
                            <div class="upload-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                            <p id="file-name">Click to upload photo</p>
                            <input type="file" name="photo" id="photo" accept="image/*" onchange="document.getElementById('file-name').textContent=this.files[0]?.name||'Click to upload photo'">
                        </div>
                    </div>
                    <button type="submit" name="add" class="btn btn-primary btn-full">
                        <i class="fas fa-user-plus"></i> Add Candidate
                    </button>
                </form>
            </div>
        </div>

        <!-- Candidates List -->
        <div class="card">
            <div class="card-header">
                <h2>Candidates</h2>
            </div>
            <div class="card-body">
                <?php while ($c = mysqli_fetch_assoc($candidates)):
                    $initials = '';
                    $parts = explode(' ', $c['name']);
                    foreach ($parts as $p) $initials .= strtoupper($p[0]);
                ?>
                <div class="candidate-list-item">
                    <div class="left">
                        <?php if ($c['photo'] && file_exists("../uploads/" . $c['photo'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($c['photo']) ?>" alt="">
                        <?php else: ?>
                            <div class="initials"><?= $initials ?></div>
                        <?php endif; ?>
                        <div>
                            <div class="cand-name"><?= htmlspecialchars($c['name']) ?></div>
                            <div class="cand-meta"><?= htmlspecialchars($c['position_name']) ?> &bull; <?= $c['votes'] ?> votes</div>
                        </div>
                    </div>
                    <a href="dashboard.php?delete=<?= $c['id'] ?>" class="btn-icon" onclick="return confirm('Remove this candidate?');" title="Delete">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
