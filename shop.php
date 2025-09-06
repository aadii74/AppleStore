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
    <title>Home</title>
    <link rel="stylesheet" href="css/home.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="JS/home.js"></script>
    <style>
        /* Add this CSS for the dropdown */
        .user-dropdown {
            position: relative;
            display: inline-block;
        }
        
        .user-dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 5px;
        }
        
        .user-dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        
        .user-dropdown-content a:hover {
            background-color: #f1f1f1;
            border-radius: 5px;
        }
        
        .user-dropdown:hover .user-dropdown-content {
            display: block;
        }
        
        .username-display {
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 4px;
        }
        
        .username-display:hover {
            background-color: #f1f1f1;
        }
    </style>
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


<header>
    <div class="header-menu">
     <nav>
        <ul class="mainmenu">
        <a href="shop.php"><li class="active">Home</li></a>
        <li>Shop
                <ul class="submenu">
                    <a href="mac.php"><li>Macs</li></a>
                    <a href="iphone.php"><li>iPhones</li></a>
                    <a href="ipad.php"><li>iPads</li></a>
                   <a href="watch.php"> <li>Watch</li></a>
                </ul>
            </li>
           <a href="contact.php"> <li>Contact Us</li></a>
        </ul>        
    </nav>
    <nav>
        <img src="Images/Logo/login-logo.png" alt="" >
    </nav>
    <!-- <nav style="padding: 0px 10px 0px 7px;">
        <div class="cart-container" >
            <i class="fa-solid fa-cart-shopping"></i>
            <span class="cart-badge"></span> 
        </div>
        <i class="fa-solid fa-magnifying-glass"></i>
        <i class="fa-regular fa-heart"></i>

        <a href="login.html"><button id="login-button">Login</button></a> <span id="slash">/</span>
        <a href="registration.html"> <button id="register-button">Register</button></a>
    </nav> -->

    <!-- <nav style="padding: 0px 10px 0px 7px;" class="d-flex align-items-center justify-content-between">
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
</nav> -->

<nav style="padding: 0px 10px 0px 7px;" class="d-flex align-items-center justify-content-between">
    <div class="cart-container">
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="cart-badge"></span>
    </div>
    <i class="fa-solid fa-magnifying-glass"></i>
    <i class="fa-regular fa-heart"></i>

    <?php if (isset($_SESSION['user_name'])): ?>
        <div class="user-dropdown">
            <div class="username-display">
                <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> <i class="fas fa-caret-down"></i>
            </div>
            <div class="user-dropdown-content">
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    <?php else: ?>
        <a href="login.html"><button id="login-button" class="btn btn-outline-primary btn-sm me-1">Login</button></a> 
        <span id="slash">/</span>
        <a href="registration.html"><button id="register-button" class="btn btn-outline-secondary btn-sm ms-1">Register</button></a>
    <?php endif; ?>
</nav>

</div>
</header>


<div class="down-header">
    <div class="i1-container"><img src="Images/banner-f1.png" alt=""></div>
    <div class="i2-container"><img src="Images/allA.webp" width="500px" height="300px" style="object-fit: contain; position: relative; z-index: 4; filter: drop-shadow(10px 10px 2px  black);">
        <div class="image-buttons">
            <div class="i-button">  <a href="all.php"><button>Shop Now</button></a></div>
        </div>
        <div class="text-home">
            <h6>Built For Apple Inteligence <br><br></h6>
            <p>Apple is the only company that can take hardware, software, and services and integrate those into an experience that's an 'aha' for the customer. You can take that and apply to markets that we're not in today.</p>
        </div>
      </div>  </div>


