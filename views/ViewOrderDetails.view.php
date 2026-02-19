<main class="ViewOrderDetails-main">

    <?php
    $total = 0;
    $totalItems = 0;

    foreach ($rows as $r) {
        $total += $r['Price'] * $r['Quantity'];
        $totalItems += $r['Quantity'];
    }
    ?>

    <section class="ViewOrderDetails-info">

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Order #</div>
            <div class="ViewOrderDetails-info-value primary">
                #<?= $rows[0]['OrderID'] ?>
            </div>
        </div>

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Date</div>
            <div class="ViewOrderDetails-info-value">
                <?= date('d M Y, H:i', $rows[0]['TimeStamp']) ?>
            </div>
        </div>

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Items</div>
            <div class="ViewOrderDetails-info-value">
                <?= $totalItems ?>
            </div>
        </div>

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Total</div>
            <div class="ViewOrderDetails-info-value primary">
                $<?= number_format($total, 2) ?>
            </div>
        </div>

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Customer ID</div>
            <div class="ViewOrderDetails-info-value">
                <?= $rows[0]['CustomerID'] ?>
            </div>
        </div>


        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Username</div>
            <div class="ViewOrderDetails-info-value">
                <?= makeOutputSafe($rows[0]['UserName']) ?>
            </div>
        </div>

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Name</div>
            <div class="ViewOrderDetails-info-value">
                <?= makeOutputSafe($rows[0]['FirstName'] . " " . $rows[0]['LastName']) ?>
            </div>
        </div>

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">Address</div>
            <div class="ViewOrderDetails-info-value">
                <?= makeOutputSafe($rows[0]['Address']) ?>
            </div>
        </div>

        <div class="ViewOrderDetails-info-cell">
            <div class="ViewOrderDetails-info-label">City</div>
            <div class="ViewOrderDetails-info-value">
                <?= makeOutputSafe($rows[0]['City']) ?>
            </div>
        </div>

    </section>

    <section class="ViewOrderDetails-table">

        <div class="ViewOrderDetails-head">
            <div>Item</div>
            <div>Price</div>
            <div>Qty</div>
            <div>Total</div>
        </div>

        <div class="ViewOrderDetails-items-scroll">

            <?php foreach ($rows as $row):
                $subtotal = $row['Price'] * $row['Quantity'];
            ?>

                <article class="ViewOrderDetails-row">

                    <div class="ViewOrderDetails-item-info">
                        <a href="./ViewProduct.php?ProductID=<?= $row['ProductID'] ?>">
                            <img class="ViewOrderDetails-thumb"
                                src="./assets/image/ProductPictures/<?= $row['ProductID'] ?>.jpg">

                        </a>

                        <div>
                            <a class="ViewOrderDetails-product-link" href="./ViewProduct.php?ProductID=<?= $row['ProductID'] ?>">

                                <div><?= makeOutputSafe($row['Description']) ?></div>
                            </a>

                            <div class="ViewOrderDetails-brand">
                                <img src="./assets/image/BrandPictures/<?= $row['BrandID'] ?>.jpg">
                                <a href="<?= $row['Website'] ?>" target="_blank">
                                    <?= makeOutputSafe($row['BrandName']) ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="ViewOrderDetails-col">
                        $<?= number_format(makeOutputSafe($row['Price']), 2) ?>
                    </div>

                    <div class="ViewOrderDetails-col">
                        <?= makeOutputSafe($row['Quantity']) ?>
                    </div>

                    <div class="ViewOrderDetails-col ViewOrderDetails-strong">
                        $<?= number_format($subtotal, 2) ?>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

</main>