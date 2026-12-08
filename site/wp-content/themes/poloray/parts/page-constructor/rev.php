<?php $revs = get_sub_field('rev')?>
<?php if( is_array(get_sub_field('rev')) ):?>

<div class="container_24 rev-container">
    <div style="text-align: center; margin-bottom: 20px;">
        <h2>Отзывы о нас</h2>
    </div>
    <div class="reviews-slider">
        <div class="slider single-item">
        <?php foreach($revs as $post):?>
        <?php
            setup_postdata($post);
            $title = explode(',',get_the_title());
         ?>
        <div class="review-inner">
            <!--noindex-->
            <div class="rev-cart">
                <?php $image = get_the_post_thumbnail_url($post->ID,'full')?>
                <?php if($image):?>
                    <div class="rev-cart__img-wrap">
                        <img src="<?php echo $image?>" alt="<?php the_title()?>" class="rev-cart__img">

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
            <!-- /noindex-->
        </div>
        <?php endforeach?>
        <?php wp_reset_postdata();?>
        </div>
    </div>
</div>
<?php endif;?>