<br><br><br>
<div class="products">
    <div class="subproduct">
        <h2>Featured Mobile Products</h2> <br>
        <div class="slider-container">
            <div class="slider-content">
                <!-- Product 1 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/iPhone 16 Pro Max 1 TB.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 16 Pro Max</p>
                    <p class="priceOfProduct">₹99,999</p>
                </div>
                <!-- Product 2 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/iPhone 16 Pro 128 GB.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 16 Pro</p>
                    <p class="priceOfProduct">₹99,999</p>
                </div>
                <!-- Product 3 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/iPhone 16 128 Plus GB.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 16 Plus</p>
                    <p class="priceOfProduct">₹82,900</p>
                </div>
                 <!-- Product 1 -->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/iPhone 16e 128 GB.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 16e</p>
                    <p class="priceOfProduct">₹56,790</p>
                </div>
                <!-- Product 4-->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/iPhone 16 128 GB.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 16</p>
                    <p class="priceOfProduct">₹69,999</p>
                </div>
                <!-- Product 5 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 15 Pro Max (512 GB) - Natural Titanium.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 15 Pro Max</p>
                    <p class="priceOfProduct">₹1,19,900</p>
                </div>
                <!-- Product 6 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 15 Pro (1 TB) - Natural Titanium.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 15 Pro</p>
                    <p class="priceOfProduct">₹1,03,999</p>
                </div>
                 <!-- Product 7-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 15 Plus (256 GB).png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 15 Plus</p>
                    <p class="priceOfProduct">₹62,999</p>
                </div>
                 <!-- Product 8-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 15 (128 GB) - Black.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 15</p>
                    <p class="priceOfProduct">₹54,999</p>
                </div>
                 <!-- Product 9-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 14 Pro Max (128 GB) - Deep Purple.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 14 Pro Max</p>
                    <p class="priceOfProduct">₹1,27,999</p>
                </div>
                 <!-- Product 10-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 14 Pro (128 GB) - Deep Purple.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 14 Pro</p>
                    <p class="priceOfProduct">₹1,14,900</p>
                </div>
                 <!-- Product 11-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 14 Plus (128 GB) - Blue.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 14 Plus</p>
                    <p class="priceOfProduct">₹56,999</p>
                </div>
                 <!-- Product 12-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 14 (256 GB) - Midnight.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 14</p>
                    <p class="priceOfProduct">₹54,900</p>
                </div>
                 <!-- Product 13-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 13 Pro Max (128GB) - Sierra Blue.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 13 Pro Max</p>
                    <p class="priceOfProduct">₹1,17,899</p>
                </div>
                 <!-- Product 14-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 13 Pro (128GB) - Sierra Blue.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 13 Pro</p>
                    <p class="priceOfProduct">₹54,999</p>
                </div>
                 <!-- Product 15-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 13 Mini (256 GB) - Green.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 13 Mini</p>
                    <p class="priceOfProduct">₹61,999</p>
                </div>
                 <!-- Product 16-->
                 <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/iphone transparent/Apple iPhone 13 (128GB) - Starlight.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">iPhone 13</p>
                    <p class="priceOfProduct">₹40,999</p>
                </div>

            </div>
        </div>

        <!-- Navigation Buttons -->
        <button class="prev-btn">❮</button>
        <button class="next-btn">❯</button>
    </div>
</div>
<br><br><br>

<div class="product2">
    <div class="subproduct2">
        <img src="Images/shapes/cp.png" alt="">
        <div class="subproduct2-container">
            <img src="Images\Products\iphone 8.png" alt="">
        </div>
        <h3>Latest Collecton</h3>
        <h1>Phones</h1>
        <p>The iPhone is a smartphone that combines a phone, camera, music player, and computer into one device. It has a touchscreen and runs on Apple's iOS operating system.</p>
        <a href="iphone.php">Shop now <i class="fa-solid fa-circle-right"></i></a>
    </div>
    <div class="subproduct2"><img src="Images/shapes/cp.png" alt="">
        <div class="subproduct2-container">
            <img src="Images/Products/mac-banner.png" alt="">
        </div>
        <h3>Latest Collection</h3>
        <h1>Laptops</h1>
        <p>A MacBook is a laptop computer made by Apple. It's known for its sleek design, high-quality display, and powerful hardware.</p>
        <a href="mac.php">Shop now <i class="fa-solid fa-circle-right"></i></a>
    </div>
</div>
<br><br>

<div class="abc">
    <img src="Images/backgrounds/features-bg.png" style="box-shadow: 10px 10px 3px black;" alt="">
    <div class="abd">
    <div class="bcd"><img src="Images/delivery icon/Deal.png" alt="">
                    <h3>Deal</h3></div>
                    <div class="bcd"><img src="Images/delivery icon/Delivery.png" alt="">
                        <h3>Delivery</h3></div>
                        <div class="bcd"><img src="Images/delivery icon/Return.png" alt="">
                            <h3>Return</h3></div>
    </div>

</div>

