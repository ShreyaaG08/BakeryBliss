<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$initial = strtoupper($username[0]); // Get first letter of username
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
    color: black; 
    font-weight: bold;
    /* Adjust text color for contrast */
    text-align: center;
}</style>
</head>
<body>
     <!-- Background Video -->
     <video autoplay loop muted playsinline id="bg-video">
        <source src="Images/donut_vdo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="Images/logo.png" alt="Bakery Bliss Logo" width="40" height="40" class="d-inline-block align-text-top">
                Bakery Bliss
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="product.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="visit_us.php">Visit Us</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">👤 <?php echo $initial; ?> | Hello, <?php echo $username; ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-danger text-white" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Visit Us Section -->
    <div class="container mt-5">
        <h2 class="text-center">Visit Us at Bakery Bliss 🍞🎂</h2>
        <div class="row mt-4">
            <div class="col-md-6">
                <img src="Images/shop.webp" alt="Bakery Bliss Store" class="img-fluid rounded">
            </div>
            <div class="col-md-6">
                <h4>Our Address:</h4>
                <p>📍Sector 26, Pradhikaran chowk, near PCCOE, Pune-411044 </p>
                <h4>Contact Us:</h4>
                <p>📞 Phone: +91 9853889202</p>
                <p>📧 Email: contact@bakerybliss.com</p>
                <h4>Working Hours:</h4>
                <p>🕒 Monday - Sunday: 8 AM - 9 PM</p>
            </div>
        </div>
    </div>
</body>
</html>
