<?php
include_once("./functions.php");

// Delete all relevant cookies
deleteCookie("UserName");
deleteCookie("UserType");
deleteCookie("ShoppingCart");
deleteCookie("CustomerName");

setCookieMessage("You have been signed out. Your cart has been emptied!");

$redirectUrl =  $_GET['redirect'] ?? './index.php';
redirect($redirectUrl);
