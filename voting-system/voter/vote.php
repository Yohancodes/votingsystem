<?php
include "../config/db.php";

if (!isset($_SESSION['voter_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$error = "";
$voter_name = $_SESSION['voter_name'] ?? 'Voter';

if (isset($_POST['vote'])) {
    $voter = $_SESSION['voter_id'];

    // Check if already voted
    $check = mysqli_query($conn, "SELECT has_voted FROM voters WHERE id='$voter'");
    $voter_row = mysqli_fetch_assoc($check);
    if ($voter_row['has_voted'] == 1) {
        $error = "You have already voted.";
    } else {
        // Get all positions
        $positions = mysqli_query($conn, "SELECT * FROM positions");
        $all_valid = true;

        while ($pos = mysqli_fetch_assoc($positions)) {
            $field_name = 'candidate_' . $pos['id'];
            if (isset($_POST[$field_name])) {
                $candidate_id = (int)$_POST[$field_name];
                mysqli_query($conn, "UPDATE candidates SET votes=votes+1 WHERE id='$candidate_id' AND position_id='{$pos['id']}'");
            }
        }

        mysqli_query($conn, "UPDATE voters SET has_voted=1 WHERE id='$voter'");
        header("Location: results.php");
        exit();
    }
}

// Get positions and candidates
$positions_result = mysqli_query($conn, "SELECT * FROM positions ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Your Vote - Voting System</title>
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
        <a href="results.php">Results</a>
        <a href="../logout.php" class="admin-link"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </nav>
</div>

<div class="vote-container">
    <h1><i class="fas fa-check-to-slot"></i> Cast Your Vote</h1>
    <p class="subtitle">Welcome, <strong><?= htmlspecialchars($voter_name) ?></strong>. Select one candidate per position.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php
        while ($pos = mysqli_fetch_assoc($positions_result)) {
            echo '<div class="position-group">';
            echo '<h2><i class="fas fa-award"></i> ' . htmlspecialchars($pos['name']) . '</h2>';

            $candidates = mysqli_query($conn, "SELECT * FROM candidates WHERE position_id='{$pos['id']}' ORDER BY name");
            $field_name = 'candidate_' . $pos['id'];

            while ($cand = mysqli_fetch_assoc($candidates)) {
                $initials = '';
                $parts = explode(' ', $cand['name']);
                foreach ($parts as $p) $initials .= strtoupper($p[0]);

                echo '<label class="candidate-card" onclick="this.querySelector(\'input\').checked=true;highlightCards();">';
                echo '<input type="radio" name="' . $field_name . '" value="' . $cand['id'] . '" required>';

                if ($cand['photo'] && file_exists("../uploads/" . $cand['photo'])) {
                    echo '<img src="../uploads/' . htmlspecialchars($cand['photo']) . '" alt="' . htmlspecialchars($cand['name']) . '">';
                } else {
                    echo '<div class="initials">' . $initials . '</div>';
                }

                echo '<span class="name">' . htmlspecialchars($cand['name']) . '</span>';
                echo '</label>';
            }

            echo '</div>';
        }
        ?>

        <button type="submit" name="vote" class="btn btn-hero btn-full" style="margin-top:16px;">
            <i class="fas fa-paper-plane"></i> Submit My Vote
        </button>
    </form>
</div>

<script>
function highlightCards() {
    document.querySelectorAll('.candidate-card').forEach(card => {
        card.classList.toggle('selected', card.querySelector('input').checked);
    });
}
</script>

</body>
</html>