//Menu Init
ddsmoothmenu.init({
	mainmenuid: "menu", //menu DIV id
	orientation: 'h', //Horizontal or vertical menu: Set to "h" or "v"
	classname: 'ddsmoothmenu', //class added to menu's outer DIV
	//customtheme: ["#1c5a80", "#18374a"],
	contentsource: "markup" //"markup" or ["container_id", "path_to_menu_file"]
});

//Flexslider
//<![CDATA[
 var $j = jQuery.noConflict();
    $j("document").ready(function(){
    $j('.flexslider').flexslider();
});
//]]>

//Fade lense
jQuery(document).ready(function(){
    jQuery(".fade").hover(function() {
        jQuery(this).stop().animate({
            opacity: "1"
        }, '500');
    },
    function() {
        jQuery(this).stop().animate({
            opacity: "0"
        }, '500');
    });
});

!function ($) {

    $(document).ready(function () {

        !function () {
            $(window).on('scroll',function() {
                if($(this).scrollTop() !== 0) {

                    $('#up').css('opacity','1');

                } else {

                    $('#up').css('opacity','0');

                }

            });

            $('#up').on('click',function() {
                $('body,html').animate({scrollTop:0},500);

            });
        }();

        !function () {
            $('.search-form__submit').on('click',function (e) {
                e.preventDefault();
                var input = $(this).siblings('.search-form__input');
                if(input.is(':visible')){
                    if(!input.val()){
                        input.hide();
                    }else{
                        $(this).closest('form').submit();
                    }
                }else{
                    input.show();
                    console.log(input);
                }
            })
        }();

        !function () {

            $('.mobile-menu .dropdown-arrow').on('click',function () {
                var submenu = $(this).siblings('.sub-menu');
                if(submenu.is(':visible')){
                    submenu.hide();
                }else{
                    submenu.show();
                }
            })

        }();

        !function () {

            $('#burger').on('click',function () {
                $(this).toggleClass('open');
                $('.fix-menu').toggleClass('open');
                setTimeout(function () {
                    $('.menu-container').toggleClass('open');
                },40)
            })

        }();

        !function () {

            $(".maskphone").mask("(999) 999-9999");

        }();

        !function () {

            $('.front-slider').slick({
                infinite: true,
                arrows: true,
                fade: true,
                dots: false,
                appendArrows: $('#banner-arrows'),
                prevArrow: '<span class="slider-arrow__prev slider-arrow"></span>',
                nextArrow: '<span class="slider-arrow__next slider-arrow"></span>',
                autoplay: true,
                autoplaySpeed: autoplay
            });

        }();

        !function () {

            $(".our-works").slick({
                arrows: true,
                slidesToShow: 6,
                responsive: [
                    {
                        breakpoint: 960,
                        settings: {
                            slidesToShow: 5,
                        }
                    },
                    {
                        breakpoint: 767,
                        settings: {
                            slidesToShow: 3,
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });

        }();

        !function () {
            $('.single-item').slick({
                adaptiveHeight: true
            });
        }();

    });
}(jQuery);


