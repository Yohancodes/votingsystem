<?php
include "../config/db.php";
$error = "";
$success = "";

if (isset($_POST['register'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = sha1($_POST['password']);

    // Check if email exists
    $check = mysqli_query($conn, "SELECT id FROM voters WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "An account with this email already exists.";
    } else {
        $sql = "INSERT INTO voters (firstname, lastname, email, password) VALUES ('$fname', '$lname', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Voting System</title>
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
        <a href="register.php" class="active">Register</a>
        <a href="../voter/results.php">Results</a>
        <a href="admin_login.php" class="admin-link"><i class="fas fa-shield-halved"></i> Admin</a>
    </nav>
</div>

<div class="form-container">
    <div class="card">
        <div class="card-header" style="text-align:center;">
            <div class="card-icon secondary"><i class="fas fa-user-plus"></i></div>
            <h2>Create Account</h2>
            <p>Register to participate in the election</p>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= $success ?></div>
            <?php endif; ?>

            <form method="POST">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group">
                        <label for="firstname">First Name</label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <input type="text" name="firstname" id="firstname" class="form-input" placeholder="John" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="lastname">Last Name</label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <input type="text" name="lastname" id="lastname" class="form-input" placeholder="Doe" required>
                        </div>
                    </div>
                </div>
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
                        <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required minlength="6">
                    </div>
                </div>
                <button type="submit" name="register" class="btn btn-secondary btn-full">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            <p class="form-link">Already have an account? <a href="login.php">Sign in</a></p>
        </div>
    </div>
</div>

</body>
</html>