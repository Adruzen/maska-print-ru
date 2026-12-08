<?php    $title = explode(',',get_the_title());?>
<div class="rev-cart loop-rev">
	<?php $image = get_the_post_thumbnail_url($post->ID,'full')?>
	<?php if($image):?>
		<div class="rev-cart__img-wrap">
			<div class="rev-cart__img-inner">
				<img src="<?php echo $image?>" alt="<?php the_title()?>" class="rev-cart__img">
			</div>
		</div>
	<?php endif?>

	<div class="rev-cart__content">

		<span class="rev-cart__title"><?php echo isset($title[0]) ? $title[0] : '';?>,</span>
		<span class="rev-cart__city"><?php echo isset($title[1]) ? $title[1] : '';?></span><br>
		<span class="rev-cart__date"><?php echo get_the_date('d.m.Y')?></span>
		<div class="rev-cart__text">
			<?php the_content()?>
		</div>
	</div>
</div>