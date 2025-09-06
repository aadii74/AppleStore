<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Apple Store</title>
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/checkout.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="JS/home.js"></script>
</head>
<body>
<div class="top">
    <div class="top-row"><h3 style="color: white;">FREE SHIPPING FOR ALL ORDERS ALL OVER INDIA</h3></div>
    <div class="top-row"> 
    <ul class="social-icon-list">
        <li><a href=""><img src="Images/icons/Facebook.png" alt=""></a></li>
        <li> <a href=""><img src="Images/icons/Instagram.png" alt=""></a></li>
        <li><a href=""><img src="Images/icons/Twitter.png" alt=""></a></li>
    </ul></div>
</div>

<!-- <header>
    <div class="header-menu">
     <nav>
        <ul class="mainmenu">
            <a href="index.php"><li>Home</li></a>
            <li>Shop
            <ul class="submenu">
                    <a href="mac.php"><li>Macs</li></a>
                    <a href="iphone.php"><li>iPhones</li></a>
                    <a href="ipad.php"><li>iPads</li></a>
                   <a href="watch.php"> <li>Watch</li></a>
                </ul>
            </li>
            <li>Contact Us</li>
        </ul>            
    </nav>
    <nav>
        <img src="Images/Logo/login-logo.png" alt="" >
    </nav>
    <nav style="padding: 0px 10px 0px 7px;" class="d-flex align-items-center justify-content-between">
        <div class="cart-container">
            <i class="fa-solid fa-cart-shopping"></i>
            <span class="cart-badge"></span>
        </div>
        <i class="fa-solid fa-magnifying-glass"></i>
        <i class="fa-regular fa-heart"></i>
    
        <?php if (isset($_SESSION['user_name'])): ?>
            <span class="me-2"><strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
            <a href="dashboard.php"><button class="btn btn-primary btn-sm me-2">Dashboard</button></a>
            <a href="logout.php"><button class="btn btn-danger btn-sm">Logout</button></a>
        <?php else: ?>
            <a href="login.html"><button id="login-button" class="btn btn-outline-primary btn-sm me-1">Login</button></a> 
            <span id="slash">/</span>
            <a href="registration.html"><button id="register-button" class="btn btn-outline-secondary btn-sm ms-1">Register</button></a>
        <?php endif; ?>
    </nav>
</div>
</header> -->
<?php include("Header&Footer\header.php");?>
<main class="checkout-container">

    <div class="checkout-content">
        <div class="checkout-form">
            <h2>Shipping Information</h2>
            <form id="shippingForm" action="process_registration.php">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="full_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="mobile_number" required>
                </div>
                <div class="form-group">
                    <label for="address">Street Address</label>
                    <input type="text" id="address" name="shipping_address" required>
                </div>
                
                   
                <div class="form-row">
                    <div class="form-group">
                        <label for="zip">ZIP Code</label>
                        <input type="text" id="zip" name="pincode" required>
                    </div>
                   
                </div>
                <div class="form-group">
                    <input type="checkbox" id="saveAddress" name="saveAddress">
                    <label for="saveAddress">Cash On Delivery</label>
                </div>
                <button type="submit" class="checkout-btn" >Final Submit</button>
            </form>
        </div>

        <div class="order-summary">
            <h2>Order Summary</h2>
            <div class="summary-items" id="summaryItems">
                <!-- Cart items will be dynamically inserted here -->
            </div>
            <div class="summary-totals">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">₹0.00</span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span>FREE</span>
                </div>
                <div class="summary-row">
                    <span>Tax</span>
                    <span id="tax">₹0.00</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="total">₹0.00</span>
                </div>
            </div>
            <div class="secure-checkout">
                <i class="fas fa-lock"></i>
                <span>Secure Checkout</span>
            </div>
        </div>
    </div>
</main>

<?php  include("Header&Footer/footer.php");?> 

<script src="JS/checkout.js"></script>
</body>
</html>