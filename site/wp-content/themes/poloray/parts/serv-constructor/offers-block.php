<?php $title = get_sub_field('title')?>
<?php $img = get_sub_field('img')['url']?>
<?php if( have_rows('offers') ):?>
<noindex>
    <div class="container_24">
        <div class="grid_24 body_color">
            <span class="mb-30 common-title"><?php echo $title?></span>
            <div class="list-offers-container" style="background-image: url(<?php echo $img?>)">
                <ul class="list-offers">
			        <?php while ( have_rows('offers') ) : the_row();?>
                        <li class="list-offers__item">
		    <span class="list-offers__item-inner">
			     <span class="list-offers__title"><?php the_sub_field('title')?></span>
			    <?php if($text = get_sub_field('text')):?>
                    <br><span class="list-offers__subtitle"><?php echo $text?></span>
			    <?php endif?>
		    </span>
                        </li>
			        <?php endwhile;?>
                </ul>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</noindex>
<?php endif;?>

