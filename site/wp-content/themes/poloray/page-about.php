<?php
/*
Template Name: Uslugi with No Sidebar
*/
?>
<?php get_header(); ?>
<div class="page_container">
    <div class="container_24">
        <div class="grid_24 body_color">
            <div class="page-content">
                    <div class="content-bar">  			
                        <?php if (have_posts()) : the_post(); ?>
	                        <?php breadcrumbs()?>
                            <h1><?php the_title(); ?></h1>
                            <div class="about-content">
	                            <?php the_content(); ?>
                            </div>
                            <div class="about-blocks">
                                <?php get_template_part('parts/page-constructor/index')?>
                            </div>
                            <div class="clear"></div>
                        <?php endif; ?>	
                    </div>
            </div>
        </div>
        <div class="clear"></div>
    </div>
</div>
<?php get_footer(); ?>