<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>

<body>

<div>
	<?php

		if ($_POST["submit"]) {
			if ($_POST["test_field"]) {
				echo "You wrote ".$_POST['test_field'];
			} else {
				echo "Write something plz!";
			}
		}

	?>

	<form method="post">
		<label for="test_field">Name</label>
		<input type="text" name="test_field" />
		<input type="submit" name="submit" value="Ok i wrote something!" />
	</form>

</div>

</body>
</html>