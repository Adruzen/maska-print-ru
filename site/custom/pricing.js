//Граничные условия для форматов по высоте  ширине (например, MaxHeightA6 это максимальная высота для А6 формата; все что выше по высоте будет минимум А5).
var MaxHeightA6 = 140;
var MaxHeightA5 = 215;
var MaxHeightA4 = 310;

var MaxWidthA6 = 100;
var MaxWidthA5 = 150;
var MaxWidthA4 = 215;

var coverPrintSheetWidth = 320; //Формат листа, на котором будет печататься обложка
var coverPrintSheetHeight = 450;

//===================================== ЦЕНЫ ===================================================

var deliveryCost = 1500 //Цена доставки по Москве

var defaultBookCost = 4000; //Базовая цена печати книги
var printSheetCostBW = 0; //Цена за печать черно-белого листа
var printSheetCostCMYK = 15; //Цена за печать цветного листа

var default7BCCostA5 = 5000; //Базовая цена 7БЦ (А6 и А5)
var unit7BCCostA5 = 55; //Цена за штуку 7БЦ (А6 и А5)

var default7BCCostA4 = 5000; //Базовая цена 7БЦ (А4)
var unit7BCCostA4 = 60; //Цена за штуку 7БЦ (А4)

var defaultKBSCost = 2000; //Базовая цена КБС
var unitKBSCost = 10; //Цена за штуку КБС

var stitchingCostPerSign = 0.5; //Цена за шитье, за одну тетрадку
var stitchingSignPageCount = 16; //Количество полос в тетрадке при шитье

var laminationCostPerListGloss = 13; //Цена глянцевой ламинации (за лист)
var laminationCostPerListMatte = 15; //Цена матовой ламинации (за лист)

var correctionCostPerAuthorList = 750; //Цена корректуры за 40 000 знаков
var defaultCoverDesignCost = 3000; //Цена дизайна обложки
var defaultISBNcost = 3000; //Цена ISBN

var embossStampCost = 5000; //Цена тиснения за штамп
var embossStrikeCost = 20; //Цена тиснения за удар
var UFlakFormCost = 4000; //Цена УФ-лака за форму
var UFlakPageCost = 30; //Цена УФ-лака за лист
var goldPagesCostPerBook = 120; //Цена золочения среза за блок
var lyassePagesCostPerBook = 20; //Цена ляссе за блок

var basicSellProgrammCost = 5000; //Цена за пакет 'Заявляю о себе'
var advancedSellProgrammCost = 15000; //Цена за пакет 'Хочу, чтобы обо мне знали все'



// Скрываем куски формы
$("#calc_result").hide();						//Скрываем див для вывода результата
$("#calc_main_form").show();
$("#calc_book_format_select").show();			//выбор формата книги
$("#calc_book_format_enter").hide();
$("#calc_form_explain_glyph_volume").hide();	//абзац про расчет страниц из символов
$("#calc_num_of_glyphs_div").hide();			//инпут с кол-вом знаков
$("#calc_num_of_pages_div").show();				//инпут с кол-вом страниц
$("#do_you_need_verstka_fielset").hide();		//Блок "нужна ли верстка"
$("#calc_form_verska_difficulty_div").hide();	//выбор сложности верстки, если она нужна
$("#calc_form_color_pages_div_tetradi").hide();	//выбор цветных листов (тетрадками или нет)
$("#calc_colored_pages_count_group").hide();	//выбор кол-ва цветных полос
$("#calc_colored_pages_count_group").hide();	//Кол-во цветных полос
$("#calc_block_paper_density_mel").hide();		//выбор бумаги (мел-фосет)
$("#calc_sell_program").hide();					//Выбор пакета реализации
$("#book_calculation_hr").hide();				//Линия отделяющая расчет


