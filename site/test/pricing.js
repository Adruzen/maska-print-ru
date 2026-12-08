//Граничные условия для форматов по высоте  ширине (например, MaxHeightA6 это максимальная высота для А6 формата; все что выше по высоте будет минимум А5).
var MaxHeightA6 = 140;
var MaxHeightA5 = 215;
var MaxHeightA4 = 310;

var MaxWidthA6 = 100;
var MaxWidthA5 = 150;
var MaxWidthA4 = 215;

var defaultBookValue = 4000; //Сюда записываем базовую цену книги (услуги по рассчету, составление ТЗ, проверка спуск полос...)
var printSheetCostBW = 1.5; //Сюда записываем цену за печать черно-белого листа
var printSheetCostCMYK = 15; //Сюда записываем цену за печать цветного листа

//В эту переменную буду записывать ошибки
var errors = "";

/*Это для меню навигации, от него я пока отказался
$(".headerItem").click(function() {
  $(".headerItem").removeClass("active");
  $(this).addClass("active");
});

$("#header_listov").click(function() {
  $("#Books").hide();
  $("#Listovki").show();
});

$("#header_KBS").click(function() {
  $("#Listovki").hide();
  $("#Books").show();
});

$("#header_7BC").click(function() {
  $("#Listovki").hide();
  $("#Books").show();
});*/

//Переключение офсетной или мелованной бумаги при выборе бумаги в блок.
$("#radioPaperBlockMel").click(function(event) {
$("#selectBlockOffsetPaper").hide();
$("#selectBlockMelPaper").show();
})

$("#radioPaperBlockOffset").click(function(event) {
$("#selectBlockOffsetPaper").show();
$("#selectBlockMelPaper").hide();
})//-------------------------------------------------------------------

//Управление вводом формата листа: включаем/отключаем поля ввода при выборе радиокнопки (стандартные/свой формат)
$("#radioFormatAny").click(function(event) {
$("#inputBookPageWidth").removeAttr('disabled');
$("#inputBookPageHeigth").removeAttr('disabled');
$("#selectFormatStandart").attr('disabled','disabled');
})

$("#radioFormatStandart").click(function(event) {
$("#inputBookPageWidth").attr('disabled','disabled');
$("#inputBookPageHeigth").attr('disabled','disabled');
$("#selectFormatStandart").removeAttr('disabled');
})//-------------------------------------------------------------------

