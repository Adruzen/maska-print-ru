<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>

<body>

<div>
	<?php
		print_r($_POST);
		echo "PHP working";

		if ($_GET["submit"]) {
			if ($_GET["test_field"]) {
				$emailTo="alex.verstka@ya.ru"
				$subject="Test PHP"
				$body="Hope it works!"
				$headers="From: info@maska-print.ru"

				mail($emailTo, $subject, $body, $headers)

				echo "Email sent (hopefuly)!";
			} else {
				echo "Enter username!";
			}
		}

	?>

	<form method="post">
		<label for="test_field">Name</label>
		<input type="text" name="test_field" />
		<input type="submit" name="submit" value="Send this via e-mail!" />
	</form>

</div>

</body>
</html>