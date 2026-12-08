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

				$emailTo="alex.verstka@ya.ru";
				$subject="test PHP email";
				$body=$_POST["test_field"];
				$headers="From: putin@kremlin.gov";

				mail($emailTo, $subject, $body, $headers);

				echo "Email send (hopefuly)";
			} else {
				echo "Write something plz!";
			}
		}

	?>

	<form method="post">
		<label for="test_field">Name</label>
		<input type="text" name="test_field" />
		<input type="submit" name="submit" value="Send this via email!" />
	</form>

</div>

</body>
</html>