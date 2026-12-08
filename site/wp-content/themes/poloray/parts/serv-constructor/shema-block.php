<?php $title = get_sub_field('title')?>
<?php if( have_rows('steps') ):?>
    <div class="container_24">
        <div class="grid_24 body_color">
			<noindex>
            <div class="schema-container">
                <span class="mb-30 common-title"><?php echo $title?></span>
                <div class="schema__inner">
			        <?php while ( have_rows('steps') ) : the_row();?>
                        <div class="schema__item">
                            <div class="schema__item-inner">
                                <img src="<?php echo get_sub_field('img')['url']?>" alt="<?php the_sub_field('text')?>" class="schema__item-img">
                            </div>
                            <span class="schema__item-title"><?php the_sub_field('text')?></span>
                        </div>
			        <?php endwhile;?>
                </div>
            </div>
			</noindex>
        </div>
        <div class="clearfix"></div>
    </div>
<?php endif;?>

