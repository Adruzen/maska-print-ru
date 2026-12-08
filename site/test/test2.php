<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>

<body>

<div>
	<?php

		$emailTo="alex.verstka@ya.ru";
		$subject="test PHP email";
		$body="Test!";
		$headers="From: info@maska-print.ru";

		mail($emailTo, $subject, $body, $headers);

	?>

	<form method="post">
		<label for="test_field">Name</label>
		<input type="text" name="test_field" />
		<input type="submit" name="submit" value="Ok i wrote something!" />
	</form>

</div>

</body>
</html>