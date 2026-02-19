<?php // <--- do NOT put anything before this PHP tag

include_once("./functions.php");

include('./views/partials/head.php');
include("./views/partials/navbar.php");

$heading = "Aashish's Electronics";
include('./views/partials/banner.php');

$dbo = connectToDatabase();
$query = "
SELECT P.*, B.BrandName
FROM Products AS P
INNER JOIN Brands AS B ON B.BrandID = P.BrandID
ORDER BY RANDOM()
LIMIT 6
";

$statement = $dbo->prepare($query);
$statement->execute();
$hotDeals = $statement->fetchAll(PDO::FETCH_ASSOC);

include('./views/Homepage.view.php');