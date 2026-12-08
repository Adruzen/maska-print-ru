<?php if( have_rows('int') ):?>
<div class="int-block">
	<span class="int-block__title">Издательство в цифрах</span>
	<div class="int-block__items">
    <?php while ( have_rows('int') ) : the_row();?>
	    <div class="int-block__item">
		    <div class="int-block__round-text">
				<div class="int-block__round-inner">
					<?php the_sub_field('round_text')?>
				</div>
		    </div>
		    <span class="int-block__mini-title"><?php the_sub_field('title')?></span>
		    <p class="int-block__text">
			    <?php the_sub_field('text')?>
		    </p>
	    </div>
    <?php endwhile;?>
	</div>
</div>
<?php endif;?>





