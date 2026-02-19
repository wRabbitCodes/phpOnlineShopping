<?php // <--- do NOT put anything before this PHP tag

// this php file will have no HTML

include('./functions.php');
$dbh = connectToDatabase();
if (isset($_POST['Login'])) {
	if (!isset($_POST['UserName'])) {
		setCookieMessage("Please provide your UserName to Login.");
		redirect("./SignUp.php");
	}
	$UserName = trim($_POST['UserName']);
	$statement = $dbh->prepare('SELECT * FROM Customers WHERE UserName = ? COLLATE NOCASE; ');
	$statement->bindValue(1,  $UserName);
	$statement->execute();
	if ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
		setCookie("UserName", $UserName, time() + 60 * 60 * 4); //CookieValid for 4 hours
		setCookie("CustomerName", $row['FirstName'] . " " . $row['LastName'], time() + 60 * 60 * 4);
		setCookieMessage("Welcome back " . $row['FirstName'] . " " . $row['LastName'] . ". You can now place orders.");
		redirect("./SignUp.php");
	} else {
		setCookieMessage("Sorry we couldn't recognize you. Try checking your username again or create a new account.");
		redirect("./SignUp.php");
	}
} elseif (isset($_POST['Signup'])) {

	if (!isset($_POST['UserName']) || empty($_POST['UserName'])) {
		setCookieMessage("Please provide a unique username.");
	} elseif (!isset($_POST['FirstName']) || empty($_POST['FirstName'])) {
		setCookieMessage("Please provide your first name.");
	} elseif (!isset($_POST['LastName']) || empty($_POST['LastName'])) {
		setCookieMessage("Please provide your last name.");
	} elseif (!isset($_POST['Address']) || empty($_POST['Address'])) {
		setCookieMessage("Please provide your current address.");
	} elseif (!isset($_POST['City'])  || empty($_POST['City'])) {
		setCookieMessage("Please provide your current city.");
	} else {

		//TODO trim all 5 inputs, to make sure they have no extra spaces.
		$UserName = trim($_POST['UserName']);
		$FirstName = trim($_POST['FirstName']);
		$LastName = trim($_POST['LastName']);
		$Address = trim($_POST['Address']);
		$City = trim($_POST['City']);


		// lets check to see if the user name is taken, COLLATE NOCASE tells SQLite to do a case insensitive match.
		$statement = $dbh->prepare('SELECT * FROM Customers WHERE UserName = ? COLLATE NOCASE; ');
		$statement->bindValue(1,  $UserName);
		$statement->execute();

		// we found a match, so inform the user that they cant use the user-name.
		if ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
			setCookieMessage("This username: '$UserName' is already taken.");
			redirect("./SignUp.php");
		} else {
			$statement = $dbh->prepare("INSERT INTO Customers ('UserName', 'FirstName', 'LastName', 'Address', 'City') VALUES (?,?,?,?,?); ");
			$statement->bindValue(1, $UserName);
			$statement->bindValue(2, $FirstName);
			$statement->bindValue(3, $LastName);
			$statement->bindValue(4, $Address);
			$statement->bindValue(5, $City);

			if ($statement->execute()) {

				setCookie("UserName", $UserName, time() + 60 * 60 * 4); //CookieValid for 4 hours
				setCookie("CustomerName", $FirstName . " " . $LastName, time() + 60 * 60 * 4);
				setCookieMessage("Welcome $FirstName!, you can now buy some products!");
				redirect("./SignUp.php");
			} else {
				setCookieMessage("Apologies. Couldn't create a user for you at this moment. Please try again later or contact administrator.");
				redirect("./SignUp.php");
			}
		}
	}

	redirect("./Signup.php");
}

include "./views/partials/head.php";
include "./views/Error.view.php";
