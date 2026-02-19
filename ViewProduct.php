<?php

include_once('./functions.php');

if (!isset($_GET['ProductID']) || !($productID =  $_GET['ProductID'])) {
  include "./views/partials/head.php";
  include "./views/Error.view.php";
  die();
}

include('./views/partials/head.php');
include('./views/partials/navbar.php');

$heading = 'Product Details';
include('./views/partials/banner.php');
$cartString = isset($_COOKIE['ShoppingCart']) ? $_COOKIE['ShoppingCart'] : '';
$allowAddToCart =  !$cartString || !stringContains($cartString, $productID);

$db = connectToDatabase();
$statement = $db->prepare("SELECT * FROM Products AS P INNER JOIN Brands AS B ON  P.BrandID = B.BrandID WHERE P.ProductID = ? ;");
$statement->bindValue(1, $productID);
$statement->execute();

$data = $statement->fetch(PDO::FETCH_ASSOC);
$content = $allowAddToCart
  ? '
    <form method="POST"
          action="./AddToCart.php?ProductID=' . $productID . '"
          class="ViewProduct-cart-form">

        <div class="ViewProduct-qty-group">
            <label for="quantity" class="ViewProduct-qty-label">Qty</label>
            <input name="Quantity"
                   type="number"
                   id="quantity"
                   value="1"
                   min="1"
                   class="ViewProduct-qty-input">
        </div>

        <button name="BuyButton"
            type="submit"
            class="ViewProduct-add-btn">
          Add to Cart
        </button>


    </form>'
  : '
    <div class="ViewProduct-added">
        <i class="fa fa-check">&nbsp;&nbsp;</i>In your cart
    </div>';


include './views/ViewProduct.view.php';
