<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query. 
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
 *
 */
?>
<?php get_header(); ?>

<?php if( have_rows('banners') ):?>
    <div class="slider-container">
        <div class="container_24 slider-container_24">
            <div class="grid_24 slider-container__inner">
                <div class="front-slider">
                <?php while ( have_rows('banners') ) : the_row();?>
                    <?php $url = get_sub_field('img')?>
                    <div class="front-slider__item">
                        <div class="slider__item__img-wrap">
                            <div class="slider__item__img-inner" style="background-image: url('<?php echo $url['url']?>')">
                                <div class="front-slider__item__text">
                                    <span class="front-slider__item-title"><?php the_sub_field('title')?></span><br>
                                    <span class="front-slider__item-subtitle"><?php the_sub_field('subtitle')?></span>
                                </div>
                                <?php if(get_sub_field('link')):?>
                                    <a class="front-slider__item-link" href="<?php the_sub_field('link')?>">Узнать цены</a>
                                <?php endif?>
                            </div>
                        </div>
                    </div>
                <?php endwhile;?>
                </div>
                <div class="banner-arrows" id="banner-arrows"></div>
            </div>
            <div class="clear"></div>
        </div>
    </div>
<?php endif;?>

<div class="content_wrapper">
    <div class="container_24">
        <div class="grid_24 body_color">
            <div class="top_content_wrapper">
                <div class="grid_17 alpha">
                    <div class="content_info">
                        <?php if (poloray_get_option('poloray_mainheading') != '') { ?>
                            <p class="glavnaya"><?php echo stripslashes(poloray_get_option('poloray_mainheading')); ?></p>
                        <?php } else { ?>
                            <h1><?php _e('You will find some of the best and most reliable products over Here.','poloray'); ?></h1>
                        <?php } ?>
                    </div>
                </div>
                <div class="grid_7 omega">
                    <div class="content-info-btn"> 
                        <?php if (poloray_get_option('poloray_homepage_button') != '') { ?>
                            <a href="<?php echo poloray_get_option('poloray_homepage_button_link'); ?>" class="contentbtn"><?php echo stripslashes(poloray_get_option('poloray_homepage_button')); ?></a>
                        <?php } else { ?>
                            <a href="#" class="contentbtn">
                                <?php _e('Get the Item Now !','poloray'); ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="feature_box">
                <div class="grid_6 alpha">
                    <div class="feature_inner_box first">
                        <a href="/services/redaktirovanie/">
                            <div class="circle"><img src="/wp-content/themes/poloray/images/redaktirovanie.jpg" alt="Редактирование"></div>
                            <p class="feature_title">Редактирование</p>
                            <p>Грамотная подготовка текстов</p>
                        </a>
                    </div>
                </div>
                <div class="grid_6">
                    <div class="feature_inner_box">
                        <a href="/services/verstka-knig/">
                            <div class="circle"><img src="/wp-content/themes/poloray/images/verstka-knig.jpg" alt="Верстка книг"></div>
                            <p class="feature_title">Верстка книг</p>
                            <p>Профессиональное оформление печатной продукции</p>
                        </a>
                    </div>
                </div>
                <div class="grid_6">
                    <div class="feature_inner_box">
                        <a href="#">
                            <div class="circle"><img src="/wp-content/themes/poloray/images/izdatelskiy-paket.jpg" alt="Издательский пакет"></div>
                            <p class="feature_title">Издательский пакет</p>
                            <p>ISBN и комплект индексов шифра хранения книги для библиотек</p>
                        </a>
                    </div>
                </div>
                <div class="grid_6 omega">
                    <div class="feature_inner_box last">
                        <a href="/services/pechat-knig/">
                            <div class="circle"><img src="/wp-content/themes/poloray/images/pechat-knig.jpg" alt="Печать книг"></div>
                            <p class="feature_title">Печать книг</p>
                            <p>Офсетная и цифровая печать, любой тираж</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="feature_box">
                <div class="grid_6 alpha prefix_3">
                    <div class="feature_inner_box first">
                        <a href="/price/tverdyi-pereplet-7bc/">
                            <div class="circle"><img src="/wp-content/themes/poloray/images/tverdiy-pereplet.jpg" alt="Твердый переплет"></div>
                            <p class="feature_title">Твердый переплет</p>
                            <p>Печать книг в твердом переплете</p>
                        </a>
                    </div>
                </div>
                <div class="grid_6">
                    <div class="feature_inner_box">
                        <a href="/price/myagkiy-pereplet-proshytyi-kshs/">
                            <div class="circle"><img src="/wp-content/themes/poloray/images/myagkiy-pereplet.jpg" alt="Мягкая обложка"></div>
                            <p class="feature_title">Мягкая обложка</p>
                            <p>Печать книг в мягкой обложке</p>
                        </a>
                    </div>
                </div>
                <div class="grid_6 omega">
                    <div class="feature_inner_box last">
                        <a href="/selling-books/">
                            <div class="circle"><img src="/wp-content/themes/poloray/images/realizatsiya-knig.jpg" alt="Реализация"></div>
                            <p class="feature_title">Реализация</p>
                            <p>Стимулирование спроса на изданную книгу</p>
                        </a>
                    </div>
                </div>
                <div class="grid_3"></div>
            </div>
            <div style="text-align: center; margin-bottom: 20px;">
                <h2>Как издать книгу</h2>
            </div>
            <ol class="bullet">
              <li><p>Автор отправляет запрос на расчет стоимости и контактные данные</p></li>
              <li><p>Издательство выполняет расчет стоимости и готовит договор на издание книги</p></li>
              <li><p>Автор подписывает договор, предоставляет материалы книги и вносит предоплату</p></li>
              <li><p>Материалы книги передаются в работу<br><span style="font-size: 13px; display: block; line-height: 20px;">При необходимости выполняется согласование отдельных этапов - корректура текста, дизайн обложки,<br>верстка книжного блока, цветопроба, сигнальный экземпляр книги</span></p></li>
              <li><p>Автор получает готовый тираж,<br>а издательство выполняет рассылку контрольных экземпляров в ИТАР-ТАСС и библиотеки</p></li>
              <li><p>По желанию автора книги можно отдать на реализацию<br> в крупнейшие магазины России, подробнее читайте <a href="/selling-books/">здесь</a>:</p></li>
            </ol>
            <div style="text-align: center; margin-bottom: 20px;">
                <h2>Примерная стоимость изготовления тиража книг</h2>
            </div>
            <table class="table_col">
                <colgroup>
                    <col style="background:#f2fafd; border: 2px solid #0899d7;">
                    <col>
                    <col>
                    <col>
                    <col>
                </colgroup>
                <tbody>
                    <tr>
                        <th colspan="5">Мягкий переплёт, на клею (КБС). Цена за один экземпляр</th>
                    </tr>
                    <tr>
                        <th>Тираж/Объём</th>
                        <th>50 экз.</th>
                        <th>100 экз.</th>
                        <th>200 экз.</th>
                        <th>300 экз.</th>
                    </tr>
                    <tr>
                        <td>100 стр.</td>
                        <td>100 руб.</td>
                        <td>85 руб.</td>
                        <td>80 руб.</td>
                        <td>75 руб.</td>
                    </tr>
                    <tr>
                        <td>200 стр.</td>
                        <td>160 руб.</td>
                        <td>145 руб.</td>
                        <td>140 руб.</td>
                        <td>135 руб.</td>
                    </tr>
                    <tr>
                        <td>300 стр.</td>
                        <td>210 руб.</td>
                        <td>200 руб.</td>
                        <td>195 руб.</td>
                        <td>190 руб.</td>
                    </tr>
                    <tr>
                        <td>400 стр.</td>
                        <td>250 руб.</td>
                        <td>230 руб.</td>
                        <td>225 руб.</td>
                        <td>220 руб.</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="param"><span style="font-weight: bold;">Технические параметры:</span> Формат А5 –  145х215 мм. (60x90/16); Блок – бумага офсетная 80 г/м<sup>2</sup>; Печать – черно-белая (1+1); Обложка – бумага мелованная 250 г/м<sup>2</sup>, печать цветная с одной стороны (4+0), с ламинацией (доп. защита)</td>
                    </tr>
                    <tr>
                        <th colspan="5">Мягкий переплёт, прошитый нитью (КШC). Цена за один экземпляр</th>
                    </tr>
                    <tr>
                        <td>100 стр.</td>
                        <td>108 руб.</td>
                        <td>93 руб.</td>
                        <td>88 руб.</td>
                        <td>83 руб.</td>
                    </tr>
                    <tr>
                        <td>200 стр.</td>
                        <td>173 руб.</td>
                        <td>158 руб.</td>
                        <td>153 руб.</td>
                        <td>148 руб.</td>
                    </tr>
                    <tr>
                        <td>300 стр.</td>
                        <td>229 руб.</td>
                        <td>219 руб.</td>
                        <td>214 руб.</td>
                        <td>209 руб.</td>
                    </tr>
                    <tr>
                        <td>400 стр.</td>
                        <td>275 руб.</td>
                        <td>255 руб.</td>
                        <td>250 руб.</td>
                        <td>245 руб.</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="param"><span style="font-weight: bold;">Технические параметры:</span> Формат А5 –  145х215 мм. (60x90/16); Блок – бумага офсетная 80 г/м<sup>2</sup>, прошит нитью; Печать – черно-белая (1+1); Обложка – бумага мелованная 250 г/м<sup>2</sup>, печать цветная с одной стороны (4+0), с ламинацией (доп. защита)</td>
                    </tr>
                    <tr>
                        <th colspan="5">Твёрдый переплёт, прошитый нитью (7БЦ). Цена за один экземпляр</th>
                    </tr>
                    <tr>
                        <td>100 стр.</td>
                        <td>200 руб.</td>
                        <td>170 руб.</td>
                        <td>150 руб.</td>
                        <td>120 руб.</td>
                    </tr>
                    <tr>
                        <td>200 стр.</td>
                        <td>240 руб.</td>
                        <td>220 руб.</td>
                        <td>210 руб.</td>
                        <td>180 руб.</td>
                    </tr>
                    <tr>
                        <td>300 стр.</td>
                        <td>270 руб.</td>
                        <td>265 руб.</td>
                        <td>270 руб.</td>
                        <td>238 руб.</td>
                    </tr>
                    <tr>
                        <td>400 стр.</td>
                        <td>330 руб.</td>
                        <td>350 руб.</td>
                        <td>330 руб.</td>
                        <td>313 руб.</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="param"><span style="font-weight: bold;">Технические параметры:</span> Формат А5 –  145х215 мм. (60x90/16); Блок – бумага офсетная 80 г/м<sup>2</sup>, прошит нитью; Печать – черно-белая (1+1); Обложка – бумага 130 г/м<sup>2</sup>, приклеенная на картон, печать цветная, с ламинацией, форзацы без печати</td>
                    </tr>
                </tbody>
            </table>
            <div class="tac">
                <a data-fancybox="" data-src="#clb-form" href="javascript:;" class="price-now">Узнать точную цену прямо сейчас</a>
            </div>
            <div style="text-align: center; margin-bottom: 20px;">
                <h2>Наши преимущества</h2>
            </div>
            <div class="preims">
                <div class="preims-inner"><img src="/wp-content/themes/poloray/images/calender-100.png" alt="Опыт работыс 1993 года">Опыт работы<br>с 1993 года</div>
                <div class="preims-inner"><img src="/wp-content/themes/poloray/images/zavod-100.png" alt="Собственное производство">Собственное производство<br><span class="preims-mini">издание и печать без посредников</span></div>
                <div class="preims-inner"><img src="/wp-content/themes/poloray/images/spisok-100.png" alt="Полный комплекс услуг">Полный<br>комплекс услуг<br><span class="preims-mini">от набора текста до упаковки тиража</span></div>
                <div class="preims-inner"><img src="/wp-content/themes/poloray/images/pechat-100.png" alt="Возможность печати с готового макета заказчика">Возможность печати<br>с готового макета заказчика</div>
                <div class="preims-inner"><img src="/wp-content/themes/poloray/images/spisok-2-100.png" alt="Полный комплект библиографических индексов">Полный комплект<br>библиографических индексов</div>
                <div class="preims-inner"><img src="/wp-content/themes/poloray/images/kniga-100.png" alt="Возможность реализации изданных книг">Возможность<br>реализации<br>изданных книг</div>
                <div class="preims-inner"><img src="/wp-content/themes/poloray/images/sotrudnik-100.png" alt="Работаем с корпоративными и частными заказчиками">Работаем<br>с корпоративными<br>и частными заказчиками</div>
            </div>
            <div style="text-align: center; margin-bottom: 20px;">
                <h2>Мы в цифрах</h2>
            </div>
            <div class="our-numbers">
            	<div class="our-number-inner"><span class="number-big"><span class="inner-number-big">25<br><span>лет</span></span></span><span class="big-numbers">25 лет</span><span class="small-numbers">опыт работы</span></div>
            	<div class="our-number-inner"><span class="number-big"><span class="inner-number-big">10 000<br><span>изданий</span></span></span><span class="big-numbers">Более 10 000</span><span class="small-numbers">изданий выпущено</span></div>
            	<div class="our-number-inner"><span class="number-big"><span class="inner-number-big">1 000<br><span>авторов</span></span></span><span class="big-numbers">Более 1 000</span><span class="small-numbers">постоянных авторов</span></div>
            	<div class="our-number-inner"><span class="number-big"><span class="inner-number-big">5<br><span>континентов</span></span></span><span class="big-numbers">География авторов</span><span class="small-numbers">Россия, СНГ, Европа, США, Канада, Австралия</span></div>
                <div class="our-number-inner"><span class="number-big"><span class="inner-number-big">50<br><span>издательств</span></span></span><span class="big-numbers">50 издательств</span><span class="small-numbers">по всей России являются нашими партнерами</span></div>
            	<div class="our-number-inner"><span class="number-big"><span class="inner-number-big"><span>каждая</span><br>9-я<br><span>книга</span></span></span><span class="big-numbers">Каждая 9-я книга тиражом до 500 экз.</span><span class="small-numbers">в Москве отпечатана у нас</span></div>
            </div>

<div style="text-align: center; margin-bottom: 20px;">
<h2>Примеры дизайна книг</h2>
</div>
<div class="portfel">
                <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/01/povaritalia.jpg"><img src="/wp-content/uploads/2018/01/povaritalia.jpg" alt="Пример работы"></a></div>
                <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/08/produkty-sportivnogo-pitanija.jpg"><img src="/wp-content/uploads/2018/08/produkty-sportivnogo-pitanija.jpg" alt="Пример работы"></a></div>
                <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/08/bumazhniy-list.jpg"><img src="/wp-content/uploads/2018/08/bumazhniy-list.jpg" alt="Пример работы"></a></div>
                <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/08/opisanie-struktury-duhovnogo-kosmosa.jpg"><img src="/wp-content/uploads/2018/08/opisanie-struktury-duhovnogo-kosmosa.jpg" alt="Пример работы"></a></div>
                <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/08/russkaya-politicheskaya-ekonomiya.jpg"><img src="/wp-content/uploads/2018/08/russkaya-politicheskaya-ekonomiya.jpg" alt="Пример работы"></a></div>
    <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/08/zhivopisat-perom-i-kistyu.jpg"><img src="/wp-content/uploads/2018/08/zhivopisat-perom-i-kistyu.jpg" alt="Пример работы"></a></div>
                <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/01/vinokurov.jpg"><img src="/wp-content/uploads/2018/01/vinokurov.jpg" alt="Пример работы"></a></div>
                <div class="portfel-inner"><a data-fancybox="images" href="/wp-content/uploads/2018/08/lunnye-ovaly.jpg"><img src="/wp-content/uploads/2018/08/lunnye-ovaly.jpg" alt="Пример работы"></a></div>

            </div>
 
 <a class="lookportfel" href="/books/">Смотреть Портфолио</a>

        </div>
        <div class="clear"></div>


    </div>
    <div class="page-content">
	    <?php get_template_part('parts/page-constructor/index')?>
    </div>
</div>
<?php get_footer(); ?>