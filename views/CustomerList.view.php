<main class="ScrollableList-main">

    <section class="ScrollableList-table">

        <div class="CustomerList-row ScrollableList-head">
            <div>ID</div>
            <div>Username</div>
            <div>Name</div>
            <div>Address</div>
            <div>City</div>
        </div>


        <div class="ScrollableList-scroll">

            <?php foreach ($rows as $row): ?>
                <article class="CustomerList-row">

                    <div class="CustomerList-id">
                        #<?= $row['CustomerID'] ?>
                    </div>

                    <div class="CustomerList-username">
                        @<?= makeOutputSafe($row['UserName']) ?>
                    </div>

                    <div class="CustomerList-name">
                        <?= makeOutputSafe($row['FirstName'] . " " . $row['LastName']) ?>
                    </div>

                    <div class="CustomerList-address">
                        <?= makeOutputSafe($row['Address']) ?>
                    </div>

                    <div class="CustomerList-city">
                        <?= makeOutputSafe($row['City']) ?>
                    </div>

                </article>
            <?php endforeach; ?>

        </div>

    </section>

</main>