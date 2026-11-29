<?php
include "includes/head.php"
?>

<body>

    <?php
    include "includes/header.php";

    // Page title (display only)
    $cat_titles = array(
        'cctv' => array('CCTV cameras', 'HD indoor, outdoor and Wi-Fi cameras with night vision.'),
        'locker' => array('Digital lockers & vaults', 'Keypad safes and heavy-duty vaults for home and office.'),
        'package' => array('Security packages', 'Cameras, safes and installation bundled together.')
    );
    $cur_cat = isset($_GET['cat']) ? $_GET['cat'] : '';
    if (isset($cat_titles[$cur_cat])) {
        $page_title = $cat_titles[$cur_cat][0];
        $page_sub = $cat_titles[$cur_cat][1];
    } elseif (isset($_GET['search_text']) && trim($_GET['search_text']) != '') {
        $page_title = 'Results for "' . htmlspecialchars(trim($_GET['search_text'])) . '"';
        $page_sub = 'Products matching your search.';
    } else {
        $page_title = 'All products';
        $page_sub = 'Browse our security range.';
    }

    $data = search();
    $found = !empty($data) ? sizeof($data) : 0;
    ?>

    <section class="sn-pagehead">
        <div class="container">
            <div class="sn-crumb"><a href="index.php">Home</a> <span class="mx-2">/</span> Shop</div>
            <h1><?php echo $page_title ?></h1>
            <p><?php echo $page_sub ?> <?php if ($found > 0) { ?>&middot; <?php echo $found ?> product<?php echo $found == 1 ? '' : 's' ?><?php } ?></p>
            <div class="sn-pills">
                <a href="search.php?cat=cctv" class="<?php echo $cur_cat == 'cctv' ? 'active' : '' ?>"><i class="fas fa-video me-1"></i> CCTV</a>
                <a href="search.php?cat=locker" class="<?php echo $cur_cat == 'locker' ? 'active' : '' ?>"><i class="fas fa-lock me-1"></i> Lockers &amp; vaults</a>
                <a href="search.php?cat=package" class="<?php echo $cur_cat == 'package' ? 'active' : '' ?>"><i class="fas fa-box-open me-1"></i> Packages</a>
            </div>
        </div>
    </section>

    <section class="sn-section pt-5">
        <div class="container">
            <?php
            if (!empty($data)) {
                $num = sizeof($data);
            ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    <?php
                    for ($i = 0; $i < $num; $i++) {
                        $item = $data[$i];
                        include "includes/product_card.php";
                    }
                    ?>
                </div>
                <?php
                unset($data);
                if ($num < 8) {
                    $data = all_products();
                    $num = sizeof($data);
                ?>
                    <h2 class="sn-h2 mt-5 mb-4 reveal">You might also like</h2>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                        <?php
                        for ($i = 0; $i < $num; $i++) {
                            $item = $data[$i];
                            include "includes/product_card.php";
                            if ($i == 3) {
                                break;
                            }
                        }
                        ?>
                    </div>
                <?php
                }
            } else {
                ?>
                <div class="sn-empty pt-2">
                    <img src="images/no-results.png" alt="No products found">
                    <a href="index.php" class="btn btn-sn-dark">Back to home</a>
                </div>
                <h2 class="sn-h2 mb-4 reveal">You might also like</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    <?php
                    $data = all_products();
                    $num = sizeof($data);
                    for ($i = 0; $i < $num; $i++) {
                        $item = $data[$i];
                        include "includes/product_card.php";
                        if ($i == 3) {
                            break;
                        }
                    }
                    ?>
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
