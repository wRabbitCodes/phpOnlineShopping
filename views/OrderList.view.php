<main class="ScrollableList-main">

    <section class="ScrollableList-table">

        <div class="OrderList-row OrderList-head">
            <div>Order</div>
            <div>Date</div>
            <div>Customer</div>
            <div>Address</div>
            <div>Items</div>
            <div>Total Price</div>
            <div></div>
        </div>

        <div class="ScrollableList-scroll">
            <?php foreach ($rows as $row): ?>
                <article class="OrderList-row">

                    <div class="OrderList-id">
                        #<?= $row['OrderID'] ?>
                    </div>

                    <div class="OrderList-date">
                        <?= date('d M Y, H:i', $row['TimeStamp']) ?>
                    </div>

                    <div class="OrderList-customer">
                        <?= makeOutputSafe($row['FirstName'] . " " . $row['LastName'] . "( #" . $row['CustomerID'] . " )") ?><br>
                        <span class="OrderList-username">@<?= makeOutputSafe($row['UserName']) ?></span>
                    </div>

                    <div class="OrderList-address">
                        <?= makeOutputSafe($row['Address']) ?><br>
                        <span class="OrderList-city"><?= makeOutputSafe($row['City']) ?></span>
                    </div>

                    <div class="OrderList-items">
                        <?= makeOutputSafe($row['TotalItems']) ?>
                    </div>

                    <div class="OrderList-price">
                        $<?= number_format(makeOutputSafe($row['TotalPrice']), 2) ?>
                    </div>

                    <div>
                        <a href="./ViewOrderDetails.php?OrderID=<?= $row['OrderID'] ?>"
                            class="OrderList-view-btn">
                            View <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>


    </section>

</main>