// Скрываем куски формы
$("#isbn_div_add_isbns").hide();				//Скрываем див для вывода результата
$("#isbn_div_isbn_table_short").show();
$("#isbn_div_isbn_table_long").hide();


//==================   ПЕРЕКЛЮЧАТЕЛИ   ====================//

	$("#isbn_main_switch_view_table").click(function(event) {		//Переключение формата книги (ввод или выбор).
		$("#isbn_div_isbn_table_short").hide();
		$("#isbn_div_isbn_table_long").show();
		$("#isbn_div_add_isbns").hide();
		$("#isbn_div_take_isbn").hide();
	})

	$("#isbn_main_switch_take_isbn").click(function(event) {		//Переключение формата книги (ввод или выбор).
		$("#isbn_div_isbn_table_short").show();
		$("#isbn_div_isbn_table_long").hide();
		$("#isbn_div_add_isbns").hide();
		$("#isbn_div_take_isbn").show();
	})

	$("#isbn_main_switch_add_isbns").click(function(event) {		//Переключение формата книги (ввод или выбор).
		$("#isbn_div_isbn_table_short").hide();
		$("#isbn_div_isbn_table_long").hide();
		$("#isbn_div_add_isbns").show();
		$("#isbn_div_take_isbn").hide();
	})