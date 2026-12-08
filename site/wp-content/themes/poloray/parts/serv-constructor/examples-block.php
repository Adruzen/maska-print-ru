<?php $title = get_sub_field('title')?>
<?php $images = get_sub_field('images')?>
<?php if(is_array($images)):?>
    <div class="container_24">
        <div class="grid_24 body_color">
            <span class="common-title mb-10"><?php echo $title?></span>
            <div class="our-works-container">
                <div class="our-works">
			        <?php foreach($images as $image):?>
                        <div class="our-works__item">
                            <a data-fancybox="images" href="<?php echo $image['url']?>">
                                <img src="<?php echo $image['url']?>" alt="Пример работы">
                            </a>
                        </div>
			        <?php endforeach?>
                </div>
            </div>
            <div class="our-works__link-container">
                <a href="<?php the_sub_field('link')?>" class="our-works__link">Все наши работы</a>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
<?php endif?>
