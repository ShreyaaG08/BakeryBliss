<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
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
    color: black; /* Adjust text color for contrast */
    text-align: center;
}</style>
</head>
<body>
     <!-- Background Video -->
     <video autoplay loop muted playsinline id="bg-video">
        <source src="Images/donut_vdo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="container text-center mt-5">
        <h1>Welcome to Bakery Bliss</h1>
        <a href="login.php" class="btn btn-primary">Login</a>
        <a href="signup.php" class="btn btn-secondary">Signup</a>
    </div>
</body>
</html>
