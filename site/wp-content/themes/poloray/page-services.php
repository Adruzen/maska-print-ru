<?php
/*
Template Name:  Услуги
*/
?>
<?php get_header(); ?>
    <div class="container_24">
        <div class="grid_24">
            <div class="page-heading" >
                <img src="<?php 
                    if (get_field('uslugi_image')) {
                        echo get_field('uslugi_image');
                    } else {
                        echo '/wp-content/themes/poloray/images/uslugi.png';
                    }
                    ?>" alt="<?php echo get_field('alt_uslugi_image'); ?>">
                <h1><?php the_title(); ?></h1>
                <a class="rasschitat_uslugi" href="/calculator/">Рассчитать</a>
            </div>
        </div>
        <div class="clear"></div>
    </div>

<div class="page_container">
    <div style="padding-bottom: 0" class="page-content">
        <div class="content-bar">
            <?php if (have_posts()) : the_post(); ?>
                <div class="container_24">
                    <div class="grid_24 body_color">
	                    <?php breadcrumbs()?>
	                    <?php the_content(); ?>
                    </div>
                </div>
                <?php get_template_part('parts/serv-constructor/index')?>
                <div class="clear"></div>
                <?php wp_link_pages(array('before' => '<div class="page-link"><span>' . __('Pages:', 'poloray') . '</span>', 'after' => '</div>')); ?>
                <!--Start Comment box-->
                <?php comments_template(); ?>
                <!--End Comment box-->
            <?php endif; ?>
        </div>
        <div class="clear"></div>
    </div>
</div>
<?php get_footer(); ?>