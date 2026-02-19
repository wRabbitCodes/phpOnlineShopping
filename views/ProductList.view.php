<main class="product-page">

    <section class="product-toolbar">
        <form method="GET" class="product-toolbar-form">

            <div class="product-toolbar-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="Search"
                    placeholder="Search products..."
                    value="<?= makeOutputSafe($_GET['Search'] ?? '') ?>">
            </div>

            <div class="product-toolbar-divider"></div>

            <div class="product-toolbar-filter">
                <i class="fa-solid fa-filter"></i>
                <select name="sort">
                    <option value="" <?= (!isset($_GET['sort']) || $_GET['sort'] === '') ? 'selected' : '' ?>>No Sorting</option>
                    <option value="Popular" <?= (($_GET['sort'] ?? '') === 'Popular') ? 'selected' : '' ?>>Popular</option>
                    <option value="Asc" <?= (($_GET['sort'] ?? '') === 'Asc') ? 'selected' : '' ?>>Price ↑ Low → High</option>
                    <option value="Desc" <?= (($_GET['sort'] ?? '') === 'Desc') ? 'selected' : '' ?>>Price ↓ High → Low</option>
                    <option value="Alph" <?= (($_GET['sort'] ?? '') === 'Alph') ? 'selected' : '' ?>>Name A → Z</option>
                    <option value="AlphD" <?= (($_GET['sort'] ?? '') === 'AlphD') ? 'selected' : '' ?>>Name Z → A</option>
                    <option value="BAlph" <?= (($_GET['sort'] ?? '') === 'BAlph') ? 'selected' : '' ?>>Brand A → Z</option>
                    <option value="BAlphD" <?= (($_GET['sort'] ?? '') === 'BAlphD') ? 'selected' : '' ?>>Brand Z → A</option>
                </select>
            </div>

            <button type="submit" class="product-toolbar-apply">
                Apply
            </button>

        </form>
    </section>


    <!-- Product Grid -->
    <div class="product-grid-scroll">
        <?php if (count($rows) == 0): ?>
            <div class="product-empty">
                Nothing to show… looks like you're browsing faster than we restock!
            </div>
        <?php else: ?>
            <section class="product-grid">

                <?php foreach ($rows as $row) : ?>
                    <article class="product-card">
                        <a href="./ViewProduct.php?ProductID=<?= $row['ProductID'] ?>" class="product-card-link">
                            <div class="product-image-wrap">
                                <img src="./assets/image/ProductPictures/<?= $row['ProductID'] ?>.jpg"
                                    alt="<?= makeOutputSafe($row['Description'] ?? '') ?>">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><?= makeOutputSafe($row['Description'] ?? '') ?></h3>

                                <div class="product-brand">
                                    <?= makeOutputSafe($row['BrandName'] ?? '') ?>
                                </div>

                                <div class="product-price">$<?= number_format($row['Price'], 2) ?></div>
                            </div>

                        </a>
                    </article>
                <?php endforeach; ?>
            </section>

        <?php endif; ?>

    </div>

    <!-- Pagination -->
    <nav class="product-pagination">
        <div class="product-pagination-inner">

            <?php
            // Preserve GET params for pagination links
            $queryParams = $_GET;
            ?>

            <!-- Previous button -->
            <?php if ($cur_page > 1 && count($rows) != 0): ?>
                <?php $queryParams['page'] = $cur_page - 1; ?>
                <a class="product-page-btn" href="?<?= http_build_query($queryParams) ?>">« Previous</a>
            <?php else: ?>
                <span class="product-page-btn disabled">« Previous</span>
            <?php endif; ?>

            <!-- Page number -->
            <span class="product-page-number">Page <?= $cur_page ?></span>

            <!-- Next button -->
            <?php if ($hasNextPage): ?>
                <?php $queryParams['page'] = $cur_page + 1; ?>
                <a class="product-page-btn" href="?<?= http_build_query($queryParams) ?>">Next »</a>
            <?php else: ?>
                <span class="product-page-btn disabled">Next »</span>
            <?php endif; ?>

        </div>
    </nav>

</main>