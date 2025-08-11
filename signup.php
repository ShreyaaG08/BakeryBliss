<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if ($conn->query($sql) === TRUE) {
        header("Location: login.php");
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
        <h2>Signup</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required class="form-control"><br>
            <input type="password" name="password" placeholder="Password" required class="form-control"><br>
            <button type="submit" class="btn btn-primary">Signup</button>
        </form>
    </div>
</body>
</html>
