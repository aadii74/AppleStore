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
    <title>Contact Us - Apple Store</title>
    <link rel="stylesheet" href="css/home.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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

        /* Contact Page Specific Styles */
        .contact-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .contact-info {
            flex: 1;
            min-width: 300px;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            margin-right: 20px;
        }

        .contact-form {
            flex: 1;
            min-width: 300px;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .contact-info h2, .contact-form h2 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #212627;
        }

        .contact-info p {
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .info-item i {
            font-size: 20px;
            color: #ff5733;
            margin-right: 15px;
            margin-top: 5px;
        }

        .info-content h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #212627;
        }

        .info-content p {
            margin: 0;
            color: #666;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #212627;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #ff5733;
            outline: none;
        }

        .form-group textarea {
            height: 150px;
            resize: vertical;
        }

        .submit-btn {
            background-color: #ff5733;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #e04a2d;
        }

        .map-container {
            width: 100%;
            margin-top: 40px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 400px;
            border: none;
        }

        .success-message {
            display: none;
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .contact-info, .contact-form {
                margin-right: 0;
                margin-bottom: 30px;
            }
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
        <a href="shop.php"><li>Home</li></a>
        <li>Shop
                <ul class="submenu">
                    <a href="mac.php"><li>Macs</li></a>
                    <a href="iphone.php"><li>iPhones</li></a>
                    <a href="ipad.php"><li>iPads</li></a>
                   <a href="watch.php"> <li>Watch</li></a>
                </ul>
            </li>
            <li class="active">Contact Us</li>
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

<div class="contact-container">
    <div class="contact-info">
        <h2>Get In Touch</h2>
        <p>Have questions about our products or services? We're here to help! Reach out to us using the information below or fill out the contact form.</p>
        
        <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <div class="info-content">
                <h3>Our Location</h3>
                <p>Apple Store India, Urdubazar , Markeenganj Ghazipur, 233001</p>
            </div>
        </div>
        
        <div class="info-item">
            <i class="fas fa-phone-alt"></i>
            <div class="info-content">
                <h3>Phone Number</h3>
                <p>+91 8858750666</p>
                <p>1800 123 4567 (Toll Free)</p>
            </div>
        </div>
        
        <div class="info-item">
            <i class="fas fa-envelope"></i>
            <div class="info-content">
                <h3>Email Address</h3>
                <p>aadi@gmail.com</p>
                <p>sales@applestoreindia.com</p>
            </div>
        </div>
        
        <div class="info-item">
            <i class="fas fa-clock"></i>
            <div class="info-content">
                <h3>Working Hours</h3>
                <p>Monday - Friday: 9:00 AM - 8:00 PM</p>
                <p>Saturday - Sunday: 10:00 AM - 6:00 PM</p>
            </div>
        </div>
    </div>
    
    <div class="contact-form">
        <h2>Send Us a Message</h2>
        <form id="contactForm">
            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone">
            </div>
            
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" required>
            </div>
            
            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea id="message" name="message" required></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Send Message</button>
            
            <div id="successMessage" class="success-message">
                Thank you! Your message has been sent successfully. We'll get back to you soon.
            </div>
        </form>
    </div>
    
    <div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3598.43032464228!2d83.59453827416877!3d25.5906131156558!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39920157230ee96f%3A0x5ae46f7cc5a5bd08!2sBaba%20Medical!5e0!3m2!1sen!2sin!4v1746512887689!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>    </div>
</div>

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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const contactForm = document.getElementById('contactForm');
        const successMessage = document.getElementById('successMessage');
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would typically send the form data to a server
            // For this example, we'll just show the success message
            
            // Hide the form
            contactForm.style.display = 'none';
            
            // Show success message
            successMessage.style.display = 'block';
            
            // Reset form after 5 seconds
            setTimeout(function() {
                contactForm.reset();
                contactForm.style.display = 'block';
                successMessage.style.display = 'none';
            }, 5000);
        });
        
        // Highlight active menu item
        const menuItems = document.querySelectorAll('.mainmenu li');
        menuItems.forEach(item => {
            item.addEventListener('click', function() {
                menuItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
</script>
</body>
</html>