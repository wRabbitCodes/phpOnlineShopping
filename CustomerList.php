<?php // <--- do NOT put anything before this PHP tag
include_once('./functions.php');
include('./views/partials/head.php');
include('./views/partials/navbar.php');

$heading = "Customers";
$bannerMessage = "We heartily thank all our customers for putting their trust in us.";
// $marqueeDuration = 12.5;

include('./views/partials/banner.php');
$dbo = connectToDatabase();
$statement = $dbo->prepare("SELECT * FROM Customers;");
$statement->execute();
$rows = $statement->fetchAll(PDO::FETCH_ASSOC);

include ("./views/CustomerList.view.php");