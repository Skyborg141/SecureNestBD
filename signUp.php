<?php
session_start();
include "includes/functions.php";
singUp();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign up | SecureNestBD</title>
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
                <h2>Create your<br><span>SecureNestBD</span> account</h2>
                <ul>
                    <li><i class="fas fa-check-circle"></i>Save your delivery address</li>
                    <li><i class="fas fa-check-circle"></i>Order cameras, safes and packages</li>
                    <li><i class="fas fa-check-circle"></i>Package discounts refunded by the admin</li>
                </ul>
            </div>
            <img class="shot" src="images/pkg-office.png" alt="">
        </aside>

        <main class="sn-auth-form">
            <div class="box">
                <a href="index.php" class="d-inline-block mb-4 text-decoration-none text-secondary"><i class="fas fa-arrow-left me-1"></i> Back to store</a>
                <h1>Sign up</h1>
                <p class="text-secondary mb-4">It only takes a minute.</p>

                <?php
                message();
                ?>
                <form id="signupform" role="form" method="post" action="signUp.php">
                    <div class="sn-field">
                        <input type="text" name="email" placeholder="Email address" autocomplete="email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="sn-field">
                                <input type="text" name="Fname" placeholder="First name" autocomplete="given-name">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="sn-field">
                                <input type="text" name="Lname" placeholder="Last name" autocomplete="family-name">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>
                    <div class="sn-field">
                        <input type="text" name="address" placeholder="Delivery address" autocomplete="street-address">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="sn-field">
                        <input type="password" name="passwd" placeholder="Password" autocomplete="new-password">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="sn-hint"><i class="fas fa-info-circle me-1"></i> Password must be 8-30 characters with at least 1 number and 1 letter.</div>
                    <input id="btn-login" class="btn btn-sn w-100 py-3" type="submit" value="Create account" name="singUp" />
                </form>

                <div class="border-top mt-4 pt-4 small text-secondary">
                    Already have an account? <a href="login.php" class="fw-semibold text-dark">Sign in here</a>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
