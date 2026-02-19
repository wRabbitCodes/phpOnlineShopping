<?php // <--- do NOT put anything before this PHP tag
// $cookieMessage = getCookieMessage();
include_once('./functions.php');
include('./views/partials/head.php');
include('./views/partials/navbar.php');
$bannerMessage = "Remember us for premium laptops, smartphones, accessories, and home technology. ";
// $marqueeDuration = 16;
$sort = $_GET['sort'] ?? ''; // get sorting option
// Build ORDER BY dynamically
$heading = "Products";
$orderClause = '';
switch ($sort) {
    case 'Popular':
        $heading = $heading . " (Sorted by Popularity)";
        $orderClause = "ORDER BY COALESCE(SUM(OP.Quantity), 0) DESC";
        break;
    case 'Asc':
        $heading = $heading . " (Sorted by Price: Lowest to Highest)";
        $orderClause = "ORDER BY P.Price ASC";
        break;
    case 'Desc':
        $heading = $heading . " (Sorted by Price: Highest to Lowest)";
        $orderClause = "ORDER BY P.Price DESC";
        break;
    case 'Alph':
        $heading = $heading . " (Sorted by Name in Ascending Order)";
        $orderClause = "ORDER BY P.Description ASC";
        break;
    case 'AlphD':
        $heading = $heading . " (Sorted by Name in Descending Order)";
        $orderClause = "ORDER BY P.Description DESC";
        break;
    case 'BAlph':
        $heading = $heading . " (Sorted by Brand in Ascending Order)";
        $orderClause = "ORDER BY B.BrandName ASC";
        break;
    case 'BAlphD':
        $heading = $heading . " (Sorted by Brand in Descending Order)";
        $orderClause = "ORDER BY B.BrandName DESC";
        break;
    default:
        $orderClause = "";
}


include('./views/partials/banner.php');
$dbh = connectToDatabase();

// TODO prepare and execute your database query here:
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;
$cur_page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
$offset = ($cur_page - 1) * $limit;
$fauxLimit = $limit + 1;
$search = $_GET['Search'] ?? '';

$whereClause = '';
$params = [];

if (!empty($search)) {
    $whereClause = "WHERE P.Description LIKE :search ";
    $params[':search'] = "%$search%";
}


$query = "
SELECT P.*, B.BrandName, COALESCE(SUM(OP.Quantity), 0) AS TotalSold
FROM Products AS P
INNER JOIN Brands AS B ON B.BrandID = P.BrandID
LEFT JOIN OrderProducts AS OP ON P.ProductID = OP.ProductID
$whereClause
GROUP BY P.ProductID
$orderClause
LIMIT :limit OFFSET :offset;
";

$statement = $dbh->prepare($query);

// Bind search if applicable
if (!empty($search)) {
    $statement->bindValue(':search', $params[':search'], PDO::PARAM_STR);
}

// Bind limit and offset
$statement->bindValue(':limit', $fauxLimit, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);

$statement->execute();
$rows = $statement->fetchAll(PDO::FETCH_ASSOC);

$hasNextPage = count($rows) > $limit ? true : false;

// Since we fetch extra.... pop only if there is next page
$hasNextPage ? array_pop($rows) : null;

// Keep all GET params except 'page', then append page number dynamically
$queryParams = $_GET;

include './views/ProductList.view.php';