//==================   ПЕРЕКЛЮЧАТЕЛИ   ====================//

	$("#calc_format_switch_enter").click(function(event) {		//Переключение формата книги (ввод или выбор).
		$("#calc_book_format_select").hide();
		$("#calc_book_format_enter").show();
	})

	$("#calc_format_switch_choose").click(function(event) {
		$("#calc_book_format_select").show();
		$("#calc_book_format_enter").hide();
	})

	$("#calc_maket_ready_Y").click(function(event) {			//Переключаем инфу о книге, если она не готова (верстка, расчет по символам).
		$("#calc_form_explain_glyph_volume").hide();
		$("#do_you_need_verstka_fielset").hide();
		$("#calc_num_of_glyphs_div").hide();
		$("#calc_num_of_pages_div").show();
	})

	$("#calc_maket_ready_N").click(function(event) {
		$("#calc_form_explain_glyph_volume").show();
		$("#do_you_need_verstka_fielset").show();
	})

	$("#calc_volume_switch_glyphs").click(function(event) {		//Переключаем ввод объема в знаках/страницах, если макет не готов
		$("#calc_num_of_glyphs_div").show();
		$("#calc_num_of_pages_div").hide();
	})

	$("#calc_volume_switch_pages").click(function(event) {
		$("#calc_num_of_glyphs_div").hide();
		$("#calc_num_of_pages_div").show();
	})

	
	$("#calc_need_verstka_Y").click(function(event) {		//Переключаем блок о сложности верстки
		$("#calc_form_verska_difficulty_div").show();
	})

	$("#calc_need_verstka_N").click(function(event) {
		$("#calc_form_verska_difficulty_div").hide();
	})

	$("#calc_are_pages_colored_Y").click(function(event) {		//Переключаем блок о цветных полосах
		if($('#calc_cover_skoba').is(':checked')) { 			//Если блок на скобе, то либо весь цветной, либо весь ЧБ
			$("#calc_form_color_pages_div_tetradi").hide();		//Выключаем блоки о тетрадках и кол-ве цветных полос
			$("#calc_colored_pages_count_group").hide();
		} 	else {
				if($('#calc_cover_kbs').is(':checked')) {
					$("#calc_form_color_pages_div_tetradi").hide();		//Если блок КБС, просто спрашиваем количество цветных полос
					$("#calc_colored_pages_count_group").show();		//Выключаем блок о тетрадках
				} 	else {
						if($('#calc_cover_kshs').is(':checked') || $('#calc_cover_7bc').is(':checked'))  {
							$("#calc_form_color_pages_div_tetradi").show();									//Если блок КШС или 7БЦ, спрашиваем сколько цветных тетрадей
							if($('#calc_color_pages_gathered_Y').is(':checked')) {							//Проверяем, собраны ли тетради
								$("#calc_colored_pages_count_group").show();								//Если да, включаем инпут для цветных страниц
							} 	else {
									if($('#calc_color_pages_gathered_N').is(':checked')) {
										$("#calc_colored_pages_count_group").hide();
									}

								}
						}
					} 
			}
	})

	$("#calc_cover_skoba").click(function(event) {			//Теперь надо сделать чтобы переключение обложки влияло на данные о цветности
		$("#calc_form_color_pages_div_tetradi").hide();		//Выключаем блоки о тетрадках и кол-ве цветных полос
		$("#calc_colored_pages_count_group").hide();
	})
	$("#calc_cover_kbs").click(function(event) {				//В случае с КБС проверяем, отмечена ли цветность.
		if($('#calc_are_pages_colored_Y').is(':checked')) {		//Если да, убираем тетради и оставляем кол-во страниц.
			$("#calc_form_color_pages_div_tetradi").hide();		
			$("#calc_colored_pages_count_group").show();
		}
	})
	$("#calc_cover_kshs").click(function(event) {					//В случае с КШС проверяем, отмечена ли цветность.
		if($('#calc_are_pages_colored_Y').is(':checked')) {			//Если да, включаем радио про тетради и проверяем, собраны ли они.
			$("#calc_form_color_pages_div_tetradi").show();			//Если да, включаем инпут количества цветных полос.
			if($('#calc_color_pages_gathered_Y').is(':checked')) {	//Если нет, выключаем его.
				$("#calc_colored_pages_count_group").show();
			} else {
				$("#calc_colored_pages_count_group").hide();
			}
		}
	})
	$("#calc_cover_7bc").click(function(event) {					//7БЦ полностью дублирует КШС
		if($('#calc_are_pages_colored_Y').is(':checked')) {			
			$("#calc_form_color_pages_div_tetradi").show();			
			if($('#calc_color_pages_gathered_Y').is(':checked')) {	
				$("#calc_colored_pages_count_group").show();
			} else {
				$("#calc_colored_pages_count_group").hide();
			}
		}
	})
		
	$("#calc_are_pages_colored_N").click(function(event) {
		$("#calc_form_color_pages_div_tetradi").hide();				//Выключаем блоки о тетрадках и кол-ве цветных полос 
		$("#calc_colored_pages_count_group").hide();
	})

	$("#calc_color_pages_gathered_Y").click(function(event) {		//Переключаем блок с кол-вом цветных полос
		$("#calc_colored_pages_count_group").show();
	})

	$("#calc_color_pages_gathered_N").click(function(event) {
		$("#calc_colored_pages_count_group").hide();
	})

	$("#calc_need_selling_Y").click(function(event) {				//Переключаем блок вариантами реализации
		$("#calc_sell_program").show();
	})

	$("#calc_need_selling_N").click(function(event) {
		$("#calc_sell_program").hide();
	})

	$("#calc_block_paper_type_ofset").click(function(event) {			//Переключение офсетной или мелованной бумаги при выборе бумаги в блок.
		$("#calc_block_paper_density_mel").hide();
		$("#calc_block_paper_density_offset").show();
	})

	$("#calc_block_paper_type_mel").click(function(event) {
		$("#calc_block_paper_density_mel").show();
		$("#calc_block_paper_density_offset").hide();
	})


//==================   РАССЧЕТ   ====================//

