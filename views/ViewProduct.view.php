<main class="ViewProduct-main">

    <section class="ViewProduct-card">

        <div class="ViewProduct-media-group">

            <div class="ViewProduct-main-image">
                <img src="assets/image/ProductPictures/<?= $data['ProductID'] ?>.jpg"
                    alt="<?= makeOutputSafe($data['Description']) ?>">
            </div>

        </div>

        <div class="ViewProduct-info">

            <a class="ViewProduct-brand-link"
                href="<?= $data['Website'] ?>"
                target="_blank">
                <img src="./assets/image/BrandPictures/<?= $data['BrandID'] ?>.jpg"
                    alt="<?= $data['BrandName'] ?>">
                <span><?= makeOutputSafe($data['BrandName']) ?></span>
            </a>
            <div class="ViewProduct-divider"></div>

            <h1 class="ViewProduct-title">
                <?= makeOutputSafe($data['Description']) ?>
            </h1>

            <div class="ViewProduct-divider"></div>


            <div class="ViewProduct-price">
                $<?= number_format(makeOutputSafe($data['Price']), 2) ?>
            </div>

            <div class="ViewProduct-divider"></div>

            <div class="ViewProduct-cart-actions">
                <?= $content ?>
            </div>

        </div>

    </section>

</main>