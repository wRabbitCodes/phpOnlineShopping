<?php // <--- do NOT put anything before this PHP tag

include_once('./functions.php');

// did they click the empty cart button?
if (isset($_POST['EmptyCart'])) {
	deleteCookie('ShoppingCart');
	setCookieMessage("Your Cart Has been emptied");
	redirect("./ViewCart.php");
} elseif (isset($_GET['ProductID'])) {
	$id = $_GET['ProductID'];
	$cookieString = $_COOKIE['ShoppingCart'];
	deleteCookie('ShoppingCart');
	$cookieString = implode(',', array_filter(
		explode(',', $cookieString),
		fn($p) => !str_starts_with($p, "$id=")
	));

	setcookie("ShoppingCart", $cookieString);
	redirect("./ViewCart.php");
} else {
	include "./views/partials/head.php";
	include "./views/Error.view.php";
}
