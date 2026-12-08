<?php if( have_rows('serv-constructor') ):?>

	<?php while ( have_rows('serv-constructor') ) : the_row(); ?>

		<?php if( get_row_layout() == 'text_block' ):?>

			<?php get_template_part('parts/serv-constructor/text')?>

		<?php elseif( get_row_layout() == 'examples-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php elseif( get_row_layout() == 'shema-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php elseif( get_row_layout() == 'offers-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php elseif( get_row_layout() == 'binding-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php elseif( get_row_layout() == 'rev-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php elseif( get_row_layout() == 'calc-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php elseif( get_row_layout() == 'quest-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php elseif( get_row_layout() == 'text-block' ):?>

			<?php get_template_part('parts/serv-constructor/'.get_row_layout())?>

		<?php endif;?>

	<?php endwhile;?>

<?php else :?>

<?php endif;