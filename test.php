<!doctype html> 
<html>
<body>
    <?php
    $x['duck'] = 'cuck';
    var_dump($x);?>
	<form method= "GET" action = "procesMultipleCheckbox.php">
		<h2>Choose a fruit</h2>
		<label for="b1"> Apple</label>
		<input type = "checkbox" name ="Fruit[]" id = "b1" value="apple"/> <br>
		<label for="b2"> Orange</label>
		<input type = "checkbox" name ="Fruit[]" id = "b2" value="Orange"/> <br>
		<label for="b3"> Lemon</label>
		<input type = "checkbox" name ="Fruit[]" id = "b3" value="Lemon"/> <br>
	        <input type = "submit"/>
	</form>
</body>
</html>