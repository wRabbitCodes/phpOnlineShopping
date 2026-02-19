<?php
$currentPage = basename($_SERVER['REQUEST_URI']);
$isLoggedIn = isset($_COOKIE['CustomerName']);
$customerName = $isLoggedIn ? makeOutputSafe($_COOKIE['CustomerName']) : '';
?>

<nav class="navbar">
    <a href="./index.php" ?>
        <img src="./assets/image/aashishLogo.png" alt="Aashish's Electronics" class="navbar-logo">
    </a>

    <a href="./ProductList.php" class="<?= ($currentPage == 'ProductList.php') ? 'active' : '' ?>">All Products</a>
    <a href="./ViewCart.php" class="<?= ($currentPage == 'ViewCart.php') ? 'active' : '' ?>">Your Items</a>
    <a href="./CustomerList.php" class="<?= ($currentPage == 'CustomerList.php') ? 'active' : '' ?>">Customers</a>
    <a href="./OrderList.php" class="<?= ($currentPage == 'OrderList.php') ? 'active' : '' ?>">OrderList</a>

    <?php if ($isLoggedIn): ?>
        <?php
        $initial = strtoupper(substr($customerName, 0, 1));
        ?>
        <div class="navbar-right">
            <div class="navbar-user">
                <div class="navbar-avatar"><?= $initial ?></div>
                <span class="navbar-username"><?= $customerName ?></span>
            </div>

            <a href="./SignOut.php?redirect=<?= "./" . $currentPage ?>"
                class="<?= ($currentPage == 'SignOut.php') ? 'active' : '' ?>">
                Sign Out
            </a>
        </div>
    <?php else: ?>
        <a href="./SignUp.php"
            class="<?= ($currentPage == 'SignUp.php') ? 'active' : '' ?>"
            style="margin-left:auto;">
            Sign Up
        </a>
    <?php endif; ?>


</nav>