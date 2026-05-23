<?php
session_start();
include("../config/db.php");

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: ../admin/admin_dashboard.php");
                exit();
            } elseif ($user['role'] == 'donor') {
                header("Location: ../donor/donor_dashboard.php");
                exit();
            } elseif ($user['role'] == 'patient') {
                header("Location: ../patient/patient_dashboard.php");
                exit();
            }

        } else {
            $error = "Invalid email or password!";
        }

    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TransOrg Login</title>

    <!-- LINK CSS FILE HERE -->
    <link rel="stylesheet" href="../assest/styleee.css">

</head>

<body>

<div class="main-container">

    <!-- LEFT SIDE -->
     <div class="image-container">
        <img src="../assest/oo.webp" alt="Login Image">
    </div>


     <!-- RIGHT SIDE -->
    <div class="login-container">
        <div class="login-box">

            <h2>TransOrg Login</h2>

            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Enter Email" required>
                <input type="password" name="password" placeholder="Enter Password" required>
                <button type="submit" name="login">Login</button>
            </form>

            <div class="links">
                <a href="#">Forgot Password?</a>
                <a href="signup.php">Create Account</a>
            </div>

        </div>
    </div>

    

</div>

</body>
</html>