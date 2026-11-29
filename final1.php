<?php
include "includes/head.php";
?>

<body>
    <?php
    include "includes/header.php";
    ?>
    <section class="sn-pagehead">
        <div class="container">
            <div class="sn-crumb"><a href="index.php">Home</a> <span class="mx-2">/</span> <a href="cart.php">Cart</a> <span class="mx-2">/</span> Payment</div>
            <h1>Scan the QR code below</h1>
            <p>Pay with bKash, Nagad or Rocket, then place your order.</p>
        </div>
    </section>
    <section class="sn-section pt-5">
        <div class="container text-center">
            <img class="reveal" src="images/payment-demo.png" alt="Demo payment QR code" style="display:block; max-width:100%; width:26rem; margin:0 auto 1.5rem;">
            <a href="final.php?order=done" class="btn btn-sn btn-lg"><i class="fas fa-check me-2"></i>Proceed to checkout</a>
            <a href="cart.php" class="btn btn-sn-ghost btn-lg ms-2">Back to cart</a>
        </div>
    </section>
    <?php
    add_order();
    ?>
    <!-- FOOTER -->
    <?php
    include "includes/footer.php"
    ?>

</body>

</html>
