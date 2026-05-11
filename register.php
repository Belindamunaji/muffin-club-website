<?php
require_once 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $delivery_location = $_POST['delivery_location'];
    $house_number = $_POST['house_number'];
    $payment_method = $_POST['payment_method'];

    $sql = "INSERT INTO customers (name, email, phone, delivery_location, house_number, payment_method) 
            VALUES ('$name', '$email', '$phone', '$delivery_location', '$house_number', '$payment_method')";

    if (mysqli_query($conn, $sql)) {
        $success = "Registration successful! Welcome to The Muffin Club!";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - The Muffin Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav>
        <div class="logo">
            <img src="assets/images/logo.png" alt="The Muffin Club Logo">
        </div>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="products.html">Products</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="contact.html">Contact Us</a></li>
            <li><a href="register.php">Register</a></li>
        </ul>
    </nav>

    <section class="page-header">
        <h1>Create Account</h1>
        <p>Join The Muffin Club family today!</p>
    </section>

    <section class="register-page">
        <?php if (isset($success)) : ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)) : ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form class="register-form" method="POST" action="register.php">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="e.g. +254 700 000 000" required>
            </div>
            <div class="form-group">
                <label>Delivery Location</label>
                <input type="text" name="delivery_location" placeholder="e.g. Westlands, Nairobi" required>
            </div>
            <div class="form-group">
                <label>House Number</label>
                <input type="text" name="house_number" placeholder="e.g. Apt 4B" required>
            </div>
            <div class="form-group">
                <label>Preferred Payment Method</label>
                <select name="payment_method" required>
                    <option value="">-- Select Payment Method --</option>
                    <option value="mpesa">M-Pesa</option>
                    <option value="cash">Cash on Delivery</option>
                    <option value="card">Credit/Debit Card</option>
                    <option value="bank">Bank Transfer</option>
                </select>
            </div>
            <button type="submit" class="btn">Create Account</button>
        </form>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <h3>The Muffin Club</h3>
                <p>Crafted with love, baked with passion</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="products.html">Products</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>Contact Us</h4>
                <p>📍 Nairobi, Kenya</p>
                <p>📞 +254 791344333</p>
                <p>✉️ hello@themuffinclub.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 The Muffin Club. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>