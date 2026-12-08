<div id="up" class="button-up"></div>
<div class="footer-form-container">
    <span class="footer-form__title">Остались вопросы?</span>
    <div class="footer-form__inner">
        <?php echo do_shortcode('[contact-form-7 id="946" title="Сообщение"]')?>
    </div>
</div>
<div class="footer_wrapper_top">
    <div class="footer_top_linestrip"></div>
    <div class="container_24">
        <div class="grid_24">
            <div class="footer">
                <?php
                /* A sidebar in the footer? Yep. You can can customize
                 * your footer with four columns of widgets.
                 */
                get_sidebar('footer');
                ?>
            </div>
        </div>
        <div class="clear"></div>
    </div>
</div>



<div class="footer_wrapper_bottom">
    <div class="container_24">
        <div class="grid_24">
            <div class="grid_18 alpha">
                <div class="copyright_left">
                    <p class="tagline">
                        <?php echo get_bloginfo('name'); ?> &mdash;
                        <?php bloginfo('description'); ?>
						<br><a href="http://maska-print.ru/karta-sajta/">Карта сайта</a>
                    </p>
                    <ul class="social_logos">
                        <?php if (poloray_get_option('poloray_facebook') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_facebook')); ?>" title="Facebook">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/facebook.png" alt="Facebook" />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_twitter') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_twitter')); ?>" title="Twitter">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/twitter.png" alt="Twitter" />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_yahoo') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_yahoo')); ?>" title="Yahoo">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/yahoo.png" alt="Yahoo" />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_rss') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_rss')); ?>" title="Rss Feed">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/rss.png" alt="Digg Icon" />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_digg') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_digg')); ?>" title="Digg">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/digg.png" alt="Digg icon" />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_pinterest') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_pinterest')); ?>" title="Pinterest">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/pinterest.png" alt="Pinterest icon"
                                />
                            </a>
                        </li>
                        <?php } ?> 
                        <?php if (poloray_get_option('poloray_linkedin') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_linkedin')); ?>" title="Pinterest">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/in.png" alt="Linkedin icon"
                                />
                            </a>
                        </li>
                        <?php } ?> 
                        <?php if (poloray_get_option('poloray_instagram') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_instagram')); ?>" title="Instagram">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/instagram.png" alt="Instagram icon"
                                />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_google') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_google')); ?>" title="Google">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/g+.png" alt="Google icon"
                                />
                            </a>
                        </li>
                        <?php } ?> 
                        <?php if (poloray_get_option('poloray_youtube') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_youtube')); ?>" title="Youtube">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/youtube.png" alt="Youtube icon"
                                />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_tumblr') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_tumblr')); ?>" title="Tumblr">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/tumblr.png" alt="Tumblr icon"
                                />
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (poloray_get_option('poloray_flickr') != '') { ?>
                        <li>
                            <a href="<?php echo esc_url(poloray_get_option('poloray_flickr')); ?>" title="Flickr">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/flickr.png" alt="Flickr icon"
                                />
                            </a>
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
			<!--
            <div class="grid_6 omega">
				<div class="grid_26">
				 <?php if ($_SERVER['REQUEST_URI']=='/') echo '<p style="margin-top:15px; text-align:right!important;"><a href="https://aventon.ru/">Продвижение сайта</a> - <img style="vertical-align: middle;" src="/wp-content/themes/poloray/images/aventon.png" alt="продвижение сайта"></p>' ; else echo '<p style="margin-top:15px;">Продвижение сайта - <img style="vertical-align: bottom;" src="/wp-content/themes/poloray/images/aventon.png" alt="продвижение сайта"></p>'; ?>
				<!--<a href="https://aventon.ru/">Продвижение сайта</a> - <img style="vertical-align: middle;" src="/wp-content/themes/poloray/images/aventon.png" alt="продвижение сайта"> -->
				</div>
                <div class="copyrightinfo">
                    <?php if (poloray_get_option('poloray_footertext') != '') { ?>
                    <p class="copyright">
                        <?php echo poloray_get_option('poloray_footertext'); ?>
                    </p>
                    <?php } else { ?>
                    <p class="copyright">
                        <?php if ($_SERVER['REQUEST_URI']=='/') echo '<a href="https://aventon.ru/">Продвижение сайта</a> - <img style="vertical-align: middle;" src="/wp-content/themes/poloray/images/aventon.png" alt="продвижение сайта">' ; else echo 'Продвижение сайта - <img style="vertical-align: bottom;" src="/wp-content/themes/poloray/images/aventon.png" alt="продвижение сайта">'; ?>
                    </p>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="clear"></div>
    </div>
</div>  

<div style="display: none">
    <div class="form-container" id="clb-form">
        <span class="form-container__title">Обратный звонок</span>
        <?php echo do_shortcode('[contact-form-7 id="914" title="Обратный звонок"]')?>
    </div>
    <div class="footer-form-container footer-form-container_no-bd" id="quest">
        <span class="footer-form__title">Остались вопросы?</span>
        <div class="footer-form__inner">
			<?php echo do_shortcode('[contact-form-7 id="946" title="Сообщение"]')?>
        </div>
    </div>
    <div class="footer-form-container footer-form-container_no-bd" id="offer">
        <span class="footer-form__title">Оставить заявку</span>
        <div class="footer-form__inner">
			<?php echo do_shortcode('[contact-form-7 id="946" title="Сообщение"]')?>
        </div>
    </div>
</div>

<?php wp_footer(); ?>

<script>
jQuery(document).ready(function() {
jQuery('.tagline a, #MainNav a, .footer_widget a').each(function() {
            if (jQuery(this).attr('href') == window.location.href) {
                jQuery(this).removeAttr('href');
                jQuery(this).css('cursor', 'default');
                jQuery(this).addClass('active');
            }
        });
});
</script>



<script>
 jQuery(document).ready(function() {
  jQuery(".submit_btn").click(function() {
   yaCounter11962612.reachGoal('rasschitat_stoimost');
   ga('send', 'event', 'knopka', 'rasschitat_stoimost');
  });
 });
</script>
<script>
 jQuery(document).ready(function() {
  jQuery('input[name="calc_send_email"]').click(function() {
   yaCounter11962612.reachGoal('otpravit');
   ga('send', 'event', 'knopka', 'otpravit');
  });
 });
</script>

<script src="/wp-content/uploads/sbox/simplebox_util.js"></script>


 <script >
(function(){
var boxes=[],els,i,l;
if(document.querySelectorAll){
els=document.querySelectorAll('a[rel=simplebox]');	
Box.getStyles('simplebox_css','/wp-content/uploads/sbox/simplebox.css');
Box.getScripts('simplebox_js','/wp-content/uploads/sbox/simplebox.js',function(){
simplebox.init();
for(i=0,l=els.length;i<l;++i)
simplebox.start(els[i]);
simplebox.start('a[rel=simplebox_group]');			
});
}
})();</script>

</body>
</html>