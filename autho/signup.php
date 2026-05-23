<?php
include("../config/db.php");

if (isset($_POST['signup'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Email already exists!";
    } else {

        $sql = "INSERT INTO users (name, email, password, role)
                VALUES ('$name', '$email', '$password', '$role')";

        if (mysqli_query($conn, $sql)) {
            $success = "Account created successfully! You can login now.";
        } else {
            $error = "Signup failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>

    <!-- SAME CSS FILE -->
    <link rel="stylesheet" href="../assest/styleee.css">

</head>

<body>

<div class="main-container">

    <!-- LEFT SIDE IMAGE -->

    <div class="image-container">
        <img src="../assest/oo.webp" alt="Signup Image">
    </div>
      
    <!-- RIGHT SIDE FORM -->
    <div class="login-container">

        <div class="login-box">

            <h2>Create Account</h2>

            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

            <form method="POST">

                <input type="text" name="name" placeholder="Full Name" required>

                <input type="email" name="email" placeholder="Email" required>

                <input type="password" name="password" placeholder="Password" required>

                <select name="role" required>
                    <option value="donor">Donor</option>
                    <option value="patient">Patient</option>
                </select>

                <button type="submit" name="signup">Sign Up</button>

            </form>

            <div class="links">
                <a href="login.php">Already have an account?</a>
            </div>

        </div>

    </div>


    

</div>
 

</body>
</html>