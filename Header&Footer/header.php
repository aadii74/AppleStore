<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>header</title>
	<style type="text/css">
		*{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: "Inter", sans-serif;
        }

/*Navigation bar start*/

header {
  height: 60px;
  padding: 0px;
  position: sticky;
  top: 0;
  z-index: 99;
}
.header-menu{
    display: flex;
    width: 100%;
    height: 62px;
    align-content: center;
    justify-content: space-between;
    background: #F8F8FF;
    z-index: 99;
}
.mainmenu{ 
    display: flex;
    justify-content: space-evenly;
    list-style: none;
    font-weight: bold;
    cursor: pointer;
    
}


.mainmenu li {
    position: relative; 
    list-style: none;
    font-size: 15px;
    margin: 22px 38px 24px 15px;
    cursor: pointer;
}


.mainmenu li:hover::after {
    content: "";
    position: absolute;
    bottom: -5px; /* Adjust the underline position */
    left: 0;
    width: 100%;
    height: 2px;
    background-color: #0B0C0D;
    animation: menu-item-border 0.5s linear;
}


@keyframes menu-item-border {
    0% { width: 0%; }
    100% { width: 100%; }
}
.mainmenu li.active {
    color: black; 
    position: relative;
}

.mainmenu li.active::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: black; /* Active page underline color */
}


.submenu {
    display: none; 
    position: absolute;
    top: 100%; 
    left: -34px;
    background: #F8F8FF;
    list-style: none;
    padding: 10px 0;
    min-width: 150px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 100;
}

.submenu li {
    padding: 5px;
    font-size: 15px;
    white-space: nowrap;
}

.mainmenu li:hover .submenu{
    display: block;
}

nav {
    align-self: center;
}
nav img{
    object-fit: contain;
    width: 147px;
    height: 44px;
  
}

#login-button , #register-button{
    color: black;
    border: none;
    background: transparent;
    font-size: 16px;
    margin: 23px 18px;
    cursor: pointer;
}
#login-button:hover{
    color: #ff5733;
    text-shadow: 0px 18px 5px black;
}
 #register-button:hover{
    color: #ff5733;
    text-shadow: 0px 18px 5px black;
}
#slash{
    font-size:17px;
}



/*Font Awesome*/
nav .fa {
    transition: all 0.3s ease-in-out; /* Smooth transition for effects */
}

/* Cart Icon Styling */
nav .fa-cart-shopping {
    font-size: 24px;
    color: black;
    margin-left: -11px;
    position: relative;
    right: 13px;
    top: 4px;
    margin-left: 20px; /* Space between icons */
}

nav .fa-cart-shopping:hover {
    color: #ff5733; /* Change color on hover */
    transform: scale(1.1); /* Slightly enlarge the icon on hover */
    cursor: pointer; /* Change cursor to pointer */
}

/* Heart Icon Styling */
nav .fa-heart {
    font-size: 24px;
    color: black;
    margin-left: 20px;
}

nav .fa-heart:hover {
    color: #ff5733; /* Change color on hover */
    transform: scale(1.1);
    cursor: pointer;
}

/* Magnifying Glass Icon Styling */
nav .fa-magnifying-glass {
    font-size: 24px;
    color: black;
    margin-left: 20px;
}

.fa-magnifying-glass:hover {
    color: #ff5733;
    transform: scale(1.1);
    cursor: pointer;
}

/* Ensure cart container is positioned correctly */
nav .cart-container {
    position: relative; /* Make this the reference for absolute positioning */
    display: inline-block;
}

/* Style and position the cart badge */
nav .cart-badge {
    position: absolute;
    top: -8px;  /* Moves the badge above the cart */
    right: -10px; /* Moves the badge to the right */
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    border-radius: 100%;
    padding: 3px 3px;
    min-width: 20px;
    text-align: center;
    display: none;
    justify-content: center;
    align-items: center;
    height: 23px;
}
ul a{
    text-decoration: none;
    color: black;
}
li a{
    text-decoration: none;
    color: black;
}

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
/*End of Header*/
	</style>
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>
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
            <a href="contact.php"> <li>Contact Us</li></a>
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
</body>
</html>