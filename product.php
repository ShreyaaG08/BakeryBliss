<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$initial = strtoupper($username[0]); // Get first letter of username

// Initialize Cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to Cart Logic (Updating Quantity if Item Exists)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product = $_POST['product'];
    $price = $_POST['price'];
    $quantity = (int)$_POST['quantity'];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product'] === $product) {
            $item['quantity'] += $quantity; // Increase quantity if item exists
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'product' => $product,
            'price' => $price,
            'quantity' => $quantity
        ];
    }

    header("Location: product.php");
    exit();
}

$products = [
    ["Chocolate Cake", 250, "images/chocolate cake.jpg"],
    ["Cheese Croissant", 80, "images/cheese croissant.webp"],
    ["Vanilla Cupcake", 60, "images/vanilla cupcake.webp"],
    ["Strawberry Tart", 120, "images/strawberry tart.jpeg"],
    ["Blueberry Muffin", 90, "images/muffin.jpg"],
    ["Apple Pie", 130, "images/apple pie.webp"],
    ["Macarons", 200, "images/Macarons.jpg"],
    ["Carrot Cake",165,"images/carrot cake.jpg"],
    ["Pineapple pastry",140,"images/pineapple pastry.jpg"],
    ["Red Valvet",200,"images/red velvet.jpg"],
    ["Donut",100,"images/donut.webp"],
    ["Fruit Pastry",80,"images/fruit pastry.jpg"],
    ["Choco lava Cake",99,"images/Choco lava cake.jpg"]

];
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css"> <!-- Link to Custom CSS -->
    <style>
        
/* Product Card Styling */
.product-card {
    border-radius: 10px;
    overflow: hidden;
    transition: 0.3s;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
}

.product-card:hover {
    transform: scale(1.05);
}

/* Product Images */
.product-card img {
    height: 200px;
    object-fit: cover;
}

/* Center Product Name & Price */
.card-body h5, .card-body p {
    color: #333;
    font-weight: bold;
}

/* Add to Cart Button */
.btn-primary {
    background: #ff8c00;
    border: none;
    width: 100%;
    font-weight: bold;
}

.btn-primary:hover {
    background: #cc7000;
}

/* Quantity Input */
input[type="number"] {
    width: 100%;
    text-align: center;
    font-weight: bold;
}
#bg-video {
    position: fixed;
    top: 0;
    left: 0;
    min-width: 100%;
    min-height: 100%;
    object-fit: cover;
    z-index: -1;
}


/* Ensuring text remains readable */
.container {
    position: relative;
    z-index: 1;
    color: white; /* Adjust text color for contrast */
    text-align: center;
}
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    overflow-y: auto;
}
</style>
</head>
<body>
     <!-- Background Video -->
     <video autoplay loop muted playsinline id="bg-video">
        <source src="Images/donut_vdo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
     <!-- Navbar -->
     <nav class="navbar navbar-expand-lg navbar-light">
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
                        <a class="nav-link" href="cart.php">🛒 Cart (<?php echo count($_SESSION['cart']); ?>)</a>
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

    <!-- Product Listing -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Our Delicious Products 🍞🍪🎂</h2>
        
        <div class="row">
            <?php
            foreach ($products as $product) {
                echo '
                <div class="col-md-3 mb-4">
                    <div class="card product-card">
                        <img src="'.$product[2].'" class="card-img-top" alt="'.$product[0].'">
                        <div class="card-body text-center">
                            <h5 class="card-title">'.$product[0].'</h5>
                            <p class="card-text">Price: ₹'.$product[1].'</p>
                            <form method="POST">
                                <input type="hidden" name="product" value="'.$product[0].'">
                                <input type="hidden" name="price" value="'.$product[1].'">
                                <input type="number" name="quantity" class="form-control mb-2" min="1" value="1">
                                <button type="submit" class="btn btn-primary">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div> <!-- End of Row -->
    </div> <!-- End of Container -->

</body>
</html>
