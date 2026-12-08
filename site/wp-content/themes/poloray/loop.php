<!-- Start the Loop. -->
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <!--post start-->
        <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="post_header clearfix">
                <h1 class="post_title"><a href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php the_title_attribute(); ?>"><?php the_title(); ?></a></h1>
                <div class="post_date">
                    <p><?php echo get_the_time('d F Y')?></p>
                </div>
            </div>
            <div class="post_content">
                <?php
                if ((function_exists('has_post_thumbnail')) && (has_post_thumbnail())) {
                    ?><a href="<?php the_permalink() ?>"><?php the_post_thumbnail('thumbnail', array('class' => 'postimg')); ?></a>
                    <?php
                }
                ?>
                <?php the_excerpt(); ?>
                <a class="read_more" href="<?php the_permalink() ?>"><?php _e('Читать далее..', 'poloray'); ?></a> </div>
        </div>
        <!--End Post-->
    <?php
    endwhile;
else:
    ?>
    <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <p>
    <?php _e('Sorry, no posts matched your criteria.', 'poloray'); ?>
        </p>
    </div>
<?php endif; ?>
<!--End Loop-->