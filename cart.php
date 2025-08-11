
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$initial = strtoupper($username[0]);

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<h2 class='text-center mt-5'>Your cart is empty! <a href='product.php'>Shop Now</a></h2>";
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    // Database connection
    $conn = new mysqli("localhost", "root", "", "bakery_bliss");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get form values
    $address = $conn->real_escape_string($_POST['address']);
    $phone_number = $conn->real_escape_string($_POST['phone']);

    // Calculate total products
    $total_products = array_sum(array_column($_SESSION['cart'], 'quantity'));

    // Insert order details into the database
    $sql = "INSERT INTO orders (username, address, phone_number, total_products, total_amount)
            VALUES ('$username', '$address', '$phone_number', '$total_products', '$total')";

    if ($conn->query($sql) === TRUE) {
        $orderConfirmed = true;
        $_SESSION['cart'] = []; // Clear cart after order confirmation
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
    header("Location: order_success.php");
    exit();
}
// Handle "Add More" & "Remove One"
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     foreach ($_SESSION['cart'] as &$item) {
//         if ($item['product'] === $_POST['product']) {
//             if (isset($_POST['add_more'])) {
//                 $item['quantity'] += 1;
//             } elseif (isset($_POST['remove_one'])) {
//                 $item['quantity'] -= 1;
//                 if ($item['quantity'] <= 0) {
//                     $_SESSION['cart'] = array_filter($_SESSION['cart'], fn($i) => $i['product'] !== $item['product']);
//                 }
//             }
//             break;
//         }
//     }
//     header("Location: product.php");
//     exit();
// }

// Calculate total price
$total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $_SESSION['cart']));

// Order confirmation logic
$orderConfirmed = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    $orderConfirmed = true;
    $_SESSION['cart'] = []; // Clear cart after order confirmation
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Bakery Bliss</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        #bg-video {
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
}
        body {
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            z-index: 1000;
        }
        .popup button {
            margin-top: 10px;
        }
    </style>
</head>
<body>
     <!-- Background Video -->
     <video autoplay loop muted playsinline id="bg-video">
        <source src="Images/donut_vdo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="container mt-5">
        <h2>Your Cart 🛒</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Total (₹)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td><?= $item['product'] ?></td>
                        <td><?= $item['price'] ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= $item['price'] * $item['quantity'] ?></td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="product" value="<?= $item['product'] ?>">
                                <button type="submit" name="add_more" class="btn btn-success btn-sm">+ Add More</button>
                            </form>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="product" value="<?= $item['product'] ?>">
                                <button type="submit" name="remove_one" class="btn btn-warning btn-sm">- Remove One</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h4 class="text-end">Total Bill: ₹<?= $total ?></h4>

        <form method="POST" id="orderForm">
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea class="form-control" name="address" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" class="form-control" name="phone" required>
            </div>
            <button type="submit" name="confirm_order" class="btn btn-success w-100" id="confirmOrderBtn">Confirm Order</button>
        </form>
    </div>

    <!-- Popup for Order Confirmation -->
    <div id="orderPopup" class="popup">
        <h4>🎉 Your Order is Confirmed! 🎉</h4>
        <p>Thank you for shopping with us!</p>
        <button class="btn btn-primary" onclick="redirectToHome()">OK</button>
    </div>

    <script>
        document.getElementById('orderForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form from submitting normally
            document.getElementById('orderPopup').style.display = 'block';
        });

        function redirectToHome() {
            window.location.href = 'home.php';
        }
    </script>

</body>
</html>
