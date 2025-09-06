<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="css/login.css">   <script src="JS/login&reg.js"></script>

</head>
<body >
    <div class="login-banner"style="background-image: url(Images/login2.png);">

        <div class="login-container">
            <h2>Login to Your Account</h2>
            <form action="process_login.php" method="POST">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email address" required />
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required />
                </div>
                <input type="submit" class="sbtn" value="Login" name="login" id="login">
                <p>Don't have an account? <a href="registration.html">Create one</a></p>
            </form>
          </div>

    </div>
    
</body>
</html>