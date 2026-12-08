<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <title>Расчет стоимости издания</title>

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


<h2>РАСЧЕТ СТОИМОСТИ ИЗДАНИЯ КНИГИ</h2>
<fieldset>
	<legend>Какого размера будет ваша книга?</legend>
	<p>Выберите из популярных форматов</p>
	<select name="calc_book_format" id="calc_book_format">
		<option value="A6">100 х 140 мм. (А6)</option>
		<option value="A5">120 х 165 мм. (А5)</option>
		<option value="A5">130 х 165 мм. (А5)</option>
		<option value="A5">130 х 200 мм. (А5)</option>
		<option selected value="A5">140 х 200 мм. (А5)</option>
		<option value="A5">145 х 200 мм. (А5)</option>
		<option value="A5">145 х 215 мм. (А5)</option>
		<option value="A4">170 х 240 мм. (А4)</option>
		<option value="A4">170 х 260 мм. (А4)</option>
		<option value="A4">205 х 260 мм. (А4)</option>
		<option value="A4">205 х 290 мм. (А4)</option>
		<option value="A4">220 х 290 мм. (А4)</option>	
	</select>

	<p>или введите размеры вручную:</p>

	<input type="number" name="calc_book_width" id="calc_book_width" placeholder="Ширина">
	<label for="calc_book_width">Ширина</label>
	<input type="number" name="calc_book_height" id="calc_book_height" placeholder="Высота">
	<label for="calc_book_height">Высота</label>

</fieldset>

<fieldset>
	<label for="calc_num_of_copies">Введите тираж</label>
	<input type="number" id="calc_num_of_copies" name="calc_num_of_copies" placeholder="Тираж">
</fieldset>

<fieldset>
	<legend>Готов ли макет книги?</legend>
	<p class="calc_help">(подробнее о требованиях к макетам)</p>
	<label for="calc_maket_ready_Y">Да</label>
	<input type="radio" name="calc_maket_ready" value="true" id="calc_maket_ready_Y" checked="checked">
	<label for="calc_maket_ready_N">Нет</label>
	<input type="radio" name="calc_maket_ready" value="false" id="calc_maket_ready_N">
</fieldset>

<fieldset>
	<p>Нам нужно определить количество страниц в вашей книге. Если основную часть издания составляет сплошной текст, мы можем приблизительно подсчитать объем исходя из количества знаков в книге. </p>
	<p class="calc_help">(как узнать количество знаков в программе Word)</p>
	<p>Если же в вашей книге значительный объем будут занимать иллюстрации, или у вас сборник стихов, количество знаков мало скажет об объеме. В этом случае количество страниц придется определить «на глазок»</p>
	<div class="calc_div_center">
		<div class="calc_div_fl_left">
			<input type="number" id="calc_num_of_glyphs" name="calc_num_of_glyphs" placeholder="Тираж">
			<label for="calc_num_of_glyphs">кол-во знаков</label>
		</div>
		<div class="calc_div_fl_left">
			<p>или</p>
		</div>
		<div class="calc_div_fl_left">
			<input type="number" id="calc_num_of_pages" name="calc_num_of_pages" placeholder="Тираж">
			<label for="calc_num_of_pages">кол-во страниц</label>
		</div>
	</div>
</fieldset>


<fieldset>
	<p>Нужна ли верстка блока</p>
	<p class="calc_help">(подробнее о верстке и категориях сложности)</p>
	<label for="calc_need_verstka_Y">Да</label>
	<input type="radio" name="calc_need_verstka" value="true" id="calc_need_verstka_Y" checked="checked">
	<label for="calc_need_verstka_N">Нет</label>
	<input type="radio" name="calc_need_verstka" value="false" id="calc_need_verstka_N">

	<p>Выберите категорию сложности верстки</p>
	<label for="calc_verstka_complexity_1">Простая</label>
	<input type="radio" name="calc_verstka_complexity" value="1" id="calc_verstka_complexity_1" checked="checked">
	<label for="calc_verstka_complexity_2">Средняя</label>
	<input type="radio" name="calc_verstka_complexity" value="2" id="calc_verstka_complexity_2">
	<label for="calc_verstka_complexity_3">Сложная</label>
	<input type="radio" name="calc_verstka_complexity" value="3" id="calc_verstka_complexity_3">	
</fieldset>

<h2>Обложка книги</h2>

<fieldset>
	<p>Выберите тип обложки:</p>

	<label for="calc_cover_skoba">Скоба</label>
	<input type="radio" name="calc_cover_type" value="skoba" id="calc_cover_skoba" checked="checked">
	<label for="calc_cover_kbs">КБС</label>
	<input type="radio" name="calc_cover_type" value="kbs" id="calc_cover_kbs">
	<label for="calc_cover_kshs">КШС</label>
	<input type="radio" name="calc_cover_type" value="kshs" id="calc_cover_kshs">	
	<label for="calc_cover_7bc">7БЦ</label>
	<input type="radio" name="calc_cover_type" value="7bc" id="calc_cover_7bc">
</fieldset>

<fieldset>
	<p>Нужен ли вам дизайн обложки?</p>

	<label for="calc_need_cover_design_Y">Да</label>
	<input type="radio" name="calc_need_cover_design" value="true" id="calc_need_cover_design_Y" checked="checked">
	<label for="calc_need_cover_design_N">Нет</label>
	<input type="radio" name="calc_need_cover_design" value="false" id="calc_need_cover_design_N">
</fieldset>

