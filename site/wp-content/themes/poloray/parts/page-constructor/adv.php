<?php if( have_rows('adv') ):?>
<div class="adv-about-block">
	<span class="adv-block__main-title">Наши преимущества</span>
	<div class="adv-block__items">
    <?php while ( have_rows('adv') ) : the_row();?>
	    <div class="adv-block__item">
		    <div class="adv-block__img-wrap">
			    <?php if($image = get_sub_field('img')):?>
				    <img src="<?php echo $image?>" alt="<?php the_sub_field('title')?>" class="adv-block__img">
			    <?php endif?>
		    </div>
		    <div class="adv-block__content">
			    <span class="adv-block__title"><?php the_sub_field('title')?></span>
			    <p class="adv-block__text"><?php the_sub_field('text')?></p>
		    </div>
	    </div>
    <?php endwhile;?>
	</div>
</div>

<?php endif;?>





