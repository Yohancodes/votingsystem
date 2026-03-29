<?php
include "../config/db.php";
$error = "";

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = sha1($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $user;
        header("Location: ../admin/dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Voting System</title>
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
        <a href="login.php">Voter Login</a>
        <a href="register.php">Register</a>
        <a href="../voter/results.php">Results</a>
        <a href="admin_login.php" class="admin-link active"><i class="fas fa-shield-halved"></i> Admin</a>
    </nav>
</div>

<div class="form-container">
    <div class="card">
        <div class="card-header" style="text-align:center;">
            <div class="card-icon accent"><i class="fas fa-shield-halved"></i></div>
            <h2>Admin Login</h2>
            <p>Authorized personnel only</p>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" id="username" class="form-input" placeholder="admin" required>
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
                    <i class="fas fa-right-to-bracket"></i> Access Dashboard
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>