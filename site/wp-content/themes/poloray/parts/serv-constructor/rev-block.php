<?php $revs = get_sub_field('rev')?>
<?php $link = get_sub_field('link')?>
<?php if( is_array(get_sub_field('rev')) ):?>

<div class="container_24 rev-container">
    <div style="text-align: center; margin-bottom: 20px;">
        <h2>Отзывы о нас</h2>
    </div>
    <div class="reviews-slider reviews-inner-slider">
        <div class="slider single-item">
        <?php foreach($revs as $post):?>
        <?php
            setup_postdata($post);
            $title = explode(',',get_the_title());
         ?>
        <div class="review-inner">
            <!--noindex-->
            <div class="rev-cart">
                <div class="rev-cart__content">
	                <?php $image = get_the_post_thumbnail_url($post->ID,'rev-thumb')?>
	                <?php if($image):?>
                        <div class="rev-cart-inner__img-wrap">
                            <img src="<?php echo $image?>" alt="<?php the_title()?>" class="rev-cart-inner__img">
                        </div>
	                <?php endif?>
                    <div class="rev-cart-inner__head">
                        <span class="rev-cart__title"><?php echo isset($title[0]) ? $title[0] : '';?>,</span>
                        <span class="rev-cart__city"><?php echo isset($title[1]) ? $title[1] : '';?></span><br>
                        <span class="rev-cart__date"><?php echo get_the_date('d.m.Y')?></span>
                    </div>

                    <div class="rev-cart__text">
                        <?php the_content()?>
                    </div>
                </div>
            </div>
            <!-- /noindex-->
        </div>
        <?php endforeach?>
        <?php wp_reset_postdata();?>
        </div>
    </div>
    <div class="rev-link__container">
        <a href="<?php echo $link?>" class="rev-link">Все отзывы</a>
    </div>
</div>

<?php endif;?>






