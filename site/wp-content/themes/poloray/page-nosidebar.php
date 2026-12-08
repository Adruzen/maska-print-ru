<?php
/*
Template Name: Full Width Page with No Sidebar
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
                            <?php the_content(); ?>
                            <div class="clear"></div>
                            <?php wp_link_pages(array('before' => '<div class="page-link"><span>' . __('Pages:', 'poloray') . '</span>', 'after' => '</div>')); ?>
                            <!--Start Comment box-->
                            <?php comments_template(); ?>
                            <!--End Comment box-->
                        <?php endif; ?>	
                    </div>

            </div>
        </div>
        <div class="clear"></div>
    </div>
</div>
<?php get_footer(); ?>