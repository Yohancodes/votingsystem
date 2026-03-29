<?php
include "../config/db.php";

$positions = mysqli_query($conn, "SELECT * FROM positions ORDER BY id");
$total_voters = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM voters"))['cnt'];
$voted = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM voters WHERE has_voted=1"))['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results - Voting System</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="navbar">
    <a href="../index.php" class="logo">
        <div class="icon"><i class="fas fa-check-to-slot"></i></div>
        Voting<span>System</span>
    </a>
    <nav>
        <a href="../auth/login.php">Voter Login</a>
        <a href="../auth/register.php">Register</a>
        <a href="results.php" class="active">Results</a>
        <a href="../auth/admin_login.php" class="admin-link"><i class="fas fa-shield-halved"></i> Admin</a>
    </nav>
</div>

<div class="results-container">
    <h1><i class="fas fa-chart-bar"></i> Election Results</h1>
    <p class="subtitle">
        <strong><?= $voted ?></strong> out of <strong><?= $total_voters ?></strong> registered voters have cast their ballot
        <?php if ($total_voters > 0): ?>
            (<?= round(($voted / $total_voters) * 100) ?>% turnout)
        <?php endif; ?>
    </p>

    <?php
    while ($pos = mysqli_fetch_assoc($positions)) {
        $candidates = mysqli_query($conn, "SELECT * FROM candidates WHERE position_id='{$pos['id']}' ORDER BY votes DESC");
        $total_votes = 0;
        $cands = [];
        while ($c = mysqli_fetch_assoc($candidates)) {
            $cands[] = $c;
            $total_votes += $c['votes'];
        }

        if (empty($cands)) continue;

        $max_votes = $cands[0]['votes'];

        echo '<div class="result-position">';
        echo '<h2>' . htmlspecialchars($pos['name']) . '</h2>';

        foreach ($cands as $i => $c) {
            $pct = $total_votes > 0 ? round(($c['votes'] / $total_votes) * 100) : 0;
            $is_winner = ($c['votes'] == $max_votes && $c['votes'] > 0);

            $initials = '';
            $parts = explode(' ', $c['name']);
            foreach ($parts as $p) $initials .= strtoupper($p[0]);

            echo '<div class="result-bar">';

            if ($c['photo'] && file_exists("../uploads/" . $c['photo'])) {
                echo '<img src="../uploads/' . htmlspecialchars($c['photo']) . '" alt="">';
            } else {
                echo '<div class="initials">' . $initials . '</div>';
            }

            echo '<div class="info">';
            echo '<div class="name">' . htmlspecialchars($c['name']);
            if ($is_winner) echo ' <span class="winner-badge"><i class="fas fa-crown"></i> Leading</span>';
            echo '</div>';
            echo '<div class="progress-track"><div class="progress-fill' . ($is_winner ? ' winner' : '') . '" style="width:' . $pct . '%"></div></div>';
            echo '</div>';

            echo '<div>';
            echo '<div class="votes">' . $c['votes'] . ' votes</div>';
            echo '<div class="percentage">' . $pct . '%</div>';
            echo '</div>';

            echo '</div>';
        }

        // Chart
        $chart_id = 'chart_' . $pos['id'];
        $labels = array_map(fn($c) => $c['name'], $cands);
        $data = array_map(fn($c) => $c['votes'], $cands);

        echo '<canvas id="' . $chart_id . '" height="200" style="margin-top:16px;"></canvas>';
        echo '<script>
            new Chart(document.getElementById("' . $chart_id . '"), {
                type: "bar",
                data: {
                    labels: ' . json_encode($labels) . ',
                    datasets: [{
                        label: "Votes",
                        data: ' . json_encode($data) . ',
                        backgroundColor: ["#0fa968","#0d3b66","#f5a623","#e63946","#14507a","#c47f00"],
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        </script>';

        echo '</div>';
    }
    ?>
</div>

<div class="footer">
    &copy; <?= date('Y') ?> Voting System. All rights reserved.
</div>

</body>
</html>