<br><br>
<div class="products">
    <div class="subproduct">
        <h2>Featured Laptop Products</h2> <br>
        <div class="slider-container">
            <div class="slider-content">
                <!-- Product 1 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/mac/Apple_2023_MacBook_Air_Laptop_with_M2_chip-removebg-preview.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">MacBook Air 15-inch (M4)</p>
                    <p class="priceOfProduct">₹1,19,399</p>
                </div>
                <!-- Product 2 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/mac/Apple_MacBook_Pro_2021_with_Apple_M1_Pro_chip__14-inch__16GB_RAM__512GB_SSD__-_Space_Gray__Renewed_-removebg-preview.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">MacBook Air M1</p>
                    <p class="priceOfProduct">₹59,990</p>
                </div>
                <!-- Product 3 -->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/mac/macbook pro all versions.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">MacBook Pro 16-inch M4 Max</p>
                    <p class="priceOfProduct">₹3,34,399</p>
                </div>
                <!-- Product 4-->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/mac/macbook pro all versions.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">MacBook Pro 14-inch M4 Pro</p>
                    <p class="priceOfProduct">₹1,91,990</p>
                </div>
                <!-- Product 5-->
                <div class="slider-item">
                    <img src="Images/shapes/pc.png" class="product-background">
                    <img src="Images/Products/mac/macbook pro all versions.png" class="product-img" alt="">
                    <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                    <p class="sliderp">MacBook Pro 14-inch M4 max</p>
                    <p class="priceOfProduct">₹3,09,990</p>
                </div>
                     <!-- Product 6-->
                     <div class="slider-item">
                        <img src="Images/shapes/pc.png" class="product-background">
                        <img src="Images/Products/mac/macbook pro all versions.png" class="product-img" alt="">
                        <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                        <p class="sliderp">MacBook Pro 16-inch M4 Pro</p>
                        <p class="priceOfProduct">₹2,39,990</p>
                    </div>
                     <!-- Product 4-->
                     <div class="slider-item">
                        <img src="Images/shapes/pc.png" class="product-background">
                        <img src="Images/Products/mac/macbook pro all versions.png" class="product-img" alt="">
                        <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                        <p class="sliderp">MacBook Pro 14-inch M4 </p>
                        <p class="priceOfProduct">₹1,62,990</p>
                    </div>
                     <!-- Product 4-->
                     <div class="slider-item">
                        <img src="Images/shapes/pc.png" class="product-background">
                        <img src="Images/Products/mac/macbook air all versions.png" class="product-img" alt="">
                        <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                        <p class="sliderp">MacBook Air 15-inch M3</p>
                        <p class="priceOfProduct">₹1,39,990</p>
                    </div>
                        <!-- Product 4-->
                        <div class="slider-item">
                            <img src="Images/shapes/pc.png" class="product-background">
                            <img src="Images/Products/mac/macbook air all versions.png" class="product-img" alt="">
                            <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                            <p class="sliderp">MacBook Air 13-inch M3</p>
                            <p class="priceOfProduct">₹89,999</p>
                        </div>
                            <!-- Product 4-->
                     <div class="slider-item">
                        <img src="Images/shapes/pc.png" class="product-background">
                        <img src="Images/Products/mac/Apple_2023_MacBook_Pro_Laptop_with_Apple_M2_Pro_chip_with_10_core_CPU_and_16_core_GPU-removebg-preview.png" class="product-img" alt="">
                        <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                        <p class="sliderp">MacBook Pro 16-inch</p>
                        <p class="priceOfProduct">₹2,19,900</p>
                    </div>
                           <!-- Product 4-->
                           <div class="slider-item">
                            <img src="Images/shapes/pc.png" class="product-background">
                            <img src="Images/Products/mac/Apple_2023_MacBook_Pro_Laptop_with_Apple_M2_Pro_chip_with_10_core_CPU_and_16_core_GPU-removebg-preview.png" class="product-img" alt="">
                            <i class="fa-solid fa-cart-shopping cart-icon1"></i>
                            <p class="sliderp">MacBook Pro 14-inch</p>
                            <p class="priceOfProduct">₹1,87,990</p>
                        </div>
               
            </div>
        </div>

        <!-- Navigation Buttons -->
        <button class="prev-btn">❮</button>
        <button class="next-btn">❯</button>
    </div>
</div>
<br><br>
<div class="cde">
    <div class="def">
    <img src="Images/backgrounds/ip16pro.png" alt="">
    <div class="efg"> <a href="iphone.php"><button>Show more</button></a><button>Buy Now</button></div></div>
    <br><br>
    <div class="def">
    <img src="Images/backgrounds/mac1.jpg" alt="">
    <div class="efg"> <a href="mac.php"><button>Show more</button></a><button>Buy Now</button></div></div>
    <br><br>
    <div class="def">
    <img src="Images/backgrounds/ip16.png" alt="">
   <div class="efg"> <a href="iphone.php"><button>Show more</button></a><button>Buy Now</button></div></div>
</div>
<br><br><br>

<footer class="footer">
        <div class="footcontaine">
            <div class="footrow">
                <div class="footer-col">
                    <h4>company</h4>
                    <ul>
                        <li><a href="#">about us</a></li>
                        <li><a href="#">our services</a></li>
                        <li><a href="#">privacy policy</a></li>
                        <li><a href="#">affiliate program</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>get help</h4>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">shipping</a></li>
                        <li><a href="#">returns</a></li>
                        <li><a href="#">order status</a></li>
                        <li><a href="#">payment options</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>online shop</h4>
                    <ul>
                        <li><a href="iphone.php">iPhones</a></li>
                        <li><a href="mac.php">Macs</a></li>
                        <li><a href="ipad.php">iPad</a></li>
                        <li><a href="watch.php">Apple Watch</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>follow us</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>