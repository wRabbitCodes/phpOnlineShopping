<?php
include_once("./functions.php");

include("./views/partials/navbar.php");
include('./views/partials/head.php');

$heading = "Register or Log In";
$bannerMessage = "If you haven't already, join our list of elite customers who have been consistently getting the best deals in town!";
// $marqueeDuration = 16;
include('./views/partials/banner.php');



?>
<main class="auth-page">

	<div class="auth-container">

		<section class="auth-section">
			<h2 class="auth-title">Login</h2>

			<form method="POST" action="./AddNewCustomer.php" class="auth-form">
				<div class="auth-field">
					<label for="login-username">Username</label>
					<input type="text"
						id="login-username"
						name="UserName"
						required>
				</div>

				<button type="submit"
					name="Login"
					class="auth-btn">
					Login
				</button>
			</form>
		</section>

		<div class="auth-divider">
			<span>OR</span>
		</div>

		<section class="auth-section">
			<h2 class="auth-title">Create a new account</h2>

			<form method="POST" action="./AddNewCustomer.php" class="auth-form">

				<div class="auth-field">
					<label for="signup-username">Username</label>
					<input type="text"
						id="signup-username"
						name="UserName"
						required>
				</div>

				<div class="auth-field">
					<label for="signup-first">First Name</label>
					<input type="text"
						id="signup-first"
						name="FirstName"
						required>
				</div>

				<div class="auth-field">
					<label for="signup-last">Last Name</label>
					<input type="text"
						id="signup-last"
						name="LastName"
						required>
				</div>

				<div class="auth-field">
					<label for="signup-address">Address</label>
					<input type="text"
						id="signup-address"
						name="Address"
						required>
				</div>

				<div class="auth-field">
					<label for="signup-city">City</label>
					<input type="text"
						id="signup-city"
						name="City"
						required>
				</div>

				<button type="submit"
					name="Signup"
					class="auth-btn">
					Signup
				</button>

			</form>
		</section>

	</div>

</main>