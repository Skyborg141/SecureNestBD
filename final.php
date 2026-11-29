<?php
include "includes/head.php";
?>

<body>
    <?php
    include "includes/header.php";
    ?>
    <section class="sn-section">
        <div class="container" style="max-width:720px">
            <div class="sn-status-card reveal">
                <div class="sn-check mb-3"><i class="fas fa-check"></i></div>
                <h1 class="fw-bold" style="letter-spacing:-.02em">We've received your order!</h1>
                <p class="text-secondary mb-2">Thanks for shopping with SecureNestBD!</p>
                <p class="text-secondary">You can check your order details in the orders section.</p>
                <img src="images/final.gif" alt="" style="width:100%; max-width:320px; display:block; margin:1rem auto;">
                <a href="index.php" class="btn btn-sn btn-lg"><i class="fas fa-arrow-left me-2"></i>Go back to the store</a>
            </div>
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
