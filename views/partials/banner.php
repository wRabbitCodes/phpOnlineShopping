<?php

$message = $_COOKIE['CookieMessage'] ?? ($bannerMessage ?? 'Welcome To Aashish\'s Electronics');
$marqueeDuration = ceil((0.118 * strlen($message)) + 4.63); // Derived with linear regression

deleteCookie('CookieMessage');
?>

<section class="page-banner">

    <!-- LEFT : page title -->
    <div class="page-banner-title">
        <?= makeOutputSafe($heading ?? '') ?>
    </div>

    <!-- RIGHT : notification board -->
    <div class="page-banner-board">
        <?php if (!empty($message)): ?>
            <div class="page-banner-marquee" style="--marquee-duration: <?= $marqueeDuration ?? 8 ?>s">
                <?= makeOutputSafe($message) ?>
            </div>
        <?php endif; ?>
    </div>

</section>