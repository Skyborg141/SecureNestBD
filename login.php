<?php
session_start();
include "includes/functions.php";
login();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | SecureNestBD</title>
    <link rel="icon" href="images/favicon.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/theme.css">
</head>

<body>
    <div class="sn-auth">
        <aside class="sn-auth-side">
            <a href="index.php"><img src="images/securenestbd-logo.png" alt="SecureNestBD" style="height:40px"></a>
            <div>
                <h2>Welcome back to<br><span>SecureNestBD</span></h2>
                <ul>
                    <li><i class="fas fa-check-circle"></i>CCTV cameras, lockers &amp; packages</li>
                    <li><i class="fas fa-check-circle"></i>Free delivery on orders over ৳200</li>
                    <li><i class="fas fa-check-circle"></i>Pay with bKash, Nagad or Rocket</li>
                </ul>
            </div>
            <img class="shot" src="images/pkg-premium-home.png" alt="">
        </aside>

        <main class="sn-auth-form">
            <div class="box">
                <a href="index.php" class="d-inline-block mb-4 text-decoration-none text-secondary"><i class="fas fa-arrow-left me-1"></i> Back to store</a>
                <h1>Sign in</h1>
                <p class="text-secondary mb-4">Log in to add products to your cart and check out.</p>

                <?php
                message();
                ?>
                <form id="loginform" role="form" method="post" action="login.php">
                    <div class="sn-field">
                        <input id="login-username" type="text" name="userEmail" value="" placeholder="Email address" autocomplete="email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="sn-field">
                        <input id="login-password" type="password" name="password" placeholder="Password" autocomplete="current-password">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input id="btn-login" class="btn btn-sn w-100 py-3 mt-2" type="submit" value="Log in" name="login" />
                </form>

                <div class="border-top mt-4 pt-4 small text-secondary">
                    Don't have an account? <a href="signUp.php" class="fw-semibold text-dark">Sign up here</a>
                    <br><br>
                    <a href="admin/login.php" class="text-secondary"><i class="fas fa-user-shield me-1"></i> Sign in for admin</a>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
