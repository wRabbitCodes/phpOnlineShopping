<main>

    <section class="Homepage-hero">
        <div class="Homepage-hero-logo">
            <img src="./assets/image/aashishLogo.png" alt="Aashish's Electronics Logo">
        </div>

        <div class="Homepage-hero-content">
            <h1>Your Trusted Digital Companion</h1>
            <p>Premium electronics. Honest prices. Zero nonsense.</p>

            <form class="Homepage-hero-search" method="GET" action="./ProductList.php">
                <input type="text" name="Search" placeholder="Search products..." required>
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>

            <div class="Homepage-hero-actions">
                <a href="./ProductList.php" class="Homepage-btn-primary">Shop Now</a>
                <a href="./ProductList.php?sort=Popular" class="Homepage-btn-secondary">Browse Popular</a>
            </div>
        </div>
    </section>

    <section class="Homepage-hot-deals">
        <div class="Homepage-section-header">
            <h2><span style="color: yellow; font-size: 2em;"><i class="fa fa-fire"></i></span> HOT DEALS</h2>
            <span>Limited Time</span>
        </div>

        <div class="Homepage-hot-deals-scroll">
            <?php foreach ($hotDeals as $product): ?>
                <div class="Homepage-deal-card">
                    <div class="Homepage-deal-image">
                        <img src="./assets/image/ProductPictures/<?= $product['ProductID'] ?>.jpg" alt="Product">
                    </div>

                    <h3><?= makeOutputSafe($product['Description']) ?></h3>

                    <p class="Homepage-price">
                        $<?= number_format(makeOutputSafe($product['Price']), 2) ?>
                    </p>

                    <a href="./ViewProduct.php?ProductID=<?= $product['ProductID'] ?>" class="Homepage-deal-btn">
                        View
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="Homepage-legal-footer">
        <div class="Homepage-legal-container">
            <div class="Homepage-legal-left">
                <p>© <?= date("Y") ?> Aashish's Electronics. All rights reserved.</p>
            </div>
            <div class="Homepage-legal-right">
                <a href="./Error.php">Privacy Policy</a>
                <a href="./Error.php">Terms of Service</a>
                <a href="./Error.php">Returns Policy</a>
            </div>
        </div>
        <div class="Homepage-legal-disclaimer">
            <p>
                Prices and availability are subject to change without notice.
                Product images are for illustrative purposes only.
                Aashish's Electronics is not responsible for typographical errors.
            </p>
        </div>
    </section>

</main>