<?php
include "../config/db.php";
$error = "";
$success = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = sha1($_POST['password']);

    $sql = "SELECT * FROM voters WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($row['has_voted'] == 1) {
            $error = "You have already voted in this election.";
        } else {
            $_SESSION['voter_id'] = $row['id'];
            $_SESSION['voter_name'] = $row['firstname'] . ' ' . $row['lastname'];
            header("Location: ../voter/vote.php");
            exit();
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Login - Voting System</title>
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
        <a href="login.php" class="active">Voter Login</a>
        <a href="register.php">Register</a>
        <a href="../voter/results.php">Results</a>
        <a href="admin_login.php" class="admin-link"><i class="fas fa-shield-halved"></i> Admin</a>
    </nav>
</div>

<div class="form-container">
    <div class="card">
        <div class="card-header" style="text-align:center;">
            <div class="card-icon primary"><i class="fas fa-check-to-slot"></i></div>
            <h2>Voter Login</h2>
            <p>Enter your credentials to access the ballot</p>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= $success ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-input" placeholder="you@example.com" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-full">
                    <i class="fas fa-right-to-bracket"></i> Sign In
                </button>
            </form>
            <p class="form-link">Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</div>

</body>
</html>