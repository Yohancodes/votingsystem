<?php
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $position = (int)$_POST['position'];
    $photo = "";

    if (isset($_FILES['photo']) && $_FILES['photo']['size'] > 0) {
        $photo = time() . '_' . basename($_FILES['photo']['name']);
        $target = "../uploads/" . $photo;
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    }

    $sql = "INSERT INTO candidates (name, photo, position_id) VALUES ('$name', '$photo', '$position')";
    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
    exit();
}

header("Location: dashboard.php");
exit();
?>