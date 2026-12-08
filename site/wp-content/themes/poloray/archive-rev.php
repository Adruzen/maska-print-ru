<?php
/*
Template Name: Uslugi with No Sidebar
*/
?>
<?php get_header(); ?>
	<div class="page_container">
		<div class="container_24">
			<div class="grid_24 body_color">
				<div class="page-content">
					<div class="content-bar">
							<?php breadcrumbs()?>
							<h1 class="rev-title">Отзывы</h1>
							<?php if (have_posts()) : ?>

							    <?while (have_posts()) : the_post();?>
							        <?php get_template_part('parts/loop/rev');?>
							    <?php endwhile;?>

								<?php pagination();?>
							<?else: echo '<p>Нет записей.</p>';?>
							<? endif;?>
							<div class="clear"></div>
					</div>
				</div>
			</div>
			<div class="clear"></div>
		</div>
	</div>
<?php get_footer(); ?>