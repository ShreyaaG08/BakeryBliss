<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $username;
            header("Location: home.php"); // Redirect to home page
            exit();
        } else {
            $error = "Invalid credentials!";
        }
    } else {
        $error = "User not found! <a href='signup.php'>Sign up here</a>"; // Redirect to signup
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>#bg-video {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1; /* Keeps it behind all content */
}

/* Ensuring text remains readable */
.container {
    position: relative;
    z-index: 1;
    color: white; /* Adjust text color for contrast */
    text-align: center;
}</style>
</head>
<body>
     <!-- Background Video -->
     <video autoplay loop muted playsinline id="bg-video">
        <source src="Images/donut_vdo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="container mt-5">
        <h2>Login</h2>
        <?php if (isset($_GET['signup_success'])) { echo "<p class='text-success'>Signup successful! Please login.</p>"; } ?>
        <?php if (isset($error)) { echo "<p class='text-danger'>$error</p>"; } ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required class="form-control"><br>
            <input type="password" name="password" placeholder="Password" required class="form-control"><br>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        <p class="mt-3">Don't have an account? <a href="signup.php">Sign up here</a></p>
    </div>
</body>
</html>