//Здесь главная функция рассчета (выполняется после нажатия на кнопку "Рассчитать")
$("#submitBook").click(function(event) {
	
	errors = "";
	var formatMultiplyer; // сколько страниц книги на печатном листе
	var printPageCountBlock; //сколько печатных листов в блоке книги
	var bookPrintValueBlock; //сумма за печать блока

	event.preventDefault();
		
	//Первым делом определяем формат книги — А6, А5 или А4.
	//Проверяем, отмечена ли радио "стандартные форматы"
	if ($("#radioFormatStandart").prop("checked")) {
		var bookFormat = $("#selectFormatStandart").val();
	}
	else {
		//Если не отмечена ли радио "стандартные форматы", проверяем отмечена ли радио "свой формат"
		if ($("#radioFormatAny").prop("checked")){
			//Проверяем введенный формат			
			var bookFormat = (CheckFormat($("#inputBookPageWidth").val(), $("#inputBookPageHeigth").val()));
		}
		else {
		//Если обе радио ("стандартные форматы" и "свой формат") не отмечены, произошло что-то странное. Пишем ошибку.
		errors = errors + "<p>Ошибка в форме: не выбран ни стандартный формат, ни свой</p>"
		}
	}
	
	//Теперь, определившись с форматом, посчитаем сколько надо листов для книги.
	//По формуле ((кол-во страниц/множитель формата)*тираж)
	if (bookFormat == "A6"){
		formatMultiplyer = 16;
	}
		
	if (bookFormat == "A5"){
		formatMultiplyer = 8;		
	}
	
	if (bookFormat == "A4"){
		formatMultiplyer = 4;
	}
	
	//Проверяем, заполнено ли поле "количество страниц"
	if (!$("#bookPageCount").val()) {
		errors = errors + "<p>Ошибка: заполните поле \"Количество страниц\"</p>"
	}
	//Если оно заполнено, проверяем чтобы было заполнено правильно (цифрами)
	else if (!$.isNumeric($("#bookPageCount").val())) {
		errors = errors + "<p>Ошибка: неверный формат в поле \"Количество страниц\". <br /> Допустимы только цифры.</p>"
	}
	
	//Проверяем, заполнено ли поле "Тираж"
	if (!$("#bookCopiesNumber").val()) {
		errors = errors + "<p>Ошибка: заполните поле \"Тираж\"</p>"
	}
	//Если оно заполнено, проверяем чтобы было заполнено правильно (цифрами)
	else if (!$.isNumeric($("#bookCopiesNumber").val())) {
		errors = errors + "<p>Ошибка: неверный формат в поле \"Тираж\". <br /> Допустимы только цифры.</p>"
	}
	
	//Считаем итоговое количество печатных листов в блоке книги
	printPageCountBlock =(($("#bookPageCount").val() / formatMultiplyer) * $("#bookCopiesNumber").val());
	//Округляем это число листов вверх
	printPageCountBlock = Math.floor(printPageCountBlock)+1;
	
	//Считаем сумму за печать
	//Если отмечена радио "Черно-белая книга"
	if ($("#blockColorBW").prop("checked")) {
		bookPrintValueBlock = printSheetCostBW * printPageCountBlock;
	}
	//Если же отмечена радио "Цветная книга"
	else if ($("#blockColorCMYK").prop("checked")) {
			bookPrintValueBlock = printSheetCostCMYK * printPageCountBlock;
		}
		//Если же не ни радио "Цветная книга", ни радио "Черно-белая книга", произошло что-то странное, пишем ошибку.
		else {
			errors = errors + "<p>Ошибка: не выбрана цветность книги</p>"
		}
		
	//Считаем сумму за бумагу в блоке -----------------------------------------------------------------------------
	
	//Если отмечена радио "Офсетная (обычная)", берем из селекта selectBlockOffsetPaper стоимость листа
	if ($("#radioPaperBlockOffset").prop("checked")) {
		var paperSheetCost = $("#selectBlockOffsetPaper").val();
	}
	//Если же отмечена радио "Мелованная" берем стоимость листа из селекта selectBlockMelPaper
	else if ($("#radioPaperBlockMel").prop("checked")) {
			var paperSheetCost = $("#selectBlockMelPaper").val();
		}
		//Если же не ни радио "Мелованная", ни радио "Офсетная (обычная)", произошло что-то странное, пишем ошибку.
		else {
			errors = errors + "<p>Ошибка: не выбран тип бумаги в блок: офсетная или мелованная</p>"
		}
	//Считаем полную стоимость бумаги в блок:
	var paperCost = paperSheetCost*printPageCountBlock;
	

	//alert (printPageCountBlock);
		
	//Если есть ошибки, выводим их
	if (errors != ""){
		$("#errors").html("<p>" + errors + "</p>");
		$("#bookCalculation").hide();
		$("#errors").show();
	}
	//Если же ошибок нет, выводим калькуляцию:
	else{
		$("#bookCalculation").html("");
		$("#bookCalculation").append("<p>Я всё рассчитал, получилось миллион долларов!</p>");
		$("#bookCalculation").append("<p>Базовая стоимость книги: " + defaultBookValue + " рублей.</p>");
		$("#bookCalculation").append("<p>Формат блока: " + bookFormat + " (страниц на печатном листе: " + formatMultiplyer + ").</p>");
		$("#bookCalculation").append("<p>Надо бумаги для печати блока: " + printPageCountBlock + " листов.</p>");
		$("#bookCalculation").append("<p>Стоимость печати блока: " + bookPrintValueBlock + " рублей.</p>");
		$("#bookCalculation").append("<p>Стоимость бумаги в блок: " + paperCost + " рублей (цена за лист: " + paperSheetCost + " руб.).</p>");
	
		$("#errors").hide();
		$("#bookCalculation").show();
	}
})

//Скрытие ненужных элементов и показ нужных
function DefaultHideShow (){
	$("#Listovki").hide();
	$("#Books").show();
	$("#selectBlockOffsetPaper").show();
	$("#selectBlockMelPaper").hide();
	$("#errors").hide();
	$("#bookCalculation").hide();
}

//Тестовый уголок

//alert ("123");
//alert (CheckFormat(90,100));
//alert (errors);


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


DefaultHideShow ();