<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

require_once 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- Include Bootstrap 5 CSS in your <head> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="dashboard-container container mt-4">
    <div class="card mb-4">
        <div class="card-body">
            <h2 class="card-title">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p class="card-text">Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    </div>

<!-- JavaScript Logic -->
<script>
    let cart = [];

    function addToCart(name, price) {
        cart.push({ name, price });
        renderCart();
    }

    function renderCart() {
        const cartItems = document.getElementById('cart-items');
        const totalEl = document.getElementById('total');
        cartItems.innerHTML = '';
        let total = 0;

        cart.forEach((item, index) => {
            const li = document.createElement('li');
            li.className = "list-group-item d-flex justify-content-between align-items-center";
            li.textContent = `${item.name} - $${item.price}`;
            total += item.price;
            cartItems.appendChild(li);
        });

        totalEl.textContent = total;
    }

    function buyAll() {
        if (cart.length === 0) {
            alert("Cart is empty!");
            return;
        }
        alert("Purchase successful!");
        cart = [];
        renderCart();
    }

    function downloadBill() {
        if (cart.length === 0) {
            alert("Cart is empty!");
            return;
        }

        let billText = "Bill Details\n\n";
        let total = 0;

        cart.forEach((item, i) => {
            billText += `${i + 1}. ${item.name} - $${item.price}\n`;
            total += item.price;
        });

        billText += `\nTotal: $${total}`;

        const blob = new Blob([billText], { type: 'text/plain' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'bill.txt';
        link.click();
    }
</script>


</body>
</html>