$("#submitBook").click(function(event) {

	// alert ("Функция на клик привязана!");
	$("#calc_result").show();
	$("#calc_main_form").hide();

	var errors = "";
	var warnings = "";
	var bookBlockPaperType = "";
	var bookSpineWidth;

	//По умолчанию ставим доп.услуги стоимостью 0, потом по мере просчета те что клиент отметил будем менять
	var verstkaTotalCost = 0;
	var correctionCost = 0;
	var coverDesignCost = 0;
	var ISBNcost = 0;
	var embossCost =0;
	var UFlakCost = 0;
	var goldPagesCost = 0;
	var sellingProgramCost = 0;

	var totalCostPrinting = 0; //В эту переменную будем записывать цену за изготовление тиража (печать + сборка + допы)
	var emailCalculationText = "";

//-------------   Сбор данных для отправки ТЗ   -------------//

	//Определяем формат книги — А6, А5 или А4.
	//Проверяем, отмечена ли радио "выбрать формат"	
	if ($("#calc_format_switch_choose").prop("checked")) {
		//Если да, то извлекаем из value выбранного пункта формат, ширину и высоту листа
		var bookFormatArray = $("#calc_book_format_select").val().split(",");
		bookFormat = bookFormatArray[0];
		bookWidth = parseInt(bookFormatArray[1]);
		bookHeight = parseInt(bookFormatArray[2]);
	}
	else {
		//Если не отмечена радио "ввести формат", проверяем отмечена ли радио "свой формат"
		if ($("#calc_format_switch_enter").prop("checked")){
			//Проверяем введенный формат			
			bookFormat = (CheckFormat($("#calc_book_width").val(), $("#calc_book_height").val()));
			bookWidth = parseInt($("#calc_book_width").val());
			bookHeight = parseInt($("#calc_book_height").val());
		}
		else {
		//Если обе радио ("стандартные форматы" и "свой формат") не отмечены, произошло что-то странное. Пишем ошибку.
		errors = errors + "<p>Ошибка в форме: не выбран ни стандартный формат, ни свой</p>"
		alert (errors);
		}
	}

	// Заполняем формат для отправки PHP скрипту	
	$("#calc_result_format").val(bookFormat + " (" + bookWidth + " x " + bookHeight + " мм.)");	
	
	//Теперь надо определить объем (кол-во страниц) книги
	//Если выбран ввод страниц, то все просто
	if ($("#calc_volume_switch_pages").prop("checked")) { 
		var bookPageCount = $("#calc_num_of_pages").val();
	} else {
		//Если же выбран ввод знаков, то все сложнее
		if ($("#calc_volume_switch_glyphs").prop("checked")){
			//Считаем объем полосы набора в мм
			var bookTextArea = (bookWidth - 40) * (bookHeight - 43);
			//Считаем среднее количество знаков на странице по экспериментальной формуле
			var glyphsOnPage = Math.ceil(bookTextArea * 0.1025);
			//Считаем сколько выходит страниц
			var bookPageCount =  Math.ceil($("#calc_num_of_glyphs").val() / glyphsOnPage);
		}
	}

	// Заполняем кол-во страниц для отправки PHP скрипту
	$("#calc_result_volume_pages").val(bookPageCount + " стр.");

	//Определяем бумагу для блока
	if ($("#calc_block_paper_type_ofset").prop("checked")) { 
		var bookBlockPaperType = $("#calc_block_paper_density_offset").val();
	} else {
		if ($("#calc_block_paper_type_mel").prop("checked")){
			var bookBlockPaperType = $("#calc_block_paper_density_mel").val();
			// alert ("Бумага в блок " + bookBlockPaperType);
		}
	}

	// Заполняем бумагу в блок для отправки PHP скрипту
	$("#calc_result_block_paper").val(bookBlockPaperType);

	// Цветность блока
	// Проверяем, есть ли в блоке цвет
	if ($("#calc_are_pages_colored_Y").prop("checked")) { 					// Если да, проверяем тип обложки:
		if ($("#calc_cover_skoba").prop("checked")) {						// Если скоба, цвет = 4+4
			// alert ("Обложка - скоба");
			var bookBlockColorPagesCounter = bookPageCount;
			var bookBlockColor = "4+4";										
		}
		if ($("#calc_cover_kbs").prop("checked")) {							// Если блок КБС, цвет = "1+1 (есть Х цветных полос)"					
			var bookBlockColorPagesCounter = parseInt($("#calc_color_page_count").val());
			if (bookBlockColorPagesCounter < bookPageCount) {
				var bookBlockColor = "1+1 (есть " + bookBlockColorPagesCounter + " цветных полос)";	
			} else {
				if (bookBlockColorPagesCounter = bookPageCount) {				// Если Х >= страниц в книге, цвет = 4+4
					var bookBlockColor = "4+4";	
				} else {
					if (bookBlockColorPagesCounter > bookPageCount) {
						bookBlockColorPagesCounter = bookPageCount;
						var bookBlockColor = "4+4";
						// place for warning								// Если Х > страниц в книге, пишем ворнинг
					}
				}
			}					
		}
		if ($("#calc_cover_kshs").prop("checked") || $("#calc_cover_7bc").prop("checked")) {
			// alert ("Обложка - КШС или 7БЦ");
			// Если блок КШС или 7БЦ, смотрим, собран ли цвет в тетради
			// Здесь костыль со временной переменной, потому что я не сразу разобрался как работает switch. Хорошо бы переписать как-нибудь.
			var temp = $("#calc_color_pages_gathered_Y").prop("checked");
			if (temp == true) {
				temp = "1";
			} else {
				if (temp == false){
					temp = "0";
				}
			}
			
			switch (temp) {
				case '1':
					// alert ("цвет собран");
					if (parseInt($("#calc_color_page_count").val()) > bookPageCount){ // Проверяем, что цветных полос введено не больше чем полос всего
						alert ("У вас цветных больше чем полос всего, буду просто считать всю книгу цветной");
						var bookBlockColorPagesCounter = bookPageCount;			  			// Если больше, цвет = 4+4 и записываем ворнинг
						var bookBlockColor = "4+4";
						//warning
						break;
					}
					if (parseInt($("#calc_color_page_count").val()) == bookPageCount){ // Проверяем: что если цветных полос введено столько же сколько полос всего?
						var bookBlockColorPagesCounter = bookPageCount;
						var bookBlockColor = "4+4";
						break;
					}
					if ((parseInt($("#calc_color_page_count").val()) % 8) != 0) {		// Проверяем кратность 8. Если не кратно, добавляем кол-во цветных чтобы было кратно и пишем ворнинг
						var bookBlockColorPagesCounter = (Math.floor(parseInt($("#calc_color_page_count").val())/8) + 1)*8;
						var bookBlockColor = "1+1 (есть " + bookBlockColorPagesCounter + " цветные полосы во вставках)";// Потом пишем цвет = "1+1 (есть Х цветных полос во вставках)"
					} else {
						var bookBlockColorPagesCounter = parseInt($("#calc_color_page_count").val());
						var bookBlockColor = "1+1 (есть " + bookBlockColorPagesCounter + " цветные полосы во вставках)";
					}
					break;

				case '0':
					var bookBlockColorPagesCounter = bookPageCount;							// Если нет, цвет = 4+4
					var bookBlockColor = "4+4";
					break;
			}								
		}
	} else {
		// alert ("Книга ЧБ");
		var bookBlockColorPagesCounter = 0;	
		var bookBlockColor = "1+1";
	}


	$("#calc_result_block_color").val(bookBlockColor);

	// Надо ли ляссе?
	if ($("#calc_need_lyasse_Y").prop("checked")) { 
		var lyasse = "нужно.";
	} else {
		if ($("#calc_need_lyasse_N").prop("checked")){
			var lyasse = "не нужно.";
		}
	}
	$("#calc_result_block_lyasse").val(lyasse);
	
	// Тип обложки
	if ($("#calc_cover_skoba").prop("checked")) {
		var coverType = "скоба.";
	}
	if ($("#calc_cover_kbs").prop("checked")) {
		var coverType = "КБС.";
	}
	if ($("#calc_cover_kshs").prop("checked")) {
		var coverType = "КШС.";
	}
	if ($("#calc_cover_7bc").prop("checked")) {
		var coverType = "7БЦ.";
	}
	$("#calc_result_cover_type").val(coverType);

	// Цветность обложки всегда 4+4
	$("#calc_result_cover_color").val("4+4");

	// Бумага на обложку всегда 300гм
	$("#calc_result_cover_paper").val("300 г/м.");

	// Доп. обработка
	var needAdditional = 0;
	var additionalsArray = new Array();

	if ($("#calc_dop_emboss").prop("checked")) {
		additionalsArray.push("тиснение");
		var needAdditional = 1;
	}
	if ($("#calc_dop_UF_lak").prop("checked")) {
		additionalsArray.push("уф-лак");
		var needAdditional = 1;
	}
	if ($("#calc_dop_gold_pages").prop("checked")) {
		additionalsArray.push("золочение среза");
		var needAdditional = 1;
	}
	if (needAdditional == 0) {
		additionalsArray.push("не требуется");
	}
	var additionals = additionalsArray.join(", ");
	$("#calc_result_cover_additional").val(additionals + ".");

	// Тираж
	var bookCopiesNumber = $("#calc_num_of_copies").val();
	$("#calc_result_copies").val($("#calc_num_of_copies").val() + "экз.");

	// Нужен ли ИСБН
	if ($("#calc_need_ISBN_Y").prop("checked")) { 
		var ISBN = "нужен.";
	} else {
		if ($("#calc_need_ISBN_N").prop("checked")){
			var ISBN = "не нужен.";
		}
	}
	$("#calc_result_ISBN_needed").val(ISBN);

	// Нужна ли доставка
	if ($("#calc_need_delivery_Y").prop("checked")) { 
		var bookDelivery = "нужна.";
	} else {
		if ($("#calc_need_ISBN_N").prop("checked")){
			var bookDelivery = "не нужна.";
		}
	}
	$("#calc_result_delivery").val(bookDelivery);

	//Программа реализации
	if ($("#calc_need_selling_N").prop("checked")) {
		var sellingProgram = "не нужна."
	} else if ($("#calc_need_selling_Y").prop("checked")) {
		var sellingProgram = $("#calc_sell_program").val();
	}
	$("#calc_result_selling_program").val(sellingProgram);

	//Корректура
	if ($("#calc_need_correction_Y").prop("checked")) { 
		var correction = "нужна.";
	} else {
		if ($("#calc_need_correction_N").prop("checked")){
			var correction = "не нужна.";
		}
	}
	$("#calc_result_correction_needed").val(correction);

	//Верстка
	if ($("#calc_need_verstka_Y").prop("checked")) { 
		var verstka = "нужна.";
		switch (true) {
			case $("#calc_verstka_complexity_1").prop("checked"):
				var verstka_complexity = "простая."
			break;

			case $("#calc_verstka_complexity_2").prop("checked"):
				var verstka_complexity = "средняя."
			break;

			case $("#calc_verstka_complexity_3").prop("checked"):
				var verstka_complexity = "сложная."
			break;
		}
	} else {
		if ($("#calc_need_verstka_N").prop("checked")){
			var verstka = "не нужна.";
			var verstka_complexity = "верстка не требуется."
		}
	}
	$("#calc_result_verstka_needed").val(verstka);
	$("#calc_result_verstka_complexity").val(verstka_complexity);

	//Дизайн обложки
	if ($("#calc_need_cover_design_Y").prop("checked")) { 
		var coverDesign = "нужен.";
	} else {
		if ($("#calc_need_cover_design_N").prop("checked")){
			var coverDesign = "не нужен.";
		}
	}
	$("#calc_result_cover_design_needed").val(coverDesign);

	

//-------------   Собственно, сам рассчет   -------------//

	if (bookFormat == "A6"){
		formatMultiplyer = 16;
	} else {
		if (bookFormat == "A5"){
			formatMultiplyer = 8;
		} else {
			if (bookFormat == "A4"){
			formatMultiplyer = 4;
			} else {
				errors = errors + "<p>Ошибка: формат книги не опреден.</p>";
			}
		}
	}

	//Считаем общее количество цветных печатных листов в блоке книги
	var printPageCountBlockColor =((bookBlockColorPagesCounter / formatMultiplyer) * bookCopiesNumber);
	//Округляем это число листов вверх
	printPageCountBlockColor = Math.floor(printPageCountBlockColor)+1;

	//Считаем общее количество ЧБ печатных листов в блоке книги
	var bookPageCountBW = bookPageCount - bookBlockColorPagesCounter;
	var printPageCountBlockBW =((bookPageCountBW / formatMultiplyer) * bookCopiesNumber);
	//Округляем это число листов вверх
	printPageCountBlockBW = Math.floor(printPageCountBlockBW)+1;

	// Исходя из кол-ва печатных листов определяем стоимость печати листа
	//------------------------------------ ЦЕНЫ НА ПЕЧАТЬ 1+1 ----------------------------------------
	if (bookPageCountBW > 0) {
		printSheetCostBW = 3.5;
	}
	
	if (bookPageCountBW > 2000) {
		printSheetCostBW = 3;
	}
	
	if (bookPageCountBW > 4000) {
		printSheetCostBW = 2.5;
	}
	
	if (bookPageCountBW > 7000) {
		printSheetCostBW = 2.1;
	}
	
	if (bookPageCountBW > 10000) {
		printSheetCostBW = 2;
	}
	
	if (bookPageCountBW > 15000) {
		printSheetCostBW = 1.7;	
	}
	
	if (bookPageCountBW > 30000) {
		printSheetCostBW = 1.5;
	}
	//-------------------------------- конец рассчета цены за лист 1+1 --------------------------------------

	//Считаем сумму за печать
	bookPrintValueBlock = (printSheetCostBW * printPageCountBlockBW) + (printSheetCostCMYK * printPageCountBlockColor);
	bookPrintValueBlock = Math.floor(bookPrintValueBlock)+1;
	$("#bookCalculation").html("");
	$("#bookCalculation").append("<h4>Подробный расчет:</h3>");
	// $("#bookCalculation").append("<p>Цена печати блока: " + bookPrintValueBlock + " рублей.</p>");
	// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
	totalCostPrinting = totalCostPrinting + bookPrintValueBlock;
	emailCalculationText = emailCalculationText + "Цена печати блока: " + bookPrintValueBlock + " рублей.";

	//Считаем сумму за бумагу в блоке. Определяем цену бумаги:
	switch (bookBlockPaperType) {
		case "офсетка 65 г/м.":
			var paperSheetCost = 0.85;
			break;

		case "офсетка 80 г/м.":
			var paperSheetCost = 1;
			break;

		case "офсетка 100 г/м.":
			var paperSheetCost = 1.3;
			break;

		case "меловка 90 г/м.":
			var paperSheetCost = 1.3;
			break;

		case "меловка 115 г/м.":
			var paperSheetCost = 1.5;
			break;

		case "меловка 135 г/м.":
			var paperSheetCost = 2;
			break;

		case "меловка 150 г/м.":
			var paperSheetCost = 2.4;
			break;

		case "меловка 200 г/м.":
			var paperSheetCost = 3;
			break;

		case "меловка 250 г/м.":
			var paperSheetCost = 3.6;
			break;

		case "меловка 300 г/м.":
			var paperSheetCost = 4.5;
			break;

		default:
			var paperSheetCost = "Ошибка!";
	}

	//Считаем полную стоимость бумаги в блок:
	var paperCost = paperSheetCost*(printPageCountBlockBW + printPageCountBlockColor);
	paperCost = Math.floor(paperCost)+1;
	// $("#bookCalculation").append("<p>Цена бумаги в блок: " + paperCost + " рублей.</p>");	
	// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
	totalCostPrinting = totalCostPrinting + paperCost;
	emailCalculationText = emailCalculationText + "\n" + "Цена бумаги в блок: " + paperCost + " рублей.";

	//==================================== РАСЧЕТ СТОИМОСТИ ПЕЧАТИ И ЛАМИНАЦИИ ОБЛОЖКИ ====================================
	
	//Делаем прикидочный рассчет корешка 
	//Если книга КБС...
	if (coverType == "КБС.") {
		bookSpineWidth = ((bookPageCount/20) + 1)*1.5; //считаем корешок (сильно сдвинутый в большую стророну).
		precutCoverWidth = 10 + (2*bookWidth) + bookSpineWidth; //считаем дообрезной формат обложки (обложка + вылеты + поля)
		precutCoverHeight = 25 + bookHeight;
	}
	//Если 7БЦ...
	if (coverType == "7БЦ.") {
		bookSpineWidth = ((bookPageCount/16) + 1.5)*1.5;  //считаем корешок (сильно сдвинутый в большую стророну).
		precutCoverWidth = 48 + (2*bookWidth) + bookSpineWidth; //считаем дообрезной формат обложки (обложка + вылеты + поля)
		precutCoverHeight = 48 + bookHeight;
	}
	//Если КШС...
		if (coverType == "КШС.") {
		bookSpineWidth = (bookPageCount/16)*1.5;  //считаем корешок (сильно сдвинутый в большую стророну).
		precutCoverWidth = 10 + (2*bookWidth) + bookSpineWidth; //считаем дообрезной формат обложки (обложка + вылеты + поля)
		precutCoverHeight = 25 + bookHeight;
	}
	//Если скоба...
	if (coverType == "скоба.") {
		bookSpineWidth = 0;
		precutCoverWidth = 10 + (2*bookWidth) + bookSpineWidth; //считаем дообрезной формат обложки (обложка + вылеты + поля)
		precutCoverHeight = 15 + bookHeight;	
	}

	//Считаем, сколько обложек влезет при "альбомном" и "книжном" повороте печатного листа, берем наибольший результат
	var coverImposingCountBook = Math.floor(coverPrintSheetWidth/precutCoverWidth)*Math.floor(coverPrintSheetHeight/precutCoverHeight);
	var coverImposingCountAlbum  = Math.floor(coverPrintSheetWidth/precutCoverHeight)*Math.floor(coverPrintSheetHeight/precutCoverWidth);
	var coverImposingCount = Math.max (coverImposingCountAlbum, coverImposingCountBook);

	if (coverImposingCount == 0) {
	//warning: Обложка не влезает на лист, нужна бумага больше срА3! Пока считаю по цене срА3.
	//alert ("ВИМАНИЕ! Обложка не влезает на лист, нужна бумага больше срА3! Пока считаю по цене срА3.");
	coverImposingCount = 1;
	}
	
	var paperCostCover = 4.5 * bookCopiesNumber/coverImposingCount; //Стоимость бумаги на обложку 
	var bookPrintValueCover = (bookCopiesNumber/coverImposingCount)*printSheetCostCMYK; //Стоимость печати обложки
	bookPrintValueCover = Math.floor(bookPrintValueCover)+1;

	// $("#bookCalculation").append("<p>Цена печати обложки книги: " + bookPrintValueCover + " рублей.</p>");
	// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
	totalCostPrinting = totalCostPrinting + bookPrintValueCover;
	emailCalculationText = emailCalculationText + "\n" + "Цена печати обложки книги: " + bookPrintValueCover + " рублей.";

	// $("#bookCalculation").append("<p>Цена бумаги для обложки книги: " + paperCostCover + " рублей.</p>");
	// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
	totalCostPrinting = totalCostPrinting + paperCostCover;
	emailCalculationText = emailCalculationText + "\n" + "Цена бумаги для обложки книги: " + paperCostCover + " рублей.";

	//==================================== РАСЧЕТ СТОИМОСТИ ПЕРЕПЛЕТА ====================================
	
	//Если книга КБС...
	
		//----------------------- РАССЧЕТ ЦЕНЫ ЗА ЕДЕНИЦУ КБС (также используется в КШС)--------------------------
		if (bookCopiesNumber > 0) {
			unitKBSCost = 30;
		}
		
		if (bookCopiesNumber > 50) {
			unitKBSCost = 20;
		}
		
		if (bookCopiesNumber > 200) {
			unitKBSCost = 18;
		}

		if (bookCopiesNumber > 300) {
			unitKBSCost = 15;
		}
		
		if (bookCopiesNumber > 500) {
			unitKBSCost = 12;
		}
		
		if (bookCopiesNumber > 1000) {
			unitKBSCost = 10;
		}	
		//----------------------------------- Конец рассчета цены за еденицу КБС ----------------------------------
	
	if (coverType == "КБС.") {
		var bindingType = "КБС"
		var BindingCost = unitKBSCost*bookCopiesNumber;
	}

	//Если 7БЦ...
	if (coverType == "7БЦ.") {
		var bindingType = "7БЦ";
		//Посчитаем количество тетрадей (если не делится точно, округляем вверх)
		var totalSignCount = (Math.floor(bookPageCount/stitchingSignPageCount) + 1) * bookCopiesNumber;
		var totalStichingCost = totalSignCount*stitchingCostPerSign; //Запишем стоимость шиться в переменную, чтобы выводить в отчете
		
		//Стоимость 7БЦ немного отличается в случае А5 и А4 формата
		if (bookFormat == "A6" || bookFormat == "A5") {
		
		//----------------------Рассчет стоимости еденицы 7БЦ, А5 и А6 форматы------------------------------
		
		if (bookCopiesNumber > 0) {
			unit7BCCostA5 = 270;
		}
		
		if (bookCopiesNumber > 10) {
			unit7BCCostA5 = 120;
		}
		
		if (bookCopiesNumber > 50) {
			unit7BCCostA5 = 90;
		}

		if (bookCopiesNumber > 100) {
			unit7BCCostA5 = 70;
		}
		
		if (bookCopiesNumber > 200) {
			unit7BCCostA5 = 40;
		}
		
		if (bookCopiesNumber > 500) {
			unit7BCCostA5 = 30;
		}
		//-------------------- Конец рассчета стоимости еденицы 7БЦ, А5 и А6 форматы------------------------------	
		var BindingCost = unit7BCCostA5*bookCopiesNumber + totalStichingCost; //Подсчет стоимости 7БЦ для А5 и А6 форматов: переплет 7БЦ + шитьё
		}
		else {
			//----------------------Рассчет стоимости еденицы 7БЦ, А4 формат------------------------------
			
			if (bookCopiesNumber > 0) {
				unit7BCCostA5 = 320;
			}
			
			if (bookCopiesNumber > 10) {
				unit7BCCostA5 = 150;
			}
			
			if (bookCopiesNumber > 50) {
				unit7BCCostA5 = 120;
			}

			if (bookCopiesNumber > 100) {
				unit7BCCostA5 = 100;
			}
			
			if (bookCopiesNumber > 200) {
				unit7BCCostA5 = 45;
			}
			
			if (bookCopiesNumber > 500) {
				unit7BCCostA5 = 35;
			}
			//-------------------- Конец рассчета стоимости еденицы 7БЦ, А4 формат------------------------------
		var BindingCost = unit7BCCostA4*bookCopiesNumber + totalStichingCost; //Подсчет стоимости 7БЦ для А4 формата: переплет 7БЦ + шитьё
		}
	}
	//Если книга КШС...
	if (coverType == "КШС.") {
		var bindingType = "КШС"
		//Посчитаем количество тетрадей (если не делится точно, округляем вверх)
		var totalSignCount = (Math.floor(bookPageCount/stitchingSignPageCount) + 1) * bookCopiesNumber; 
		var totalStichingCost = totalSignCount*stitchingCostPerSign; //Запишем стоимость шиться в переменную, чтобы выводить в отчете
		
		var BindingCost = unitKBSCost*bookCopiesNumber + totalStichingCost;
	}
	//Если книга на скобу...
	if (coverType == "скоба.") {
		var bindingType = "Скоба"	
		var BindingCost = 0;
	}

	BindingCost = Math.floor(BindingCost)+1;
	// $("#bookCalculation").append("<p>Цена сборки книги: " + BindingCost + " рублей.</p>");
	// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
	totalCostPrinting = totalCostPrinting + BindingCost;
	emailCalculationText = emailCalculationText + "\n" + "Цена сборки книги: " + BindingCost + " рублей.";

	// Считаем допы: 
	// Тиснение Штамп 5000 руб, удар – 20 руб.
	if ($("#calc_dop_emboss").prop("checked")) {
		var embossCost = embossStampCost + (embossStrikeCost*bookCopiesNumber);
		// $("#bookCalculation").append("<p>Стоимость тиснения: " + embossCost + " рублей.</p>");
		// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
		totalCostPrinting = totalCostPrinting + embossCost;
		emailCalculationText = emailCalculationText + "\n" + "Стоимость тиснения: " + embossCost + " рублей.";
	}
	// УФ-лак Форма 4000 руб, за лист 30 руб.
	if ($("#calc_dop_UF_lak").prop("checked")) {
		// var UFlakCost = UFlakFormCost + (UFlakPageCost*bookCopiesNumber/coverImposingCount);
		// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
		totalCostPrinting = totalCostPrinting + UFlakCost;
		$("#bookCalculation").append("<p>Стоимость УФ-лака: " + UFlakCost + " рублей.</p>");
		emailCalculationText = emailCalculationText + "\n" + "Стоимость УФ-лака: " + UFlakCost + " рублей.";
	}
	// золотой обрез - 120 руб. за блок
	if ($("#calc_dop_gold_pages").prop("checked")) {
		var goldPagesCost = goldPagesCostPerBook*bookCopiesNumber;
		// $("#bookCalculation").append("<p>Стоимость золочения среза: " + goldPagesCost + " рублей.</p>");
		// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
		totalCostPrinting = totalCostPrinting + goldPagesCost;
		emailCalculationText = emailCalculationText + "\n" + "Стоимость золочения среза: " + goldPagesCost + " рублей.";
	}

	// Ляссе - 20 руб. за блок
	if ($("#calc_need_lyasse_Y").prop("checked")) {
		var lyasseCost = lyassePagesCostPerBook*bookCopiesNumber;
		// $("#bookCalculation").append("<p>Стоимость ляссе: " + goldPagesCost + " рублей.</p>");
		// Вывод в расчет для клиента. Наверное клиентов этими подробностями лучше не грузить, но на случай если понадобится пусть будет в коментариях.
		totalCostPrinting = totalCostPrinting + lyasseCost;
		emailCalculationText = emailCalculationText + "\n" + "Стоимость ляссе: " + lyasseCost + " рублей.";
	}

	//Здесь выводим полную сумму за изготовление тиража (печать + сборка + допы) клиенту
	//Округляем сумму до 500 в большую сторону
	totalCostPrinting = totalCostPrinting / 500;
	totalCostPrinting = Math.ceil(totalCostPrinting);
	totalCostPrinting = totalCostPrinting * 500;
	$("#bookCalculation").append("<p>Стоимость изготовления тиража: " + totalCostPrinting + " рублей.</p>");

	if (bookDelivery == "нужна.") {
		bookDeliveryCost = deliveryCost;
		$("#bookCalculation").append("<p>Стоимость доставки тиража: " + bookDeliveryCost + " рублей.</p>");
		emailCalculationText = emailCalculationText + "\n\n" + "Стоимость доставки тиража: " + bookDeliveryCost + " рублей.\n";
	}


	// Считаем верстку (простая: 20/30/40 средняя:40/60/75 сложная: 100/120/140)
	switch (verstka_complexity) {
		case "простая.":
			switch (bookFormat) {
				case "A6":
					var verstkaPageCost = 20;
					break;
				case "A5":
					var verstkaPageCost = 30;
					break;
				case "A4":
					var verstkaPageCost = 40;
					break;
			}
			break;
		case "средняя.":
			switch (bookFormat) {
				case "A6":
					var verstkaPageCost = 40;
					break;
				case "A5":
					var verstkaPageCost = 60;
					break;
				case "A4":
					var verstkaPageCost = 75;
					break;
			}
			break;
		case "сложная.":
			switch (bookFormat) {
				case "A6":
					var verstkaPageCost = 100;
					break;
				case "A5":
					var verstkaPageCost = 130;
					break;
				case "A4":
					var verstkaPageCost = 160;
					break;
			}
			break;
		default:
		var verstkaPageCost = 0;
	}
	var verstkaTotalCost = verstkaPageCost*bookPageCount;
	if (verstkaTotalCost != 0) {
		$("#bookCalculation").append("<p>Стоимость верстки: " + verstkaTotalCost + " рублей.</p>");
		emailCalculationText = emailCalculationText + "\n\n" + "Стоимость верстки: " + verstkaTotalCost + " рублей.";
	}

	// Считаем корректуру  (750 руб. за 40 000 знаков, на 1 стр А5 – 1800 знаков)
	if ($("#calc_need_correction_Y").prop("checked")) {
		//Если выбран ввод страниц, считаем по формуле для количества глифов на странице 
		if ($("#calc_volume_switch_pages").prop("checked")) {
			//Считаем объем полосы набора в мм
			var bookTextArea = (bookWidth - 40) * (bookHeight - 43);
			//Считаем среднее количество знаков на странице по экспериментальной формуле
			var glyphsOnPage = Math.ceil(bookTextArea * 0.1025);
			var TotalGlyphs = glyphsOnPage*bookPageCount;
			} else {
			//Если же выбран ввод знаков. все просто
			if ($("#calc_volume_switch_glyphs").prop("checked")){
				var TotalGlyphs = $("#calc_num_of_glyphs").val();
			}
		}
		var correctionCost = (TotalGlyphs * correctionCostPerAuthorList)/40000;
		correctionCost = Math.floor(correctionCost)+1;
		$("#bookCalculation").append("<p>Стоимость корректуры: " + correctionCost + " рублей.</p>");
		emailCalculationText = emailCalculationText + "\n" + "Стоимость корректуры: " + correctionCost + " рублей.";
	}

	// Считаем дизайн обложки 3000 р.
	if ($("#calc_need_cover_design_Y").prop("checked")) {
		var coverDesignCost = defaultCoverDesignCost;
		$("#bookCalculation").append("<p>Стоимость дизайна обложки: " + coverDesignCost + " рублей.</p>");
		emailCalculationText = emailCalculationText + "\n" + "Стоимость дизайна обложки: " + coverDesignCost + " рублей.";
	}

	// Считаем присвоение номера ISBN 3000
	if ($("#calc_need_ISBN_Y").prop("checked")) {
		var ISBNcost = defaultISBNcost;
		$("#bookCalculation").append("<p>Стоимость присвоения ISBN: " + ISBNcost + " рублей.</p>");
		emailCalculationText = emailCalculationText + "\n" + "Стоимость присвоения ISBN: " + ISBNcost + " рублей.\n";
	}

	// Считаем реализацию: «Заявляю о себе» - 5000 руб, «Хочу, чтобы обо мне знали все» - 15 000 руб.
	if ($("#calc_need_selling_Y").prop("checked")) {
		switch (sellingProgram){
		 case "Пакет 'Заявляю о себе'":
		 	var sellingProgramCost = basicSellProgrammCost;
		 	$("#bookCalculation").append("<p>Стоимость пакета \"Заявляю о себе\": " + sellingProgramCost + " рублей.</p>");
		 	emailCalculationText = emailCalculationText + "\n" + "Стоимость пакета \"Заявляю о себе\": " + sellingProgramCost + " рублей.";
		 	break;
		 case "Пакет 'Хочу, чтобы обо мне знали все'":
		 	var sellingProgramCost = advancedSellProgrammCost;
		 	$("#bookCalculation").append("<p>Стоимость пакета \"Хочу, чтобы обо мне знали все\": " + sellingProgramCost + " рублей.</p>");
		 	emailCalculationText = emailCalculationText + "\n" + "Стоимость пакета \"Хочу, чтобы обо мне знали все\": " + sellingProgramCost + " рублей.";
		 	break;
		}
	}

	var TotalCost =  bookPrintValueBlock + paperCost + paperCostCover + bookPrintValueCover + BindingCost + deliveryCost + verstkaTotalCost + correctionCost + coverDesignCost + ISBNcost + embossCost + UFlakCost + goldPagesCost + sellingProgramCost;
	//Округляем сумму до 500 в большую сторону
	TotalCost = TotalCost / 500;
	TotalCost = Math.ceil(TotalCost);
	TotalCost = TotalCost * 500;

	//Вывод итогов:
	$("#calc_total_cost").html("");
	$("#calc_total_cost").append("<h3>Предварительная стоимость издания:</h3><h3 class=\"calc_book_print_cost\">" + TotalCost + " рублей.</h3>");
	emailCalculationText = emailCalculationText + "\n\n" + "Итого: " + TotalCost + " рублей.";
	$("#bookCalculation").show();
	$("#book_calculation_hr").show();
	$("#calc_total_cost").show();

	$("#calc_result_calculation").val(emailCalculationText);

	//Теперь, поскольку результат вверху, надо перемотать на самый верх страницы.
	window.scrollTo(-500, 0);
})