<fieldset>
	<p>Нужна ли дополнительная обработка?</p>

	<label for="calc_dop_emboss">Тиснение</label>
	<input type="checkbox" name="calc_dop_emboss" id="calc_dop_emboss" value="true">
	<label for="calc_dop_UF_lak">УФ-лак </label>
	<input type="checkbox" name="calc_dop_UF_lak" id="calc_dop_UF_lak" value="true">
	<label for="calc_dop_gold_pages">Золочение среза</label>
	<input type="checkbox" name="calc_dop_gold_pages" id="calc_dop_gold_pages" value="true">
</fieldset>

<h2>Блок книги</h2>

<fieldset>
	<p>Будут ли в книге цветные элементы?</p>

	<label for="calc_are_pages_colored_Y">Да</label>
	<input type="radio" name="calc_are_pages_colored" value="true" id="calc_are_pages_colored_Y" checked="checked">
	<label for="calc_are_pages_colored_N">Нет</label>
	<input type="radio" name="calc_are_pages_colored" value="false" id="calc_are_pages_colored_N">
</fieldset>

<fieldset>
	<p>Собраны ли цветные элементы в отдельные тетрадки кратностью восемь полос?</p>
	<p class="calc_help">(что такое тетрадки и почему дешевле собирать цветные страницы вместе)</p>
	<label for="calc_are_pages_colored_Y">Да</label>
	<input type="radio" name="calc_are_pages_colored" value="true" id="calc_are_pages_colored_Y" checked="checked">
	<label for="calc_are_pages_colored_N">Нет</label>
	<input type="radio" name="calc_are_pages_colored" value="false" id="calc_are_pages_colored_N">

	<div class="form-subgroup">
		<input type="number" name="calc_color_page_count" id="calc_color_page_count" placeholder="32 стр.">
		<label for="calc_color_page_count">Введите кол-во цветных страниц:</label>
	</div>
</fieldset>

<fieldset>
	<p>Выберите бумагу в блок</p>
	<p class="calc_help">(какая бывает бумага и чем они отличаются)</p>
	<label for="calc_block_paper_type_ofset">офсетная</label>
	<input type="radio" name="calc_block_paper_type" value="ofset" id="calc_block_paper_type_ofset" checked="checked">
	<label for="calc_block_paper_type_mel">мелованная</label>
	<input type="radio" name="calc_block_paper_type" value="mel" id="calc_block_paper_type_mel">

	<select name="calc_block_paper_density_offset" id="calc_block_paper_density_offset">
		<option value="offset_paper_65g">Офсетная бумага 65 г/м</option>
		<option value="offset_paper_80g">Офсетная бумага 80 г/м</option>
		<option value="offset_paper_100g">Офсетная бумага 100 г/м</option>
	</select>

	<select name="calc_block_paper_density_mel" id="calc_block_paper_density_mel" hidden>
		<option value="mel_paper_90g">Мелованная бумага 90 г/м</option>
		<option value="mel_paper_115g">Мелованная бумага 115 г/м</option>
		<option value="mel_paper_135g">Мелованная бумага 135 г/м</option>
		<option value="mel_paper_150g">Мелованная бумага 150 г/м</option>
		<option value="mel_paper_200g">Мелованная бумага 200 г/м</option>
		<option value="mel_paper_250g">Мелованная бумага 250 г/м</option>
		<option value="mel_paper_300g">Мелованная бумага 300 г/м</option>
	</select>

</fieldset>

<fieldset>
	<p>Нужно ли ляссе?</p>
	<p class="calc_help">(что это такое)</p>
	<label for="calc_need_lyasse_Y">Да</label>
	<input type="radio" name="calc_need_lyasse" value="true" id="calc_need_lyasse_Y" checked="checked">
	<label for="calc_need_lyasse_N">Нет</label>
	<input type="radio" name="calc_need_lyasse" value="false" id="calc_need_lyasse_N">
</fieldset>

<h2>Сопутствующие услуги</h2>

<fieldset>
	<p>Нужна ли корректура книги?</p>
	<p class="calc_help">(подробнее о корректуре)</p>
	<label for="calc_need_correction_Y">Да</label>
	<input type="radio" name="calc_need_correction" value="true" id="calc_need_correction_Y" checked="checked">
	<label for="calc_need_correction_N">Нет</label>
	<input type="radio" name="calc_need_correction" value="false" id="calc_need_correction_N">
</fieldset>

<fieldset>
	<p>Требуется ли присвоение индекса ISBN?</p>
	<p class="calc_help">(подробнее об ISBN)</p>
	<label for="calc_need_ISBN_Y">Да</label>
	<input type="radio" name="calc_need_ISBN" value="true" id="calc_need_ISBN_Y" checked="checked">
	<label for="calc_need_ISBN_N">Нет</label>
	<input type="radio" name="calc_need_ISBN" value="false" id="calc_need_ISBN_N">
</fieldset>

<fieldset>
	<p>Требуется ли услуга реализации в крупнейших магазинах РФ?</p>
	<p class="calc_help">(подробнее о программе реализации книг)</p>
	<label for="calc_need_selling_Y">Да</label>
	<input type="radio" name="calc_need_selling" value="true" id="calc_need_selling_Y">
	<label for="calc_need_selling_N">Нет</label>
	<input type="radio" name="calc_need_selling" value="false" id="calc_need_selling_N" checked="checked">

	<select name="calc_block_paper_density_offset" id="calc_block_paper_density_offset" hidden="hidden">
		<option value="offset_paper_65g" checked="checked">Заявляю о себе</option>
		<option value="offset_paper_80g">Хочу, чтобы обо мне знали все</option>
	</select>
</fieldset>

<input type="submit" name="submit" value="Рассчитать стоимость!" />

</form>

</div>
</div>
</div>
</div>
</section>

</body>
</html>