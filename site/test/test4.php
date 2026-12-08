<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel='stylesheet' id='dashicons-css'  href='http://maska-print.ru/wp-includes/css/dashicons.min.css?ver=4.4.12' type='text/css' media='all' />
	<link rel='stylesheet' id='admin-bar-css'  href='http://maska-print.ru/wp-includes/css/admin-bar.min.css?ver=4.4.12' type='text/css' media='all' />
	<link rel='stylesheet' id='lawyeria_lite_style-css'  href='http://maska-print.ru/wp-content/themes/lawyeria-lite/style.css?ver=1.0' type='text/css' media='all' />
	<link rel='stylesheet' id='lawyeria_lite_fancybox-css'  href='http://maska-print.ru/wp-content/themes/lawyeria-lite/css/jquery.fancybox.css?ver=1.0' type='text/css' media='all' />
	<link rel='stylesheet' id='lawyeria_lite_font-css'  href='//fonts.googleapis.com/css?family=Lato%3A300%2C400%2C700%2C400italic%2C700italic%7CRoboto+Slab%3A300%2C100%2C400%2C700&#038;subset=latin%2Clatin-ext' type='text/css' media='all' />

</head>

<body>

<section id="content">
<div class="wrapper cf">
<div id="posts">
<div class="post">
<div class="post-excerpt">
	<?php

		if ($_POST["submit"]) {
			if ($_POST["test_field"]) {
				if ($_POST["email-field"]){
					
					$emailTo=$_POST["email-field"];
					$subject="Test PHP email";
					$body=$_POST["test_field"];
					$headers="From: putin@kremlin.gov";

					mail($emailTo, $subject, $body, $headers);

					echo "Email send (hopefuly)";
				} else {
					echo "Enter email adress";
				}
			} else {
				echo "Write something plz!";
			}
		}
	?>

	<form method="post">
		<label for="email-field">Your email</label>
		<input type="text" name="email-field" />
		<label for="test_field">Number to send</label>
		<input type="number" name="test_field" />
		<input type="submit" name="submit" value="Send this via email!" />
	</form>

</div>
</div>
</div>
</div>
</section>

</body>
</html>