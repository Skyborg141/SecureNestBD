<?php
include "includes/head.php"
?>

<body>
    <?php
    include "includes/header.php";
    ?>

    <section class="sn-pagehead">
        <div class="container">
            <div class="sn-crumb"><a href="index.php">Home</a> <span class="mx-2">/</span> Cart</div>
            <h1>Shopping cart</h1>
            <p>Review your items before checkout. Prices are per day.</p>
        </div>
    </section>

    <section class="sn-section pt-5">
        <div class="container">
            <?php
            if (!empty($_SESSION['cart'])) {
                $data = get_cart();
                delete_from_cart();
                $num = sizeof($data);
            ?>
                <div class="row g-4">
                    <!-- PRODUCTS -->
                    <div class="col-lg-8">
                        <div class="d-flex flex-column gap-3">
                            <?php
                            for ($i = 0; $i < $num; $i++) {
                                if (isset($data[$i])) {
                                    $qty = $_SESSION['cart'][$i]['quantity'];
                            ?>
                                    <div class="sn-cart-item reveal">
                                        <a class="thumb" href="product.php?product_id=<?php echo $data[$i][0]['item_id'] ?>">
                                            <img src="images/<?php echo $data[$i][0]['item_image'] ?>" alt="<?php echo $data[$i][0]['item_title'] ?>">
                                        </a>
                                        <div class="flex-grow-1">
                                            <h3><?php echo $data[$i][0]['item_title'] ?></h3>
                                            <div class="meta mb-2">
                                                <?php echo $data[$i][0]['item_brand'] ?> &middot;
                                                <?php if ($data[$i][0]['item_quantity'] > 0) { ?>
                                                    <span style="color:var(--sn-green); font-weight:600">In stock</span>
                                                <?php } else { ?>
                                                    <span style="color:var(--sn-red); font-weight:600">Out of stock</span>
                                                <?php } ?>
                                            </div>
                                            <div class="meta">৳<?php echo $data[$i][0]['item_price'] ?> &times; <?php echo $qty ?></div>
                                        </div>
                                        <div class="text-end">
                                            <div class="line mb-2">৳<?php echo $data[$i][0]['item_price'] * $qty ?></div>
                                            <a href="cart.php?delete=<?php echo $data[$i][0]['item_id'] ?>" class="btn btn-sn-danger btn-sm"><i class="fas fa-trash-alt me-1"></i> Remove</a>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                        <a href="cart.php?delete_all=1" class="btn btn-sn-danger mt-3"><i class="fas fa-times me-1"></i> Clear the cart</a>
                    </div>
                    <!-- end of PRODUCTS -->

                    <!-- TOTAL -->
                    <div class="col-lg-4">
                        <div class="sn-summary reveal">
                            <h4 class="fw-bold mb-3">Order summary</h4>
                            <?php $total = total_price($data); ?>
                            <div class="row-line"><span><?php echo $num . " "; echo ($num == 1 or $num == 0) ? "item" : "items"; ?></span><span>৳<?php echo $total ?></span></div>
                            <div class="row-line total"><span>Total</span><span>৳<?php echo $total ?></span></div>
                            <p class="small text-secondary mt-2 mb-3">Per-day price. Free delivery on items over ৳200. Package discounts are refunded by the admin.</p>
                            <a href="final.php?order=done" class="btn btn-sn w-100 mb-2"><i class="fas fa-lock me-2"></i>Proceed to checkout</a>
                            <a href="final1.php" class="btn btn-sn-dark w-100"><i class="fas fa-qrcode me-2"></i>Pay via bKash</a>
                        </div>
                    </div>
                    <!-- end of TOTAL -->
                </div>
            <?php
            } else {
            ?>
                <div class="sn-empty">
                    <img src="images/empty-cart.png" alt="Empty cart">
                    <h2>Your cart is empty</h2>
                    <p class="mb-4">Add at least one product to the cart to check out.</p>
                    <a href="index.php" class="btn btn-sn btn-lg">Start shopping <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            <?php
            }
            ?>
        </div>
    </section>

    <!-- FOOTER -->
    <?php
    include "includes/footer.php"
    ?>

</body>

</html>
