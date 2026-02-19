<main class="ViewCart-main">
    <div class="ViewCart-table ViewCart-head">
        <div>Item</div>
        <div>Price</div>
        <div>Quantity</div>
        <div>Total</div>
        <div>
            <form action="./EmptyCart.php" method="POST">
                <button name="EmptyCart" class="ViewCart-remove"><i class="fa fa-trash"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="ViewCart-items-scroll">

        <?php foreach ($rows as $row): ?>

            <article class="ViewCart-table ViewCart-row">

                <div class="ViewCart-item-info">
                    <a href="./ViewProduct.php?ProductID=<?= $row['ProductID'] ?>"><img class="ViewCart-thumb"
                            src="./assets/image/ProductPictures/<?= $row['ProductID'] ?>.jpg"></a>

                    <div>
                        <a class="ViewCart-product-link" href="./ViewProduct.php?ProductID=<?= $row['ProductID'] ?>">
                            <h3><?= makeOutputSafe($row['Description']) ?></h3>
                        </a>

                        <div class="ViewCart-brand">
                            <img src="./assets/image/BrandPictures/<?= $row['BrandID'] ?>.jpg">
                            <a href="<?= $row['Website'] ?>" target="_blank">
                                <?= $row['BrandName'] ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="ViewCart-col">
                    $<?= number_format(makeOutputSafe($row['Price']), 2) ?>
                </div>

                <div class="ViewCart-col">
                    <?= makeOutputSafe($row['Quantity']) ?>
                </div>

                <div class="ViewCart-col ViewCart-strong">
                    $<?= number_format(makeOutputSafe($row['SubTotal']), 2) ?>
                </div>

                <form action="./EmptyCart.php" method="GET">
                    <input type="hidden" name="ProductID" value="<?= $row['ProductID'] ?>">
                    <button class="ViewCart-remove"><i class="fa fa-cut"></i></button>
                </form>

            </article>

        <?php endforeach; ?>

    </div>

    <section class="ViewCart-summary">

        <div class="ViewCart-summary-row">
            <span>Subtotal</span>
            <span>$<?= number_format($totalPrice, 2) ?></span>
        </div>

        <div class="ViewCart-summary-row">
            <span>Tax</span>
            <span>$0.00</span>
        </div>

        <div class="ViewCart-summary-row ViewCart-grand">
            <span>Grand Total</span>
            <span>$<?= number_format($totalPrice, 2) ?></span>
        </div>

        <form action="./ProcessOrder.php" method="POST">
            <input type="hidden" name="UserName" value="<?= isset($_COOKIE['UserName']) ? $_COOKIE['UserName'] : NULL ?>">
            <button class="ViewCart-checkout">
                Check out
            </button>
        </form>

    </section>

</main>