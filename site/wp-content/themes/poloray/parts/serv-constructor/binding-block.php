<?php $title = get_sub_field('title')?>
<?php if( have_rows('binding') ):?>
    <div class="container_24">
        <div class="grid_24 body_color">
            <span class="mb-30 common-title"><?php echo $title?></span>
            <div class="binding-container">
		        <?php while ( have_rows('binding') ) : the_row();?>
                    <div class="binding-item">
                        <a href="<?php the_sub_field('link')?>" class="binding-item__img-wrap">
					        <?php if($image = get_sub_field('img')):?>
                                <img src="<?php echo $image['url']?>" alt="<?php echo $image['alt'] ? $image['alt'] : '';?>" class="binding-item__img">
					        <?php endif?>
                        </a>
                        <a href="<?php the_sub_field('link')?>" class="binding-item__link"><?php the_sub_field('text')?></a>
                    </div>
		        <?php endwhile;?>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
<?php endif;?>