//Функция, определяющая к какому формату относится книга
function CheckFormat (width, heigth){
	//Сначала пусть будет А6. Потом будем проверять, и, если параметры не подходят, увеличивать формат.

	var format = "A6";
	
	//Проверяем высоту
	if (heigth > MaxHeightA6) {
		var format = "A5";
		if (heigth > MaxHeightA5) {
			var format = "A4";
			if (heigth > MaxHeightA4) {
				errors = errors + "<p>Ошибка: слишком большая высота книги.<br />Высота не должна превышать " + MaxHeightA4 + "мм.</p>";
				var format = "error";
			}
		}
	}

	//Проверяем ширину
	if (width > MaxWidthA6) {
		//Проверяем, что формат А5 или меньше (чтобы не получилось, что мы по высоте (в предыдущей проверке) книга проходит как А4, а мы тут заменим на А5)
		if (format == "A6" || format == "A5") {
		var format = "A5";}
		
		if (width > MaxWidthA5) {
			if (format == "A6" || format == "A5" || format == "A4") {
			var format = "A4";}
			
			if (width > MaxWidthA4) {
				errors = errors + "<p>Ошибка: слишком большая ширина книги.<br />Ширина не должна превышать " + MaxWidthA4 + "мм.</p>";
				var format = "error";
			}
		}
	}

	//Возвращаем формат (может быть "А6", "А5", "А4" или "error".
	return format;
}