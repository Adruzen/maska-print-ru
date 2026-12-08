<?php
/**
 * The Header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="main">
 *
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
        <meta name="cmsmagazine" content="86e915dd69b4baf933f6b9d4a76743cd" />
        <!--<link rel="profile" href="http://gmpg.org/xfn/11" />
        <link rel="pingback" href="<?php //bloginfo('pingback_url'); ?>" />-->
        <link rel="stylesheet" media="all" href="<?php echo get_stylesheet_uri(); ?>" />
        <?php wp_head(); ?>
        <script src="/slick/slick.min.js"></script>
        <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&amp;subset=cyrillic" rel="stylesheet">
        <link rel="stylesheet" href="/slick/slick.css"/>
        <link rel="stylesheet" href="/slick/slick-theme.css"/>
        <link rel="stylesheet" href="/wp-content/themes/poloray/bootstrap-grid.css"/>

        <?php if(is_front_page() && get_field('slider_interval')):?>
            <script>
                var autoplay = <?php echo get_field('slider_interval')?>;
            </script>
        <?php else: ?>
            <script>
                var autoplay = 2000;
            </script>
        <?php endif?>

    </head>
    <body <?php body_class(); ?> >
        <div class="wrapper">
                    <div class="header">
                        <div class="container_24 grid-header">
                            <div class="grid_24 grid-header">
                                <div class="grid_7 alpha grid-header">
                                    <div class="logo">
                                        <?php if (poloray_get_option('poloray_logo') != '') { ?>
                                        <?php if(is_front_page()):?>
                                            <span>
                                                <img src="<?php echo poloray_get_option('poloray_logo'); ?>" alt="<?php bloginfo('name'); ?>"/>
                                            </span>
                                        <?php else: ?>
                                            <a href="<?php echo esc_url(home_url()); ?>">
                                                <img src="<?php echo poloray_get_option('poloray_logo'); ?>" alt="<?php bloginfo('name'); ?>"/>
                                            </a>
                                        <?php endif?>

                                        <?php } else { ?>
                                            <hgroup>
                                                <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
                                                <h3 class="site-description"><?php bloginfo('description'); ?></h3>
                                            </hgroup>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="grid_9 alpha grid-header">
                                    <div class="header-center">
                                        <span class="address header-center__item"><i class="fa fa-map-marker address-icon" aria-hidden="true"></i>108811, Москва, р-н Коммунарка, д. Саларьево <br> ул. Московская, д. 10, 2 этаж, офис 24</span>
                                        <a class="fancy-form sendmail header-center__item" href="mailto:maskaprint@mail.ru">Написать письмо</a>
                                        <div class="wrc-hrs header-center__item">
                                            <span class="wrc-hrs__text">Время работы:<br>пн-пт:</span>
                                            <span class="wrc-hrs__time">10:00 - 18:00</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid_8 grid-header">
                                    <div class="header-right">
                                        <a class="phone header-right__item" href="tel:+74955103298"><i class="fa fa-mobile phone__icon" aria-hidden="true"></i>+7 (495) 510-32-98<br>+7 (985) 111-47-61</a>
                                        <a class="fancy-form callback header-right__item" data-fancybox data-src="#clb-form" href="javascript:;">Заказать звонок</a>
                                        <a class="rasschitat header-right__item" href="/calculator/"><i class="fa fa-calculator" aria-hidden="true"></i>&nbsp;Рассчитать стоимость книги</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="menu_container">
                            <div class="menu_bar">
                                <div class="container_24 menu-grid-container grid-header">
                                    <div class="grid_24 menu-grid grid-header">
                                        <div id="MainNav">
	                                        <?php poloray_nav(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mobile-search-form">
                            <form role="search" method="get" class="search-form" action="<?php echo site_url()?>">
                                <input class="search-form__input" type="text" value="" name="s" placeholder="Поиск">
                                <input type="submit" class="search-form__submit" value="">
                            </form>
                        </div>
                        <a class="button-burger" id="burger"> <span class="button-burger__icon"></span></a>
                        <div class="mobile-menu-container">
	                        <?php  wp_nav_menu(array('theme_location' => 'custom_menu', 'container_id' => 'mobile-menu', 'menu_class' => 'mobile-menu')); ?>
                        </div>
                    </div>
                <div class="clear"></div>
        </div>